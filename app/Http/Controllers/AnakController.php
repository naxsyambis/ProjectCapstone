<?php

namespace App\Http\Controllers;

use App\Models\Anak;
use App\Services\ScreeningScoringService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AnakController extends Controller
{
    
    public function index(Request $request): JsonResponse
    {
        $anakList = $request->user()
            ->anak()
            ->with(['screenings' => fn ($q) => $q->orderByDesc('tanggal_screening')])
            ->orderBy('nama')
            ->get()
            ->map(fn (Anak $anak) => $this->formatAnakWithScreening($anak));

        return response()->json($anakList);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'nama'          => ['required', 'string', 'max:100'],
            'tanggal_lahir' => ['required', 'date', 'before_or_equal:today'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'catatan'       => ['nullable', 'string'],
        ]);

        
        $anak = $request->user()->anak()->create($data);

        return response()->json($anak->fresh(), 201);
    }

    public function show(Request $request, int $id): JsonResponse
    {
        $anak = $this->findOwned($request, $id)->load([
            'screenings' => fn ($q) => $q->orderByDesc('tanggal_screening'),
        ]);

        return response()->json($this->formatAnakWithScreening($anak));
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $anak = $this->findOwned($request, $id);

        $data = $request->validate([
            'nama'          => ['sometimes', 'required', 'string', 'max:100'],
            'tanggal_lahir' => ['sometimes', 'required', 'date', 'before_or_equal:today'],
            'jenis_kelamin' => ['sometimes', 'required', 'in:L,P'],
            'catatan'       => ['nullable', 'string'],
        ]);

        $anak->update($data);

        return response()->json($anak->fresh());
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        
        $this->findOwned($request, $id)->delete();

        return response()->json(['message' => 'Data anak dihapus.']);
    }

    
    private function findOwned(Request $request, int $id): Anak
    {
        return $request->user()->anak()->findOrFail($id);
    }

    /** Sisipkan ringkasan status screening terbaru & jadwal berikutnya (cooldown 30 hari). */
    private function formatAnakWithScreening(Anak $anak): array
    {
        $latest = $anak->screenings->first();
        $data = $anak->toArray();
        unset($data['screenings']);

        if (! $latest) {
            $data['screening'] = [
                'status'            => 'belum_pernah',
                'terakhir'          => null,
                'jadwal_berikutnya' => null,
                'status_risiko'     => null,
                'bisa_ulang'        => true,
                'sisa_hari'         => null,
            ];

            return $data;
        }

        $jadwalBerikutnya = $latest->tanggal_screening
            ->copy()
            ->addDays(ScreeningScoringService::COOLDOWN_HARI);
        $jatuhTempo = now()->greaterThanOrEqualTo($jadwalBerikutnya);
        $sisaHari = $jatuhTempo ? 0 : (int) ceil(now()->floatDiffInDays($jadwalBerikutnya));

        $data['screening'] = [
            'status'            => $jatuhTempo ? 'jatuh_tempo' : 'selesai',
            'terakhir'          => $latest->tanggal_screening->toDateString(),
            'jadwal_berikutnya' => $jadwalBerikutnya->toDateString(),
            'status_risiko'     => $latest->status_risiko,
            'bisa_ulang'        => $jatuhTempo,
            'sisa_hari'         => $sisaHari,
        ];

        return $data;
    }
}
