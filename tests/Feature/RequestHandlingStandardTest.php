<?php

namespace Tests\Feature;

use App\Http\Middleware\LimitRequestSize;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class RequestHandlingStandardTest extends TestCase
{
    use RefreshDatabase;

    private function buatUser(): User
    {
        return User::create([
            'nama_lengkap' => 'Parent Tester',
            'email'        => 'parent_' . uniqid() . '@example.com',
            'password'     => Hash::make('Password123!'),
            'role'         => 'orang_tua',
        ]);
    }

    /**
     * 1. KONFIGURASI API TERPUSAT & ENVIRONMENT (.env)
     * Memastikan frontend memakai VITE_API_BASE_URL dan .env.example menyediakan template variabel sensitif
     */
    public function test_api_configuration_is_centralized_and_env_driven(): void
    {
        $clientJs = File::get(base_path('frontend/src/api/client.js'));
        $this->assertStringContainsString('import.meta.env.VITE_API_BASE_URL', $clientJs);
        $this->assertStringContainsString('axios.create', $clientJs);

        $envExample = File::get(base_path('.env.example'));
        $this->assertStringContainsString('APP_KEY=', $envExample);
        $this->assertStringContainsString('DB_PASSWORD=', $envExample);
    }

    /**
     * 2. PAYLOAD AMAN (<= 10 KB) DITERIMA NORMAL
     * Memastikan request wajar di bawah 10 KB tetap diproses tanpa terblokir
     */
    public function test_normal_payload_under_10kb_is_accepted(): void
    {
        $user = $this->buatUser();
        Sanctum::actingAs($user);

        $response = $this->postJson('/api/anak', [
            'nama'          => 'Bima Sakti',
            'tanggal_lahir' => now()->subMonths(10)->toDateString(),
            'jenis_kelamin' => 'L',
            'catatan'       => 'Anak sehat dan aktif.',
        ]);

        $response->assertStatus(201);
    }

    /**
     * 3. PEMBATASAN PAYLOAD BESAR (> 10 KB & Simulasi 10 MB) DITOLAK (HTTP 413)
     * Memastikan sistem menolak payload melebihi batas 10 KB agar tidak rentan overloading
     */
    public function test_oversized_payload_exceeding_10kb_is_rejected_with_413(): void
    {
        $user = $this->buatUser();
        Sanctum::actingAs($user);

        // Simulasi payload > 10 KB (15 KB)
        $oversizedCatatan = str_repeat('A', LimitRequestSize::MAX_API_BYTES + 5000);

        $this->postJson('/api/anak', [
            'nama'          => 'Bima Sakti',
            'tanggal_lahir' => now()->subMonths(10)->toDateString(),
            'jenis_kelamin' => 'L',
            'catatan'       => $oversizedCatatan,
        ])->assertStatus(413);

        // Simulasi payload raksasa 10 MB (10.485.760 bytes) dikirim langsung ke endpoint API
        $huge10MbPayload = json_encode([
            'email'    => 'user@example.com',
            'password' => str_repeat('P', 10 * 1024 * 1024),
        ]);

        $this->call(
            'POST',
            '/api/login',
            [],
            [],
            [],
            ['CONTENT_TYPE' => 'application/json', 'HTTP_ACCEPT' => 'application/json'],
            $huge10MbPayload
        )->assertStatus(413);
    }

    /**
     * 4. PEMBATASAN UKURAN QUERY STRING (> 10 KB) DITOLAK (HTTP 413)
     */
    public function test_oversized_query_string_exceeding_10kb_is_rejected_with_413(): void
    {
        $user = $this->buatUser();
        Sanctum::actingAs($user);

        $hugeQuery = str_repeat('x', LimitRequestSize::MAX_API_BYTES + 100);

        $this->getJson("/api/materi?search={$hugeQuery}")
             ->assertStatus(413);
    }
}