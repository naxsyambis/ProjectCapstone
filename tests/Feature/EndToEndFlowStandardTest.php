<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class EndToEndFlowStandardTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Skenario Pengujian Repeatable Lengkap:
     * 1. Login & autentikasi token
     * 2. Tambah data (Create)
     * 3. Edit data (Update)
     * 4. Hapus data (Delete)
     * 5. Validasi hak akses (Unauthorized & Role Restriction)
     */
    public function test_complete_repeatable_flow_login_crud_and_access_validation(): void
    {
        // Siapkan dummy user untuk pengujian ulang otomatis
        $parent = User::create([
            'nama_lengkap' => 'Rina Kartika',
            'email'        => 'rina.parent@example.com',
            'password'     => Hash::make('Password123!'),
            'role'         => 'orang_tua',
        ]);

        // 1. VALIDASI AKSES SEBELUM LOGIN (Harus ditolak 401)
        $this->getJson('/api/anak')->assertStatus(401);

        // 2. ALUR LOGIN (Kredensial salah ditolak, kredensial benar mendapat token)
        $this->postJson('/api/login', [
            'email'    => 'rina.parent@example.com',
            'password' => 'SalahPassword',
        ])->assertStatus(422);

        $loginRes = $this->postJson('/api/login', [
            'email'    => 'rina.parent@example.com',
            'password' => 'Password123!',
        ]);
        $loginRes->assertStatus(200)->assertJsonStructure(['token', 'user']);
        $token = $loginRes->json('token');

        $headers = ['Authorization' => "Bearer {$token}"];

        // 3. TAMBAH DATA (Create Data Anak)
        $createRes = $this->withHeaders($headers)->postJson('/api/anak', [
            'nama'          => 'Arka Pratama',
            'tanggal_lahir' => now()->subMonths(12)->toDateString(),
            'jenis_kelamin' => 'L',
            'catatan'       => 'Data awal dari automated test',
        ]);
        $createRes->assertStatus(201)->assertJsonPath('nama', 'Arka Pratama');
        $idAnak = $createRes->json('id_anak');

        // 4. EDIT DATA (Update Data Anak)
        $updateRes = $this->withHeaders($headers)->putJson("/api/anak/{$idAnak}", [
            'nama'    => 'Arka Pratama Nugraha',
            'catatan' => 'Data setelah diubah',
        ]);
        $updateRes->assertStatus(200)->assertJsonPath('nama', 'Arka Pratama Nugraha');

        // 5. VALIDASI HAK AKSES ROLE ADMIN (Orang tua tidak boleh akses endpoint admin)
        $this->withHeaders($headers)
             ->getJson('/api/admin/users')
             ->assertStatus(403);

        // 6. HAPUS DATA (Delete Data Anak)
        $this->withHeaders($headers)
             ->deleteJson("/api/anak/{$idAnak}")
             ->assertStatus(200);

        $this->assertDatabaseMissing('anak', ['id_anak' => $idAnak]);
    }
    /**
     * Skenario Pengujian Repeatable Khusus Role Admin:
     * 1. Login sebagai Admin
     * 2. Membaca Statistik Dashboard Admin
     * 3. Tambah Soal Asesmen (Create)
     * 4. Edit Soal Asesmen (Update)
     * 5. Hapus Soal Asesmen (Delete)
     */
    public function test_admin_repeatable_flow_login_stats_and_crud(): void
    {
        User::create([
            'nama_lengkap' => 'Admin VidyaParent',
            'email'        => 'admin@vidyaparent.test',
            'password'     => Hash::make('Admin123!'),
            'role'         => 'admin',
        ]);

        // 1. LOGIN ADMIN
        $loginRes = $this->postJson('/api/login', [
            'email'    => 'admin@vidyaparent.test',
            'password' => 'Admin123!',
        ]);
        $loginRes->assertStatus(200)->assertJsonPath('user.role', 'admin');
        $adminToken = $loginRes->json('token');

        $headers = ['Authorization' => "Bearer {$adminToken}"];

        // 2. BACA STATISTIK ADMIN (Read)
        $this->withHeaders($headers)
             ->getJson('/api/admin/stats')
             ->assertStatus(200)
             ->assertJsonStructure([
                 'pengguna_terdaftar',
                 'assessment_selesai',
                 'screening_selesai',
                 'perlu_perhatian',
             ]);

        // 3. TAMBAH SOAL ASESMEN (Create)
        $createSoalRes = $this->withHeaders($headers)->postJson('/api/admin/pertanyaan-assessment', [
            'nomor_item'      => 99,
            'teks_pertanyaan' => 'Saya mendengarkan pendapat anak sebelum mengambil keputusan.',
            'gaya_asuh'       => 'autoritatif',
            'dimensi'         => 'support_afeksi',
        ]);
        $createSoalRes->assertStatus(201);
        $idSoal = $createSoalRes->json('data.id_pertanyaan_assessment');

        // 4. EDIT SOAL ASESMEN (Update)
        $this->withHeaders($headers)->putJson("/api/admin/pertanyaan-assessment/{$idSoal}", [
            'teks_pertanyaan' => 'Saya berdiskusi dengan anak mengenai aturan di rumah.',
        ])->assertStatus(200)
          ->assertJsonPath('data.teks_pertanyaan', 'Saya berdiskusi dengan anak mengenai aturan di rumah.');

        // 5. HAPUS SOAL ASESMEN (Delete)
        $this->withHeaders($headers)
             ->deleteJson("/api/admin/pertanyaan-assessment/{$idSoal}")
             ->assertStatus(200);

        $this->assertDatabaseMissing('pertanyaan_assessment', [
            'id_pertanyaan_assessment' => $idSoal,
        ]);
    }
}