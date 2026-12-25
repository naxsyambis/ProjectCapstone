<?php

namespace Database\Seeders;

use App\Models\Anak;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // 1. Jalankan seluruh seeder konten utama aplikasi (jangan dihapus)
        $this->call([
            PertanyaanAssessmentSeeder::class,
            PertanyaanScreeningSeeder::class,
            MasterContentSeeder::class,
            AsqSeContentSeeder::class,
        ]);

        // 2. Tambahkan akun demo & dummy anak untuk kebutuhan testing/reviewer (SOP Poin 7)
        User::updateOrCreate(
            ['email' => 'admin@vidyaparent.test'],
            [
                'nama_lengkap'   => 'Admin VidyaParent',
                'nama_panggilan' => 'Admin',
                'password'       => Hash::make('Admin123!'),
                'role'           => 'admin',
            ]
        );

        $parent = User::updateOrCreate(
            ['email' => 'orangtua@vidyaparent.test'],
            [
                'nama_lengkap'   => 'Rina Kartika',
                'nama_panggilan' => 'Bunda Rina',
                'nomor_hp'       => '081234567890',
                'usia_orang_tua' => 29,
                'password'       => Hash::make('Parent123!'),
                'role'           => 'orang_tua',
            ]
        );

        Anak::updateOrCreate(
            ['id_user' => $parent->id_user, 'nama' => 'Arka Pratama'],
            [
                'tanggal_lahir' => now()->subMonths(10)->toDateString(),
                'jenis_kelamin' => 'L',
                'catatan'       => 'Dummy data anak usia bayi untuk demo screening BPSC.',
            ]
        );

        Anak::updateOrCreate(
            ['id_user' => $parent->id_user, 'nama' => 'Nadia Putri'],
            [
                'tanggal_lahir' => now()->subMonths(30)->toDateString(),
                'jenis_kelamin' => 'P',
                'catatan'       => 'Dummy data anak usia prasekolah untuk demo screening PPSC.',
            ]
        );
    }
}
