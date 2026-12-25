<?php

namespace App\Http\Controllers;

use App\Models\Anak;
use App\Models\PertanyaanScreening;
use App\Models\ScreeningAnak;
use App\Services\ScreeningScoringService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ScreeningController extends Controller
{
    public function __construct(
        protected ScreeningScoringService $scoringService
    ) {}

    /**
     * Ambil pertanyaan sesuai usia anak (dihitung dari tanggal_lahir sampai hari ini):
     * - 1-17 bulan  : BPSC
     * - 18-65 bulan : PPSC
     * - di luar itu : ditolak
     */
    public function pertanyaan(Request $request, int $idAnak): JsonResponse
    {
        $anak = $this->findOwnedChild($request, $idAnak);
        $this->pastikanBolehScreening($anak);
        [$usiaBulan, $instrumen] = $this->tentukanInstrumen($anak);

        $pertanyaan = PertanyaanScreening::where('instrumen', $instrumen)
            ->orderBy('nomor_item')
            ->get([
                'id_pertanyaan_screening',
                'instrumen',
                'nomor_item',
                'subscale',
                'teks_pertanyaan',
            ]);

        return response()->json([
            'anak'                => $anak,
            'usia_bulan'          => $usiaBulan,
            'instrumen_digunakan' => $instrumen,
            'total_pertanyaan'    => $pertanyaan->count(),
            'pertanyaan'          => $pertanyaan,
        ]);
    }

    /**
     * Submit jawaban screening dan hitung status risiko.
     */
    public function submit(Request $request, int $idAnak): JsonResponse
    {
        $anak = $this->findOwnedChild($request, $idAnak);
        $this->pastikanBolehScreening($anak);
        [$usiaBulan, $instrumen] = $this->tentukanInstrumen($anak);

        // Semua soal milik instrumen ini harus dijawab, tidak boleh soal instrumen lain
        $idSoal = PertanyaanScreening::where('instrumen', $instrumen)
            ->pluck('id_pertanyaan_screening');

        if ($idSoal->isEmpty()) {
            throw ValidationException::withMessages([
                'jawaban' => ["Soal {$instrumen} belum tersedia. Hubungi admin."],
            ]);
        }

        $data = $request->validate([
            'jawaban'                           => ['required', 'array', 'size:' . $idSoal->count()],
            'jawaban.*.id_pertanyaan_screening' => ['required', 'integer', 'distinct', Rule::in($idSoal->all())],
            'jawaban.*.skor_item'               => ['required', 'integer', 'in:0,1,2'], // 0=Tidak sama sekali, 1=Agak, 2=Sangat
        ], [
            'jawaban.size'                         => 'Semua :size pertanyaan harus dijawab.',
            'jawaban.*.id_pertanyaan_screening.in' => "Ada jawaban yang bukan soal {$instrumen}. Muat ulang halaman lalu coba lagi.",
        ]);

        $screening = DB::transaction(function () use ($anak, $instrumen, $usiaBulan, $data) {
            $screening = ScreeningAnak::create([
                'id_anak'                  => $anak->id_anak,
                'instrumen_digunakan'      => $instrumen,
                'usia_anak_saat_screening' => $usiaBulan, // disimpan supaya riwayat tetap menunjukkan usia saat tes
                'tanggal_screening'        => now(),
                'status_risiko'            => 'aman',
                'rekomendasi'              => 'aktivitas_parenting',
            ]);

            $screening->jawaban()->createMany(
                collect($data['jawaban'])->map(fn ($item) => [
                    'id_pertanyaan_screening' => $item['id_pertanyaan_screening'],
                    'skor_item'               => $item['skor_item'],
                ])->all()
            );

            return $this->scoringService->calculate($screening->id_screening);
        });

        return response()->json([
            'message'   => 'Screening anak berhasil diproses.',
            'screening' => $screening->load('jawaban.pertanyaan'),
        ], 201);
    }

    public function history(Request $request, int $idAnak): JsonResponse
    {
        $anak = $this->findOwnedChild($request, $idAnak);

        return response()->json(
            $anak->screenings()->orderByDesc('tanggal_screening')->get()
        );
    }

    public function show(Request $request, int $idAnak, int $idScreening): JsonResponse
    {
        $anak = $this->findOwnedChild($request, $idAnak);

        return response()->json(
            $anak->screenings()->with('jawaban.pertanyaan')->findOrFail($idScreening)
        );
    }

    /**
     * Hitung usia (bulan penuh) dari tanggal_lahir sampai hari ini, lalu pilih instrumen.
     *
     * @return array{0:int,1:string}
     */
    private function tentukanInstrumen(Anak $anak): array
    {
        $usiaBulan = $anak->usia_bulan;

        if ($usiaBulan === null) {
            throw ValidationException::withMessages([
                'anak' => ['Tanggal lahir anak belum diisi. Lengkapi data anak terlebih dahulu.'],
            ]);
        }

        $instrumen = ScreeningScoringService::instrumenUntukUsia($usiaBulan);

        if ($instrumen === null) {
            $pesan = $usiaBulan < ScreeningScoringService::USIA_MIN_BPSC
                ? 'Screening baru dapat dilakukan saat anak berusia minimal 1 bulan.'
                : 'Anak telah berusia lebih dari 65 bulan. Instrumen BPSC/PPSC tidak berlaku untuk usia ini.';

            throw ValidationException::withMessages(['anak' => [$pesan]]);
        }

        return [$usiaBulan, $instrumen];
    }

    private function findOwnedChild(Request $request, int $idAnak): Anak
    {
        return $request->user()->anak()->findOrFail($idAnak);
    }

    /**
     * Batasi screening ulang maksimal 1 kali setiap COOLDOWN_HARI (30 hari).
     */
    private function pastikanBolehScreening(Anak $anak): void
    {
        $latest = $anak->screenings()->orderByDesc('tanggal_screening')->first();
        if (! $latest) {
            return;
        }

        $jadwalBerikutnya = $latest->tanggal_screening
            ->copy()
            ->addDays(ScreeningScoringService::COOLDOWN_HARI);

        if (now()->lessThan($jadwalBerikutnya)) {
            $tanggal = $jadwalBerikutnya->locale('id')->translatedFormat('d F Y');
            throw ValidationException::withMessages([
                'anak' => ["Screening untuk {$anak->nama} sudah dilakukan. Screening berikutnya tersedia pada {$tanggal} (1 bulan sekali)."],
            ]);
        }
    }
}