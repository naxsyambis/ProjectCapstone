<?php

namespace App\Http\Controllers;

use App\Models\AssessmentPolaAsuh;
use App\Models\Materi;
use App\Models\ParentingMission;
use App\Models\PertanyaanAssessment;
use App\Models\PertanyaanScreening;
use App\Models\Quiz;
use App\Models\ScreeningAnak;
use App\Models\User;
use App\Services\ScreeningScoringService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    // ==========================================
    // 1. KELOLA USER
    // ==========================================

    public function getUsers(Request $request): JsonResponse
    {
        $perPage = min((int) $request->query('per_page', 15), 50);

        $query = User::select(['id_user', 'nama_lengkap', 'email', 'role', 'nomor_hp', 'tanggal_daftar'])
            ->withCount(['anak', 'assessments'])
            ->orderByDesc('id_user');

        return response()->json(
            $request->has('page') ? $query->paginate($perPage) : $query->limit(100)->get()
        );
    }

    public function storeUser(Request $request): JsonResponse
    {
        $data = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:150'],
            'email'        => ['required', 'email', 'max:150', 'unique:users,email'],
            'role'         => ['required', 'in:orang_tua,admin'],
            'nomor_hp'     => ['nullable', 'string', 'max:20'],
            'password'     => ['required', 'string', 'min:8'],
        ]);

        $data['password'] = Hash::make($data['password']);
        $user = User::create($data);

        return response()->json([
            'message' => 'User berhasil ditambahkan.',
            'user'    => $user,
        ], 201);
    }

    public function updateUser(Request $request, int $id): JsonResponse
    {
        $user = User::findOrFail($id);

        $data = $request->validate([
            'nama_lengkap' => ['sometimes', 'required', 'string', 'max:150'],
            'email'        => ['sometimes', 'required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id_user, 'id_user')],
            'role'         => ['sometimes', 'required', 'in:orang_tua,admin'],
            'nomor_hp'     => ['nullable', 'string', 'max:20'],
            'password'     => ['nullable', 'string', 'min:8'],
        ]);

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);

        return response()->json([
            'message' => 'Data user berhasil diperbarui.',
            'user'    => $user->fresh(),
        ]);
    }

    public function deleteUser(int $id): JsonResponse
    {
        $user = User::findOrFail($id);
        $user->delete();

        return response()->json(['message' => 'User berhasil dihapus.']);
    }

    // ==========================================
    // 2. SOAL ASESMEN ORANG TUA (PSDQ-SF)
    // ==========================================

    public function getPertanyaanAssessment(): JsonResponse
    {
        return response()->json(PertanyaanAssessment::orderBy('nomor_item')->get());
    }

    public function storePertanyaanAssessment(Request $request): JsonResponse
    {
        $data = $request->validate([
            'nomor_item'      => ['required', 'integer', 'min:1', 'unique:pertanyaan_assessment,nomor_item'],
            'teks_pertanyaan' => ['required', 'string'],
            'gaya_asuh'       => ['required', 'in:autoritatif,otoriter,permisif'],
            'dimensi'         => ['required', 'in:support_afeksi,regulasi,otonomi,koersi_fisik,hostilitas_verbal,hukuman,indulgensi'],
        ]);

        $soal = PertanyaanAssessment::create($data);

        return response()->json([
            'message' => 'Soal asesmen pola asuh berhasil ditambahkan.',
            'data'    => $soal,
        ], 201);
    }

    public function updatePertanyaanAssessment(Request $request, int $id): JsonResponse
    {
        $soal = PertanyaanAssessment::findOrFail($id);

        $data = $request->validate([
            'nomor_item'      => ['sometimes', 'required', 'integer', 'min:1', Rule::unique('pertanyaan_assessment', 'nomor_item')->ignore($soal->id_pertanyaan_assessment, 'id_pertanyaan_assessment')],
            'teks_pertanyaan' => ['sometimes', 'required', 'string'],
            'gaya_asuh'       => ['sometimes', 'required', 'in:autoritatif,otoriter,permisif'],
            'dimensi'         => ['sometimes', 'required', 'in:support_afeksi,regulasi,otonomi,koersi_fisik,hostilitas_verbal,hukuman,indulgensi'],
        ]);

        $soal->update($data);

        return response()->json([
            'message' => 'Soal asesmen berhasil diupdate.',
            'data'    => $soal->fresh(),
        ]);
    }

    public function deletePertanyaanAssessment(int $id): JsonResponse
    {
        $soal = PertanyaanAssessment::findOrFail($id);
        $soal->delete();

        return response()->json(['message' => 'Soal asesmen berhasil dihapus.']);
    }

    // ==========================================
    // 3. SOAL SKRINING ANAK (BPSC & PPSC)
    // ==========================================

    public function getPertanyaanScreening(): JsonResponse
    {
        return response()->json(
            PertanyaanScreening::orderBy('instrumen')->orderBy('nomor_item')->get()
        );
    }

        public function storePertanyaanScreening(Request $request): JsonResponse
    {
        $data = $request->validate([
            'instrumen'       => ['required', 'in:BPSC,PPSC'],
            'nomor_item'      => ['required', 'integer', 'min:1'],
            'subscale'        => ['required', 'string', 'max:60'],
            'teks_pertanyaan' => ['required', 'string'],
        ]);

        if ($error = $this->cekSubskala($data)) {
            return $error;
        }

        $exists = PertanyaanScreening::where('instrumen', $data['instrumen'])
            ->where('nomor_item', $data['nomor_item'])
            ->exists();

        if ($exists) {
            return response()->json([
                'message' => "Nomor item {$data['nomor_item']} untuk instrumen {$data['instrumen']} sudah digunakan.",
            ], 422);
        }

        $soal = PertanyaanScreening::create($data);

        return response()->json([
            'message' => 'Soal skrining anak berhasil ditambahkan.',
            'data'    => $soal,
        ], 201);
    }

    public function updatePertanyaanScreening(Request $request, int $id): JsonResponse
    {
        $soal = PertanyaanScreening::findOrFail($id);

        $data = $request->validate([
            'instrumen'       => ['sometimes', 'required', 'in:BPSC,PPSC'],
            'nomor_item'      => ['sometimes', 'required', 'integer', 'min:1'],
            'subscale'        => ['sometimes', 'required', 'string', 'max:60'],
            'teks_pertanyaan' => ['sometimes', 'required', 'string'],
        ]);

        $gabungan = array_merge($soal->only(['instrumen', 'subscale']), $data);
        if ($error = $this->cekSubskala($gabungan)) {
            return $error;
        }
        if (isset($data['subscale']) && $gabungan['instrumen'] === 'BPSC') {
            $data['subscale'] = $gabungan['subscale'];
        }

        $instrumen = $data['instrumen'] ?? $soal->instrumen;
        $nomor     = $data['nomor_item'] ?? $soal->nomor_item;

        $exists = PertanyaanScreening::where('instrumen', $instrumen)
            ->where('nomor_item', $nomor)
            ->where('id_pertanyaan_screening', '!=', $soal->id_pertanyaan_screening)
            ->exists();

        if ($exists) {
            return response()->json([
                'message' => "Nomor item {$nomor} untuk instrumen {$instrumen} sudah digunakan.",
            ], 422);
        }

        $soal->update($data);

        return response()->json([
            'message' => 'Soal skrining anak berhasil diupdate.',
            'data'    => $soal->fresh(),
        ]);
    }

    /**
     * Subskala BPSC harus salah satu dari 3 subskala resmi, karena dipakai untuk skoring.
     * Penulisan disamakan otomatis (mis. "Irritability" -> irritability).
     */
    private function cekSubskala(array &$data): ?JsonResponse
    {
        if (($data['instrumen'] ?? null) !== 'BPSC') {
            return null;
        }

        $data['subscale'] = ScreeningScoringService::normalisasiSubskala($data['subscale'] ?? '');

        if (!in_array($data['subscale'], ScreeningScoringService::SUBSKALA_BPSC, true)) {
            return response()->json([
                'message' => 'Subskala BPSC harus salah satu dari: irritability, inflexibility, difficulty_routines.',
            ], 422);
        }

        return null;
    }

    public function deletePertanyaanScreening(int $id): JsonResponse
    {
        $soal = PertanyaanScreening::findOrFail($id);
        $soal->delete();

        return response()->json(['message' => 'Soal skrining anak berhasil dihapus.']);
    }

    // ==========================================
    // 4. STATISTIK & HASIL
    // ==========================================

    public function getStats(): JsonResponse
    {
        return response()->json([
            'pengguna_terdaftar' => User::where('role', 'orang_tua')->count(),
            'assessment_selesai' => AssessmentPolaAsuh::count(),
            'screening_selesai'  => ScreeningAnak::count(),
            'perlu_perhatian'    => ScreeningAnak::where('status_risiko', 'at_risk')->count(),
        ]);
    }

    public function getHasilAssessment(Request $request): JsonResponse
    {
        $perPage = min((int) $request->query('per_page', 15), 50);

        $query = AssessmentPolaAsuh::select([
                'id_assessment',
                'id_user',
                'tanggal_assessment',
                'skor_autoritatif',
                'skor_otoriter',
                'skor_permisif',
                'gaya_dominan',
            ])
            ->with('user:id_user,nama_lengkap')
            ->orderByDesc('tanggal_assessment');

        return response()->json(
            $request->has('page') ? $query->paginate($perPage) : $query->limit(100)->get()
        );
    }

    public function getHasilScreening(Request $request): JsonResponse
    {
        $perPage = min((int) $request->query('per_page', 15), 50);

        // tanggal_lahir wajib ikut di-select karena model Anak menghitung usia_bulan dari kolom itu
        $query = ScreeningAnak::select([
                'id_screening',
                'id_anak',
                'instrumen_digunakan',
                'usia_anak_saat_screening',
                'tanggal_screening',
                'status_risiko',
                'rekomendasi',
            ])
            ->with([
                'anak:id_anak,id_user,nama,tanggal_lahir',
                'anak.user:id_user,nama_lengkap',
            ])
            ->orderByDesc('tanggal_screening');

        return response()->json(
            $request->has('page') ? $query->paginate($perPage) : $query->limit(100)->get()
        );
    }

    // ==========================================
    // 5. MATERI
    // ==========================================

    private function materiRules(bool $update): array
    {
        $req = $update ? ['sometimes', 'required'] : ['required'];

        return [
            'judul'           => [...$req, 'string', 'max:255'],
            'kategori_target' => [...$req, 'string', 'max:100'],
            'tipe_konten'     => [...$req, 'in:video,artikel,pdf,referensi'],
            'url_video'       => ['nullable', 'string', 'max:500'],
            'isi_artikel'     => ['nullable', 'string'],
            'ringkasan'       => ['nullable', 'string'],
            'referensi'       => ['nullable', 'string'],
            'durasi_menit'    => ['nullable', 'integer', 'min:1'],
        ];
    }

    public function storeMateri(Request $request): JsonResponse
    {
        $data = $request->validate($this->materiRules(false));
        $materi = Materi::create($data);

        return response()->json(['message' => 'Materi berhasil ditambahkan.', 'data' => $materi], 201);
    }

    public function updateMateri(Request $request, int $id): JsonResponse
    {
        $materi = Materi::findOrFail($id);
        $materi->update($request->validate($this->materiRules(true)));

        return response()->json(['message' => 'Materi berhasil diperbarui.', 'data' => $materi->fresh()]);
    }

    // ==========================================
    // 6. QUIZ
    // ==========================================

    public function getQuizList(): JsonResponse
    {
        $data = Quiz::with('materi:id_materi,judul')->withCount('pertanyaan')->get();
        return response()->json($data);
    }

    public function storeQuiz(Request $request): JsonResponse
    {
        $data = $request->validate([
            'id_materi'         => ['required', 'integer', 'exists:materi,id_materi', 'unique:quiz,id_materi'],
            'judul_quiz'        => ['required', 'string', 'max:255'],
            'deskripsi'         => ['nullable', 'string'],
            'batas_waktu_menit' => ['nullable', 'integer', 'min:1'],
            'min_skor_lulus'    => ['required', 'numeric', 'min:0', 'max:100'],
        ]);

        $quiz = Quiz::create($data);

        return response()->json(['message' => 'Kuis berhasil ditambahkan.', 'data' => $quiz], 201);
    }

    public function updateQuiz(Request $request, int $id): JsonResponse
    {
        $quiz = Quiz::findOrFail($id);

        $data = $request->validate([
            'id_materi'         => ['sometimes', 'required', 'integer', 'exists:materi,id_materi', Rule::unique('quiz', 'id_materi')->ignore($quiz->id_quiz, 'id_quiz')],
            'judul_quiz'        => ['sometimes', 'required', 'string', 'max:255'],
            'deskripsi'         => ['nullable', 'string'],
            'batas_waktu_menit' => ['nullable', 'integer', 'min:1'],
            'min_skor_lulus'    => ['sometimes', 'required', 'numeric', 'min:0', 'max:100'],
        ]);

        $quiz->update($data);

        return response()->json(['message' => 'Kuis berhasil diperbarui.', 'data' => $quiz->fresh()]);
    }

    // ==========================================
    // 7. MISI PARENTING
    // ==========================================

    private function missionRules(bool $update): array
    {
        $req = $update ? ['sometimes', 'required'] : ['required'];

        return [
            'id_materi'        => [...$req, 'integer', 'exists:materi,id_materi'],
            'judul_misi'       => [...$req, 'string', 'max:255'],
            'deskripsi'        => ['nullable', 'string'],
            'poin'             => [...$req, 'integer', 'min:0'],
            'tenggat_hari'     => ['nullable', 'integer', 'min:1'],
            'badge_reward'     => ['nullable', 'string', 'max:100'],
            'usia_min_bulan'   => [...$req, 'integer', 'min:0', 'max:255'],
            'usia_maks_bulan'  => [...$req, 'integer', 'min:0', 'max:255'],
            'sumber_aktivitas' => ['nullable', 'string', 'max:200'],
        ];
    }

    public function getMissionsList(): JsonResponse
    {
        $data = ParentingMission::with('materi:id_materi,judul')->get();
        return response()->json($data);
    }

    public function storeMission(Request $request): JsonResponse
    {
        $data = $request->validate($this->missionRules(false));
        $misi = ParentingMission::create($data);

        return response()->json(['message' => 'Misi berhasil ditambahkan.', 'data' => $misi], 201);
    }

    public function updateMission(Request $request, int $id): JsonResponse
    {
        $misi = ParentingMission::findOrFail($id);
        $misi->update($request->validate($this->missionRules(true)));

        return response()->json(['message' => 'Misi berhasil diperbarui.', 'data' => $misi->fresh()]);
    }
}
