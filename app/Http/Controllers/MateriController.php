<?php

namespace App\Http\Controllers;

use App\Models\Materi;
use App\Models\ProgressMateri;
use App\Models\RekomendasiMateri;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MateriController extends Controller
{
    

    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $rekomendasiTerakhir = RekomendasiMateri::where('id_user', $user->id_user)
            ->latest('tanggal_dibuat')
            ->first();

        $query = Materi::query();

        if ($request->filled('kategori_target')) {
            $query->where('kategori_target', $request->query('kategori_target'));
        } elseif ($request->boolean('recommended_only') && $rekomendasiTerakhir) {
            $query->whereIn('kategori_target', [$rekomendasiTerakhir->kategori_target, 'umum']);
        }

        if ($request->filled('tipe_konten')) {
            $query->where('tipe_konten', $request->query('tipe_konten'));
        }

        $perPage = min((int) $request->query('per_page', 20), 50);

        $query->select([
                'id_materi',
                'judul',
                'kategori_target',
                'tipe_konten',
                'ringkasan',
                'durasi_menit',
                'created_at',
            ])
            ->with(['quiz:id_quiz,id_materi,judul_quiz'])
            ->with(['progress' => function ($q) use ($user) {
                $q->select(['id_progress', 'id_user', 'id_materi', 'persentase', 'status', 'tanggal_selesai'])
                  ->where('id_user', $user->id_user);
            }])
            ->latest('created_at');

        if ($request->has('page')) {
            $paginated = $query->paginate($perPage);

            return response()->json([
                'rekomendasi_aktif' => $rekomendasiTerakhir?->kategori_target ?? 'umum',
                'total'             => $paginated->total(),
                'current_page'      => $paginated->currentPage(),
                'last_page'         => $paginated->lastPage(),
                'data'              => $paginated->items(),
            ]);
        }

        $materiList = $query->limit(100)->get();

        return response()->json([
            'rekomendasi_aktif' => $rekomendasiTerakhir?->kategori_target ?? 'umum',
            'total'             => $materiList->count(),
            'data'              => $materiList,
        ]);
    }

    

    public function show(Request $request, int $id): JsonResponse
    {
        $user = $request->user();

        $materi = Materi::with(['quiz.pertanyaan', 'missions'])
            ->with(['progress' => function ($q) use ($user) {
                $q->where('id_user', $user->id_user);
            }])
            ->findOrFail($id);

        return response()->json($materi);
    }

    

    public function updateProgress(Request $request, int $id): JsonResponse
    {
        $materi = Materi::findOrFail($id);
        $user = $request->user();

        $data = $request->validate([
            'persentase' => ['required', 'integer', 'min:0', 'max:100'],
        ]);

        $persentase = (int) $data['persentase'];
        $status = 'sedang_belajar';
        $tanggalSelesai = null;

        if ($persentase >= 100) {
            $status = 'selesai';
            $tanggalSelesai = now();
        } elseif ($persentase === 0) {
            $status = 'belum_mulai';
        }

        $progress = ProgressMateri::updateOrCreate(
            [
                'id_user'   => $user->id_user,
                'id_materi' => $materi->id_materi,
            ],
            [
                'persentase'      => $persentase,
                'status'          => $status,
                'tanggal_selesai' => $tanggalSelesai,
            ]
        );

        return response()->json([
            'message'  => 'Progress materi berhasil diperbarui.',
            'progress' => $progress,
        ]);
    }

    

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'judul'           => ['required', 'string', 'max:255'],
            'kategori_target' => ['required', 'in:otoriter_ke_demokratis,permisif_ke_demokratis,penguatan_demokratis,demokratis_tendensi_kontrol,demokratis_tendensi_longgar,pola_asuh_campuran,umum'],
            'tipe_konten'     => ['required', 'in:video,artikel,pdf,referensi'],
            'url_video'       => ['nullable', 'string', 'max:500'],
            'isi_artikel'     => ['nullable', 'string'],
            'ringkasan'       => ['nullable', 'string'],
            'url_pdf'         => ['nullable', 'string', 'max:500'],
            'referensi'       => ['nullable', 'string'],
            'durasi_menit'    => ['nullable', 'integer', 'min:1'],
        ]);

        $materi = Materi::create($data);

        return response()->json([
            'message' => 'Materi berhasil ditambahkan.',
            'data'    => $materi,
        ], 201);
    }

    

    public function update(Request $request, int $id): JsonResponse
    {
        $materi = Materi::findOrFail($id);

        $data = $request->validate([
            'judul'           => ['sometimes', 'required', 'string', 'max:255'],
            'kategori_target' => ['sometimes', 'required', 'in:otoriter_ke_demokratis,permisif_ke_demokratis,penguatan_demokratis,demokratis_tendensi_kontrol,demokratis_tendensi_longgar,pola_asuh_campuran,umum'],
            'tipe_konten'     => ['sometimes', 'required', 'in:video,artikel,pdf,referensi'],
            'url_video'       => ['nullable', 'string', 'max:500'],
            'isi_artikel'     => ['nullable', 'string'],
            'ringkasan'       => ['nullable', 'string'],
            'url_pdf'         => ['nullable', 'string', 'max:500'],
            'referensi'       => ['nullable', 'string'],
            'durasi_menit'    => ['nullable', 'integer', 'min:1'],
        ]);

        $materi->update($data);

        return response()->json([
            'message' => 'Materi berhasil diupdate.',
            'data'    => $materi->fresh(),
        ]);
    }

    

    public function destroy(int $id): JsonResponse
    {
        $materi = Materi::findOrFail($id);
        $materi->delete();

        return response()->json(['message' => 'Materi berhasil dihapus.']);
    }
}
