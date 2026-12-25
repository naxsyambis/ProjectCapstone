<?php

namespace Tests\Feature;

use App\Models\Anak;
use App\Models\AssessmentPolaAsuh;
use App\Models\ScreeningAnak;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class SecurityTest extends TestCase
{
    use RefreshDatabase;

    private function buatUser(string $role = 'orang_tua', ?string $email = null): User
    {
        return User::create([
            'nama_lengkap' => 'User ' . uniqid(),
            'email'        => $email ?? 'user_' . uniqid() . '@example.com',
            'password'     => Hash::make('Password123!'),
            'role'         => $role,
        ]);
    }

    private function buatAnak(User $orangTua): Anak
    {
        return Anak::create([
            'id_user'       => $orangTua->id_user,
            'nama'          => 'Anak ' . uniqid(),
            'tanggal_lahir' => now()->subMonths(12)->toDateString(),
            'jenis_kelamin' => 'L',
        ]);
    }

    /**
     * 1. GENTING: Unauthenticated Access (Guest tidak boleh menyentuh endpoint privat & admin)
     */
    public function test_unauthenticated_users_cannot_access_protected_endpoints(): void
    {
        $this->getJson('/api/me')->assertStatus(401);
        $this->getJson('/api/anak')->assertStatus(401);
        $this->getJson('/api/assessment/history')->assertStatus(401);
        $this->getJson('/api/admin/users')->assertStatus(401);
    }

    /**
     * 2. GENTING: Broken Function Level Authorization / Privilege Escalation (Role orang_tua ditolak di route admin)
     */
    public function test_orang_tua_cannot_access_admin_endpoints(): void
    {
        $orangTua = $this->buatUser('orang_tua');
        Sanctum::actingAs($orangTua);

        $this->getJson('/api/admin/ping')->assertStatus(403);
        $this->getJson('/api/admin/users')->assertStatus(403);
        $this->getJson('/api/admin/stats')->assertStatus(403);
        $this->deleteJson("/api/admin/users/{$orangTua->id_user}")->assertStatus(403);
    }

    /**
     * 3. GENTING: IDOR (User A tidak boleh melihat, mengubah, atau menghapus data anak/screening/assessment milik User B)
     */
    public function test_user_cannot_access_or_modify_other_users_private_resources_idor(): void
    {
        $userA = $this->buatUser('orang_tua');
        $userB = $this->buatUser('orang_tua');

        $anakMilikB = $this->buatAnak($userB);

        $assessmentMilikB = AssessmentPolaAsuh::create([
            'id_user'            => $userB->id_user,
            'tanggal_assessment' => now(),
        ]);

        $screeningMilikB = ScreeningAnak::create([
            'id_anak'                  => $anakMilikB->id_anak,
            'instrumen_digunakan'      => 'BPSC',
            'usia_anak_saat_screening' => 12,
            'tanggal_screening'        => now(),
            'status_risiko'            => 'aman',
            'rekomendasi'              => 'aktivitas_parenting',
        ]);

        // Login sebagai User A dan coba akses resource milik User B
        Sanctum::actingAs($userA);

        $this->getJson("/api/anak/{$anakMilikB->id_anak}")->assertStatus(404);
        $this->putJson("/api/anak/{$anakMilikB->id_anak}", ['nama' => 'Hacked'])->assertStatus(404);
        $this->deleteJson("/api/anak/{$anakMilikB->id_anak}")->assertStatus(404);

        $this->getJson("/api/assessment/{$assessmentMilikB->id_assessment}")->assertStatus(404);
        $this->getJson("/api/anak/{$anakMilikB->id_anak}/screening/history")->assertStatus(404);
        $this->getJson("/api/anak/{$anakMilikB->id_anak}/screening/{$screeningMilikB->id_screening}")->assertStatus(404);
    }

    /**
     * 4. GENTING: Mass Assignment / Privilege Escalation saat Register & Update Profil
     */
    public function test_user_cannot_escalate_role_to_admin_on_register_or_profile_update(): void
    {
        // Coba sisipkan role=admin saat registrasi
        $response = $this->postJson('/api/register', [
            'nama_lengkap'          => 'Attacker User',
            'email'                 => 'attacker@example.com',
            'password'              => 'Password123!',
            'password_confirmation' => 'Password123!',
            'role'                  => 'admin',
        ]);

        $response->assertStatus(201);
        $attacker = User::where('email', 'attacker@example.com')->firstOrFail();
        $this->assertNotEquals('admin', $attacker->role);

        // Coba sisipkan role=admin saat update profil
        Sanctum::actingAs($attacker);
        $this->putJson('/api/profil', [
            'nama_lengkap' => 'Attacker Updated',
            'role'         => 'admin',
        ])->assertStatus(200);

        $this->assertNotEquals('admin', $attacker->fresh()->role);
    }

    /**
     * 5. GENTING: SQL Injection & Rate Limiting (Brute Force Protection) di Login
     */
    public function test_login_prevents_sql_injection_and_enforces_rate_limit(): void
    {
        $this->buatUser('orang_tua', 'target@example.com');

        // Percobaan SQL Injection klasik
        $this->postJson('/api/login', [
            'email'    => "' OR '1'='1",
            'password' => "' OR '1'='1",
        ])->assertStatus(422);

        // Route /api/login punya throttle:5,1 -> percobaan ke-6 dalam 1 menit harus kena 429 Too Many Requests
        for ($i = 0; $i < 4; $i++) {
            $this->postJson('/api/login', [
                'email'    => 'target@example.com',
                'password' => 'SalahPassword!',
            ])->assertStatus(422);
        }

        $this->postJson('/api/login', [
            'email'    => 'target@example.com',
            'password' => 'SalahPassword!',
        ])->assertStatus(429);
    }

    /**
     * 6. GENTING: Malicious File Upload (Menolak file PHP/executable yang disamarkan pada upload foto profil)
     */
    public function test_profile_photo_upload_rejects_non_image_or_php_payload(): void
    {
        Storage::fake('public');
        $user = $this->buatUser('orang_tua');
        Sanctum::actingAs($user);

        $fakeShell = UploadedFile::fake()->create('shell.php', 10, 'application/x-httpd-php');

        $this->postJson('/api/profil/foto', [
            'foto' => $fakeShell,
        ])->assertStatus(422)
          ->assertJsonValidationErrors(['foto']);
    }
}