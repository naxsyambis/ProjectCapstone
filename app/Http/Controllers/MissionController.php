<?php

namespace App\Http\Controllers;

use App\Models\Anak;
use App\Models\ParentingMission;
use App\Models\ProgressMission;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MissionController extends Controller
{
    /**
     * Daftar misi parenting untuk anak tertentu.
     * Difilter dinamis berdasarkan usia anak (bulan).
     */
    public function indexByAnak(Request $request, int $idAnak): JsonResponse
    {
        $anak = $request->user()->anak()->findOrFail($idAnak);
        $usiaBulan = $anak->usia_bulan;

        $latestScreening = $anak->screenings()->orderByDesc('tanggal_screening')->first();
        $statusScreening = match (true) {
            ! $latestScreening                         => 'belum_pernah',
            $latestScreening->status_risiko === 'at_risk' => 'at_risk',
            default                                    => 'aman',
        };

        // Ambil semua misi yang mencakup usia anak
        $allMissions = ParentingMission::where('usia_min_bulan', '<=', $usiaBulan)
            ->where('usia_maks_bulan', '>=', $usiaBulan)
            ->with(['materi:id_materi,judul,kategori_target'])
            ->with(['progress' => function ($q) use ($anak) {
                $q->where('id_anak', $anak->id_anak);
            }])
            ->orderBy('id_misi')
            ->get();

        // Pilih maksimal 1 misi untuk hari ini:
        // 1) Misi yang diselesaikan hari ini (tetap tampil dengan status selesai)
        // 2) Misi yang sedang berjalan
        // 3) Misi berikutnya yang belum selesai
        $misiSelesaiHariIni = $allMissions->first(function ($m) {
            $prog = $m->progress->first();
            return $prog?->tanggal_selesai && $prog->tanggal_selesai->isToday();
        });

        $misiBerjalan = $allMissions->first(function ($m) {
            $prog = $m->progress->first();
            return $prog && $prog->tanggal_mulai && ! $prog->tanggal_selesai;
        });

        $misiBerikutnya = $allMissions->first(function ($m) {
            $prog = $m->progress->first();
            return ! $prog || ! $prog->tanggal_selesai;
        });

        $misiHariIni = $misiSelesaiHariIni ?? $misiBerjalan ?? $misiBerikutnya;
        $semuaSelesai = $allMissions->isNotEmpty() && $misiHariIni === null;

        $poinTotal = (int) ProgressMission::where('id_anak', $anak->id_anak)
            ->whereNotNull('tanggal_selesai')
            ->with('misi:id_misi,poin')
            ->get()
            ->sum(fn ($p) => $p->misi?->poin ?? 0);

        $tanggalSelesaiMingguIni = ProgressMission::where('id_anak', $anak->id_anak)
            ->whereNotNull('tanggal_selesai')
            ->whereBetween('tanggal_selesai', [now()->startOfWeek(), now()->endOfWeek()])
            ->pluck('tanggal_selesai')
            ->map(fn ($dt) => $dt->toDateString())
            ->unique()
            ->values();

        $lencana = $allMissions
            ->filter(fn ($m) => ! empty($m->badge_reward))
            ->map(function ($m) {
                $prog = $m->progress->first();
                $diraih = (bool) $prog?->tanggal_selesai;
                return [
                    'id'     => 'badge-' . $m->id_misi,
                    'nama'   => $m->badge_reward,
                    'ikon'   => 'trofi',
                    'status' => $diraih ? 'diraih' : 'terkunci',
                    'info'   => $diraih ? 'Misi selesai' : $m->judul_misi,
                ];
            })
            ->values();

        return response()->json([
            'anak'                      => $anak->only(['id_anak', 'nama', 'tanggal_lahir', 'usia_bulan']),
            'status_screening'          => $statusScreening,
            'poin_total'                => $poinTotal,
            'total_misi'                => $allMissions->count(),
            'selesai_total'             => $allMissions->filter(fn ($m) => (bool) $m->progress->first()?->tanggal_selesai)->count(),
            'semua_selesai'             => $semuaSelesai,
            'tanggal_selesai_minggu_ini'=> $tanggalSelesaiMingguIni,
            'lencana'                   => $lencana,
            'data'                      => $misiHariIni ? [$misiHariIni] : [],
        ]);
    }

    /**
     * Mulai mengerjakan suatu misi untuk anak tertentu
     */
    public function start(Request $request, int $idAnak, int $idMisi): JsonResponse
    {
        $anak = $request->user()->anak()->findOrFail($idAnak);
        $misi = ParentingMission::findOrFail($idMisi);

        $progress = ProgressMission::firstOrCreate(
            [
                'id_anak' => $anak->id_anak,
                'id_misi' => $misi->id_misi,
            ],
            [
                'tanggal_mulai' => now(),
            ]
        );

        return response()->json([
            'message'  => 'Misi berhasil dimulai.',
            'progress' => $progress->load('misi'),
        ]);
    }

    /**
     * Selesaikan misi dan simpan catatan refleksi
     */
    public function complete(Request $request, int $idAnak, int $idMisi): JsonResponse
    {
        $anak = $request->user()->anak()->findOrFail($idAnak);
        $misi = ParentingMission::findOrFail($idMisi);

        $data = $request->validate([
            'catatan' => ['nullable', 'string'],
        ]);

        $existing = ProgressMission::where('id_anak', $anak->id_anak)
            ->where('id_misi', $misi->id_misi)
            ->first();

        $progress = ProgressMission::updateOrCreate(
            [
                'id_anak' => $anak->id_anak,
                'id_misi' => $misi->id_misi,
            ],
            [
                'tanggal_mulai'   => $existing?->tanggal_mulai ?? now(),
                'tanggal_selesai' => now(),
                'catatan'         => $data['catatan'] ?? null,
            ]
        );

        return response()->json([
            'message'     => "Selamat! Misi '{$misi->judul_misi}' telah diselesaikan (+{$misi->poin} poin).",
            'poin_didapat'=> $misi->poin,
            'progress'    => $progress->load('misi'),
        ]);
    }

    /**
     * [ADMIN] Buat misi parenting baru
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'id_materi'        => ['required', 'integer', 'exists:materi,id_materi'],
            'judul_misi'       => ['required', 'string', 'max:255'],
            'deskripsi'        => ['nullable', 'string'],
            'poin'             => ['nullable', 'integer', 'min:1'],
            'tenggat_hari'     => ['nullable', 'integer', 'min:1'],
            'badge_reward'     => ['nullable', 'string', 'max:100'],
            'usia_min_bulan'   => ['required', 'integer', 'min:0'],
            'usia_maks_bulan'  => ['required', 'integer', 'gte:usia_min_bulan'],
            'sumber_aktivitas' => ['nullable', 'string', 'max:200'],
        ]);

        $misi = ParentingMission::create($data);

        return response()->json([
            'message' => 'Misi parenting berhasil dibuat.',
            'data'    => $misi,
        ], 201);
    }

    /**
     * [ADMIN] Hapus misi parenting
     */
    public function destroy(int $id): JsonResponse
    {
        $misi = ParentingMission::findOrFail($id);
        $misi->delete();

        return response()->json(['message' => 'Misi berhasil dihapus.']);
    }
}
