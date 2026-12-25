<?php

namespace Tests\Feature;

use App\Models\Anak;
use App\Models\Materi;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class DatabaseStandardTest extends TestCase
{
    use RefreshDatabase;

    private function buatAdmin(): User
    {
        return User::create([
            'nama_lengkap' => 'Admin DB Tester',
            'email'        => 'admin_' . uniqid() . '@example.com',
            'password'     => Hash::make('Password123!'),
            'role'         => 'admin',
        ]);
    }

    private function buatParent(): User
    {
        return User::create([
            'nama_lengkap' => 'Parent DB Tester',
            'email'        => 'parent_' . uniqid() . '@example.com',
            'password'     => Hash::make('Password123!'),
            'role'         => 'orang_tua',
        ]);
    }

    /**
     * 1. FUNGSI CRUD PENUH (CREATE, READ, UPDATE, DELETE)
     * Memastikan siklus penuh CRUD berjalan pada endpoint API
     */
    public function test_full_crud_operations_work_properly(): void
    {
        $parent = $this->buatParent();
        Sanctum::actingAs($parent);

        // CREATE
        $createRes = $this->postJson('/api/anak', [
            'nama'          => 'Alya Putri',
            'tanggal_lahir' => now()->subMonths(8)->toDateString(),
            'jenis_kelamin' => 'P',
            'catatan'       => 'Catatan awal',
        ]);
        $createRes->assertStatus(201);
        $idAnak = $createRes->json('id_anak');
        $this->assertDatabaseHas('anak', ['id_anak' => $idAnak, 'nama' => 'Alya Putri']);

        // READ
        $this->getJson("/api/anak/{$idAnak}")
             ->assertStatus(200)
             ->assertJsonPath('nama', 'Alya Putri');

        // UPDATE
        $this->putJson("/api/anak/{$idAnak}", [
            'nama'    => 'Alya Putri Wijaya',
            'catatan' => 'Catatan diperbarui',
        ])->assertStatus(200)
          ->assertJsonPath('nama', 'Alya Putri Wijaya');

        $this->assertDatabaseHas('anak', ['id_anak' => $idAnak, 'nama' => 'Alya Putri Wijaya']);

        // DELETE
        $this->deleteJson("/api/anak/{$idAnak}")->assertStatus(200);
        $this->assertDatabaseMissing('anak', ['id_anak' => $idAnak]);
    }

    /**
     * 2. SKEMA DATABASE & VALIDITAS RELASI FOREIGN KEY
     * Memastikan tabel utama tersedia dan foreign key menolak referensi ID yang tidak valid
     */
    public function test_database_schema_and_foreign_key_constraints_are_valid(): void
    {
        $requiredTables = [
            'users',
            'anak',
            'pertanyaan_assessment',
            'assessment_pola_asuh',
            'jawaban_assessment',
            'pertanyaan_screening',
            'screening_anak',
            'jawaban_screening',
            'materi',
            'quiz',
            'hasil_quiz',
            'parenting_mission',
            'progress_mission',
        ];

        foreach ($requiredTables as $table) {
            $this->assertTrue(Schema::hasTable($table), "Tabel '{$table}' harus tersedia di skema database.");
        }

        // Uji integritas referensial: insert anak dengan id_user yang tidak ada harus gagal
        $this->expectException(QueryException::class);
        Anak::create([
            'id_user'       => 999999,
            'nama'          => 'Orphan Record',
            'tanggal_lahir' => now()->subMonths(5)->toDateString(),
            'jenis_kelamin' => 'L',
        ]);
    }

    /**
     * 3. PAGINATION & PEMBATASAN RESULT SET
     * Memastikan endpoint daftar data mendukung pagination dan membatasi jumlah baris yang ditarik
     */
    public function test_large_dataset_endpoints_enforce_pagination_and_result_limit(): void
    {
        $admin = $this->buatAdmin();
        Sanctum::actingAs($admin);

        // Buat 25 user tambahan
        for ($i = 1; $i <= 25; $i++) {
            User::create([
                'nama_lengkap' => "User Bulk {$i}",
                'email'        => "bulk{$i}_" . uniqid() . '@example.com',
                'password'     => Hash::make('Password123!'),
                'role'         => 'orang_tua',
            ]);
        }

        // Uji pagination (?page=1&per_page=10)
        $pagedRes = $this->getJson('/api/admin/users?page=1&per_page=10');
        $pagedRes->assertStatus(200)
                 ->assertJsonPath('current_page', 1)
                 ->assertJsonPath('per_page', 10)
                 ->assertJsonCount(10, 'data');

        // Uji pembatasan per_page maksimal (misal diminta 500, sistem membatasi maksimal 50)
        $cappedRes = $this->getJson('/api/admin/users?page=1&per_page=500');
        $cappedRes->assertStatus(200)
                  ->assertJsonPath('per_page', 50);
    }

    /**
     * 4. EFISIENSI QUERY (NO SELECT * TANPA BATAS & BEBAS N+1 QUERY)
     * Memastikan pengambilan daftar materi tidak menarik kolom besar (isi_artikel) dan jumlah query konstan
     */
    public function test_queries_avoid_unbounded_select_star_and_n_plus_one(): void
    {
        $parent = $this->buatParent();
        Sanctum::actingAs($parent);

        for ($i = 1; $i <= 15; $i++) {
            Materi::create([
                'judul'           => "Materi Parenting {$i}",
                'kategori_target' => 'umum',
                'tipe_konten'     => 'artikel',
                'isi_artikel'     => str_repeat('Konten artikel panjang. ', 200),
                'ringkasan'       => "Ringkasan materi {$i}",
                'durasi_menit'    => 5,
            ]);
        }

        DB::flushQueryLog();
        DB::enableQueryLog();

        $res = $this->getJson('/api/materi?page=1&per_page=10');
        $queries = DB::getQueryLog();
        DB::disableQueryLog();

        $res->assertStatus(200)->assertJsonCount(10, 'data');

        // Pastikan kolom berat 'isi_artikel' tidak ikut ditarik pada endpoint list (bukan SELECT *)
        $firstItem = $res->json('data.0');
        $this->assertArrayNotHasKey('isi_artikel', $firstItem);

        // Pastikan jumlah query tetap efisien (<= 6 query meskipun ada 15+ data, tidak N+1)
        $this->assertLessThanOrEqual(6, count($queries));
    }
}