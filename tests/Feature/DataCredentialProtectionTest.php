<?php

namespace Tests\Feature;

use App\Models\Materi;
use App\Models\PertanyaanQuiz;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class DataCredentialProtectionTest extends TestCase
{
    use RefreshDatabase;

    /**
     * 1. CREDENTIAL & SECRET TIDAK BOLEH TEREKSPOS KE END-USER
     * Memastikan password, remember_token, dan kunci_jawaban kuis tidak pernah muncul di JSON response,
     * serta file .env tidak ada di dalam folder public/ maupun frontend/src/.
     */
    public function test_credentials_and_secrets_are_never_exposed_to_end_user(): void
    {
        // Pastikan tidak ada file .env terekspos di direktori publik
        $this->assertFalse(File::exists(public_path('.env')));
        $this->assertFalse(File::exists(base_path('frontend/public/.env')));

        // Registrasi user dan cek respons API
        $res = $this->postJson('/api/register', [
            'nama_lengkap'          => 'Siti Aminah',
            'email'                 => 'siti_' . uniqid() . '@example.com',
            'password'              => 'RahasiaKuat123!',
            'password_confirmation' => 'RahasiaKuat123!',
        ]);

        $res->assertStatus(201)
            ->assertJsonMissingPath('user.password')
            ->assertJsonMissingPath('user.remember_token');

        $rawContent = $res->getContent();
        $this->assertStringNotContainsString('RahasiaKuat123!', $rawContent);
        $this->assertStringNotContainsString('$2y$', $rawContent); // Hash bcrypt tidak bocor ke JSON

        // Cek endpoint GET /api/me juga tidak membocorkan password/token
        $user = User::where('email', $res->json('user.email'))->first();
        Sanctum::actingAs($user);

        $this->getJson('/api/me')
             ->assertStatus(200)
             ->assertJsonMissingPath('password')
             ->assertJsonMissingPath('remember_token');

        // Cek endpoint soal kuis tidak membocorkan kunci_jawaban ke end-user
        $materi = Materi::create([
            'judul'           => 'Materi Uji Keamanan Data',
            'kategori_target' => 'umum',
            'tipe_konten'     => 'artikel',
        ]);
        $quiz = Quiz::create([
            'id_materi'      => $materi->id_materi,
            'judul_quiz'     => 'Kuis Uji',
            'min_skor_lulus' => 70,
        ]);
        PertanyaanQuiz::create([
            'id_quiz'         => $quiz->id_quiz,
            'teks_pertanyaan' => 'Pertanyaan contoh?',
            'pilihan_a'       => 'Opsi A',
            'pilihan_b'       => 'Opsi B',
            'kunci_jawaban'   => 'a',
            'urutan'          => 1,
        ]);

        $quizRes = $this->getJson("/api/materi/{$materi->id_materi}/quiz");
        $quizRes->assertStatus(200);
        $this->assertStringNotContainsString('kunci_jawaban', $quizRes->getContent());
    }

    /**
     * 2. PASSWORD TIDAK DISIMPAN DALAM BENTUK PLAINTEXT
     * Memastikan password di database tersimpan dalam bentuk hash satu arah (bcrypt/argon2)
     */
    public function test_passwords_are_stored_as_secure_hash_not_plaintext(): void
    {
        $plainPassword = 'PasswordSangatRahasia99!';
        $email = 'hashcheck_' . uniqid() . '@example.com';

        $this->postJson('/api/register', [
            'nama_lengkap'          => 'Dewi Lestari',
            'email'                 => $email,
            'password'              => $plainPassword,
            'password_confirmation' => $plainPassword,
        ])->assertStatus(201);

        // Baca langsung nilai mentah di kolom password database
        $storedPassword = DB::table('users')->where('email', $email)->value('password');

        $this->assertNotNull($storedPassword);
        $this->assertNotEquals($plainPassword, $storedPassword);
        $this->assertTrue(Hash::check($plainPassword, $storedPassword));
    }

    /**
     * 3. SELURUH INPUT DARI FRONTEND DIVALIDASI ULANG DI BACKEND
     * Memastikan bypass validasi frontend tetap ditolak oleh aturan validasi server (HTTP 422)
     */
    public function test_all_frontend_inputs_are_revalidated_on_backend(): void
    {
        // Bypass validasi registrasi (password pendek, email tidak valid, konfirmasi salah)
        $this->postJson('/api/register', [
            'nama_lengkap'          => '',
            'email'                 => 'bukan-format-email',
            'password'              => '123',
            'password_confirmation' => '456',
        ])->assertStatus(422)
          ->assertJsonValidationErrors(['nama_lengkap', 'email', 'password']);

        $user = User::create([
            'nama_lengkap' => 'Parent Validasi',
            'email'        => 'val_' . uniqid() . '@example.com',
            'password'     => Hash::make('Password123!'),
            'role'         => 'orang_tua',
        ]);
        Sanctum::actingAs($user);

        // Bypass validasi data anak (tanggal lahir masa depan, jenis kelamin invalid)
        $this->postJson('/api/anak', [
            'nama'          => '',
            'tanggal_lahir' => now()->addYear()->toDateString(),
            'jenis_kelamin' => 'X',
        ])->assertStatus(422)
          ->assertJsonValidationErrors(['nama', 'tanggal_lahir', 'jenis_kelamin']);

        // Bypass validasi skor asesmen di luar rentang skala 1-5
        $this->postJson('/api/assessment/submit', [
            'jawaban' => [
                ['id_pertanyaan_assessment' => 999999, 'skor_item' => 99],
            ],
        ])->assertStatus(422)
          ->assertJsonValidationErrors(['jawaban']);
    }

    /**
     * 4. PEMROSESAN DATA SENSITIF & TOKEN SESI YANG AMAN
     * Memastikan token akses langsung dicabut/invalid setelah logout dan error tidak membocorkan info sensitif
     */
    public function test_sensitive_session_tokens_are_revoked_on_logout_and_errors_are_safe(): void
    {
        $user = User::create([
            'nama_lengkap' => 'Parent Session',
            'email'        => 'sess_' . uniqid() . '@example.com',
            'password'     => Hash::make('Password123!'),
            'role'         => 'orang_tua',
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        // Akses sebelum logout berhasil
        $this->withHeader('Authorization', "Bearer {$token}")
             ->getJson('/api/me')
             ->assertStatus(200);

        // Logout mencabut token dari database
        $this->withHeader('Authorization', "Bearer {$token}")
             ->postJson('/api/logout')
             ->assertStatus(200);

        $this->assertDatabaseCount('personal_access_tokens', 0);

        // Akses resource yang tidak ada tidak membocorkan query SQL atau path server
        Sanctum::actingAs($user);
        $notFoundRes = $this->getJson('/api/anak/999999');
        $notFoundRes->assertStatus(404);
        $this->assertStringNotContainsString('SQLSTATE', $notFoundRes->getContent());
    }
}