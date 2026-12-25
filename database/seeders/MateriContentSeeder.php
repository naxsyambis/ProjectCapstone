<?php

namespace Database\Seeders;

use App\Models\Materi;
use App\Models\Quiz;
use Illuminate\Database\Seeder;

class MateriContentSeeder extends Seeder
{
    /**
     * Seed 60 materi ParentPath (6 tema x 10 materi) lengkap dengan quiz (2 soal per materi).
     * Sumber: Bank_Materi_ParentPath_60_Materi (1).xlsx
     */
    public function run(): void
    {
        $daftarMateri = [
            // MAT001 (Penguatan Demokratis)
            [
                'judul'           => 'Menjaga Keseimbangan Hangat dan Tegas',
                'kategori_target' => 'penguatan_demokratis',
                'tipe_konten'     => 'artikel',
                'url_video'       => null,
                'url_pdf'         => 'https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf',
                'ringkasan'       => 'Memahami kombinasi kehangatan, responsivitas, dan batasan yang konsisten dalam pengasuhan.',
                'isi_artikel'     => 'TUJUAN MATERI
Memahami kombinasi kehangatan, responsivitas, dan batasan yang konsisten dalam pengasuhan.

MENGAPA HAL INI PENTING
Hubungan yang hangat dan aturan yang jelas saling melengkapi. Anak belajar bukan hanya dari nasihat, tetapi juga dari cara orang tua merespons, mendengarkan, memberi contoh, dan melibatkan anak dalam keputusan yang sesuai usianya.

LANGKAH PRAKTIS
Luangkan waktu singkat tanpa gawai untuk mengikuti minat anak. Dengarkan ceritanya, beri nama pada perasaan yang muncul, dan jelaskan aturan dengan kalimat sederhana. Berikan apresiasi yang spesifik ketika anak mencoba bekerja sama atau bertanggung jawab.

LATIHAN UNTUK ORANG TUA
Pilih satu kebiasaan yang ingin dipertahankan selama tujuh hari. Catat kapan orang tua berhasil bersikap hangat sekaligus tegas, dan situasi apa yang masih membutuhkan latihan.

REFLEKSI
Apa satu hal yang sudah berjalan baik? Apa satu respons kecil yang ingin diperbaiki pada kesempatan berikutnya? Ingat, sesuaikan strategi dengan usia dan kebutuhan perkembangan anak. Materi ini bersifat edukatif dan bukan pengganti konsultasi profesional bila keluarga menghadapi masalah perkembangan atau perilaku yang menetap.',
                'referensi'       => 'Sumber utama: UNICEF Parenting | Bahan bacaan pendukung PDF: https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf | Sumber: https://www.unicef.org/parenting/child-care/how-discipline-your-child-smart-and-healthy-way',
                'durasi_menit'    => 6,
                'quiz'            => [
                    'judul_quiz'        => 'Kuis: Menjaga Keseimbangan Hangat dan Tegas',
                    'deskripsi'         => 'Evaluasi pemahaman materi: Menjaga Keseimbangan Hangat dan Tegas.',
                    'batas_waktu_menit' => 10,
                    'min_skor_lulus'    => 70.00,
                    'pertanyaan'        => [
                        [
                            'teks_pertanyaan' => 'Apa prinsip utama dalam menerapkan topik "Menjaga Keseimbangan Hangat dan Tegas" pada pola asuh demokratis?',
                            'pilihan_a'       => 'Menyeimbangkan kehangatan emosional dengan batasan yang tegas dan konsisten',
                            'pilihan_b'       => 'Mengutamakan kepatuhan mutlak tanpa memberi ruang diskusi pada anak',
                            'pilihan_c'       => 'Menghindari aturan sama sekali agar anak selalu merasa bebas',
                            'pilihan_d'       => 'Membiarkan anak mengambil semua keputusan keluarga sendiri',
                            'kunci_jawaban'   => 'a',
                            'urutan'          => 1,
                        ],
                        [
                            'teks_pertanyaan' => 'Mengapa konsistensi dalam "Menjaga Keseimbangan Hangat dan Tegas" penting bagi perkembangan jangka panjang anak?',
                            'pilihan_a'       => 'Agar anak takut kepada orang tua dan langsung diam',
                            'pilihan_b'       => 'Membantu anak merasa aman, mandiri, dan mampu meregulasi diri dengan baik',
                            'pilihan_c'       => 'Membuat orang tua tidak perlu lagi mengawasi kegiatan anak',
                            'pilihan_d'       => 'Agar anak hanya patuh ketika diawasi di depan umum',
                            'kunci_jawaban'   => 'b',
                            'urutan'          => 2,
                        ],
                    ],
                ],
            ],
            // MAT002 (Penguatan Demokratis)
            [
                'judul'           => 'Lima Kriteria Disiplin Positif',
                'kategori_target' => 'penguatan_demokratis',
                'tipe_konten'     => 'video',
                'url_video'       => 'https://www.youtube.com/watch?v=f-e4H2rsEww',
                'url_pdf'         => 'https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf',
                'ringkasan'       => 'Mengenal disiplin yang saling menghormati, efektif jangka panjang, dan mengajarkan keterampilan hidup.',
                'isi_artikel'     => 'TUJUAN MATERI
Mengenal disiplin yang saling menghormati, efektif jangka panjang, dan mengajarkan keterampilan hidup.

MENGAPA HAL INI PENTING
Hubungan yang hangat dan aturan yang jelas saling melengkapi. Anak belajar bukan hanya dari nasihat, tetapi juga dari cara orang tua merespons, mendengarkan, memberi contoh, dan melibatkan anak dalam keputusan yang sesuai usianya.

LANGKAH PRAKTIS
Luangkan waktu singkat tanpa gawai untuk mengikuti minat anak. Dengarkan ceritanya, beri nama pada perasaan yang muncul, dan jelaskan aturan dengan kalimat sederhana. Berikan apresiasi yang spesifik ketika anak mencoba bekerja sama atau bertanggung jawab.

LATIHAN UNTUK ORANG TUA
Pilih satu kebiasaan yang ingin dipertahankan selama tujuh hari. Catat kapan orang tua berhasil bersikap hangat sekaligus tegas, dan situasi apa yang masih membutuhkan latihan.

REFLEKSI
Apa satu hal yang sudah berjalan baik? Apa satu respons kecil yang ingin diperbaiki pada kesempatan berikutnya? Ingat, sesuaikan strategi dengan usia dan kebutuhan perkembangan anak. Materi ini bersifat edukatif dan bukan pengganti konsultasi profesional bila keluarga menghadapi masalah perkembangan atau perilaku yang menetap.',
                'referensi'       => 'Sumber utama: Positive Discipline | Bahan bacaan pendukung PDF: https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf | Sumber: https://positivediscipline.org/Positive-Discipline-Videos',
                'durasi_menit'    => 5,
                'quiz'            => [
                    'judul_quiz'        => 'Kuis: Lima Kriteria Disiplin Positif',
                    'deskripsi'         => 'Evaluasi pemahaman materi: Lima Kriteria Disiplin Positif.',
                    'batas_waktu_menit' => 10,
                    'min_skor_lulus'    => 70.00,
                    'pertanyaan'        => [
                        [
                            'teks_pertanyaan' => 'Apa prinsip utama dalam menerapkan topik "Lima Kriteria Disiplin Positif" pada pola asuh demokratis?',
                            'pilihan_a'       => 'Menyeimbangkan kehangatan emosional dengan batasan yang tegas dan konsisten',
                            'pilihan_b'       => 'Mengutamakan kepatuhan mutlak tanpa memberi ruang diskusi pada anak',
                            'pilihan_c'       => 'Menghindari aturan sama sekali agar anak selalu merasa bebas',
                            'pilihan_d'       => 'Membiarkan anak mengambil semua keputusan keluarga sendiri',
                            'kunci_jawaban'   => 'a',
                            'urutan'          => 1,
                        ],
                        [
                            'teks_pertanyaan' => 'Mengapa konsistensi dalam "Lima Kriteria Disiplin Positif" penting bagi perkembangan jangka panjang anak?',
                            'pilihan_a'       => 'Agar anak takut kepada orang tua dan langsung diam',
                            'pilihan_b'       => 'Membantu anak merasa aman, mandiri, dan mampu meregulasi diri dengan baik',
                            'pilihan_c'       => 'Membuat orang tua tidak perlu lagi mengawasi kegiatan anak',
                            'pilihan_d'       => 'Agar anak hanya patuh ketika diawasi di depan umum',
                            'kunci_jawaban'   => 'b',
                            'urutan'          => 2,
                        ],
                    ],
                ],
            ],
            // MAT003 (Penguatan Demokratis)
            [
                'judul'           => 'Melibatkan Anak Membuat Aturan Keluarga',
                'kategori_target' => 'penguatan_demokratis',
                'tipe_konten'     => 'artikel',
                'url_video'       => null,
                'url_pdf'         => 'https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf',
                'ringkasan'       => 'Mengajak anak berdiskusi, menyampaikan pendapat, dan menyepakati aturan sederhana sesuai usia.',
                'isi_artikel'     => 'TUJUAN MATERI
Mengajak anak berdiskusi, menyampaikan pendapat, dan menyepakati aturan sederhana sesuai usia.

MENGAPA HAL INI PENTING
Hubungan yang hangat dan aturan yang jelas saling melengkapi. Anak belajar bukan hanya dari nasihat, tetapi juga dari cara orang tua merespons, mendengarkan, memberi contoh, dan melibatkan anak dalam keputusan yang sesuai usianya.

LANGKAH PRAKTIS
Luangkan waktu singkat tanpa gawai untuk mengikuti minat anak. Dengarkan ceritanya, beri nama pada perasaan yang muncul, dan jelaskan aturan dengan kalimat sederhana. Berikan apresiasi yang spesifik ketika anak mencoba bekerja sama atau bertanggung jawab.

LATIHAN UNTUK ORANG TUA
Pilih satu kebiasaan yang ingin dipertahankan selama tujuh hari. Catat kapan orang tua berhasil bersikap hangat sekaligus tegas, dan situasi apa yang masih membutuhkan latihan.

REFLEKSI
Apa satu hal yang sudah berjalan baik? Apa satu respons kecil yang ingin diperbaiki pada kesempatan berikutnya? Ingat, sesuaikan strategi dengan usia dan kebutuhan perkembangan anak. Materi ini bersifat edukatif dan bukan pengganti konsultasi profesional bila keluarga menghadapi masalah perkembangan atau perilaku yang menetap.',
                'referensi'       => 'Sumber utama: Positive Discipline | Bahan bacaan pendukung PDF: https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf | Sumber: https://www.positivediscipline.com/free-downloads/',
                'durasi_menit'    => 7,
                'quiz'            => [
                    'judul_quiz'        => 'Kuis: Melibatkan Anak Membuat Aturan Keluarga',
                    'deskripsi'         => 'Evaluasi pemahaman materi: Melibatkan Anak Membuat Aturan Keluarga.',
                    'batas_waktu_menit' => 10,
                    'min_skor_lulus'    => 70.00,
                    'pertanyaan'        => [
                        [
                            'teks_pertanyaan' => 'Apa prinsip utama dalam menerapkan topik "Melibatkan Anak Membuat Aturan Keluarga" pada pola asuh demokratis?',
                            'pilihan_a'       => 'Menyeimbangkan kehangatan emosional dengan batasan yang tegas dan konsisten',
                            'pilihan_b'       => 'Mengutamakan kepatuhan mutlak tanpa memberi ruang diskusi pada anak',
                            'pilihan_c'       => 'Menghindari aturan sama sekali agar anak selalu merasa bebas',
                            'pilihan_d'       => 'Membiarkan anak mengambil semua keputusan keluarga sendiri',
                            'kunci_jawaban'   => 'a',
                            'urutan'          => 1,
                        ],
                        [
                            'teks_pertanyaan' => 'Mengapa konsistensi dalam "Melibatkan Anak Membuat Aturan Keluarga" penting bagi perkembangan jangka panjang anak?',
                            'pilihan_a'       => 'Agar anak takut kepada orang tua dan langsung diam',
                            'pilihan_b'       => 'Membantu anak merasa aman, mandiri, dan mampu meregulasi diri dengan baik',
                            'pilihan_c'       => 'Membuat orang tua tidak perlu lagi mengawasi kegiatan anak',
                            'pilihan_d'       => 'Agar anak hanya patuh ketika diawasi di depan umum',
                            'kunci_jawaban'   => 'b',
                            'urutan'          => 2,
                        ],
                    ],
                ],
            ],
            // MAT004 (Penguatan Demokratis)
            [
                'judul'           => 'Menjadi Teladan Regulasi Emosi',
                'kategori_target' => 'penguatan_demokratis',
                'tipe_konten'     => 'artikel',
                'url_video'       => null,
                'url_pdf'         => 'https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf',
                'ringkasan'       => 'Mengajarkan pengelolaan emosi melalui contoh respons orang tua dalam situasi sehari-hari.',
                'isi_artikel'     => 'TUJUAN MATERI
Mengajarkan pengelolaan emosi melalui contoh respons orang tua dalam situasi sehari-hari.

MENGAPA HAL INI PENTING
Hubungan yang hangat dan aturan yang jelas saling melengkapi. Anak belajar bukan hanya dari nasihat, tetapi juga dari cara orang tua merespons, mendengarkan, memberi contoh, dan melibatkan anak dalam keputusan yang sesuai usianya.

LANGKAH PRAKTIS
Luangkan waktu singkat tanpa gawai untuk mengikuti minat anak. Dengarkan ceritanya, beri nama pada perasaan yang muncul, dan jelaskan aturan dengan kalimat sederhana. Berikan apresiasi yang spesifik ketika anak mencoba bekerja sama atau bertanggung jawab.

LATIHAN UNTUK ORANG TUA
Pilih satu kebiasaan yang ingin dipertahankan selama tujuh hari. Catat kapan orang tua berhasil bersikap hangat sekaligus tegas, dan situasi apa yang masih membutuhkan latihan.

REFLEKSI
Apa satu hal yang sudah berjalan baik? Apa satu respons kecil yang ingin diperbaiki pada kesempatan berikutnya? Ingat, sesuaikan strategi dengan usia dan kebutuhan perkembangan anak. Materi ini bersifat edukatif dan bukan pengganti konsultasi profesional bila keluarga menghadapi masalah perkembangan atau perilaku yang menetap.',
                'referensi'       => 'Sumber utama: UNICEF Parenting | Bahan bacaan pendukung PDF: https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf | Sumber: https://www.unicef.org/parenting-village',
                'durasi_menit'    => 6,
                'quiz'            => [
                    'judul_quiz'        => 'Kuis: Menjadi Teladan Regulasi Emosi',
                    'deskripsi'         => 'Evaluasi pemahaman materi: Menjadi Teladan Regulasi Emosi.',
                    'batas_waktu_menit' => 10,
                    'min_skor_lulus'    => 70.00,
                    'pertanyaan'        => [
                        [
                            'teks_pertanyaan' => 'Apa prinsip utama dalam menerapkan topik "Menjadi Teladan Regulasi Emosi" pada pola asuh demokratis?',
                            'pilihan_a'       => 'Menyeimbangkan kehangatan emosional dengan batasan yang tegas dan konsisten',
                            'pilihan_b'       => 'Mengutamakan kepatuhan mutlak tanpa memberi ruang diskusi pada anak',
                            'pilihan_c'       => 'Menghindari aturan sama sekali agar anak selalu merasa bebas',
                            'pilihan_d'       => 'Membiarkan anak mengambil semua keputusan keluarga sendiri',
                            'kunci_jawaban'   => 'a',
                            'urutan'          => 1,
                        ],
                        [
                            'teks_pertanyaan' => 'Mengapa konsistensi dalam "Menjadi Teladan Regulasi Emosi" penting bagi perkembangan jangka panjang anak?',
                            'pilihan_a'       => 'Agar anak takut kepada orang tua dan langsung diam',
                            'pilihan_b'       => 'Membantu anak merasa aman, mandiri, dan mampu meregulasi diri dengan baik',
                            'pilihan_c'       => 'Membuat orang tua tidak perlu lagi mengawasi kegiatan anak',
                            'pilihan_d'       => 'Agar anak hanya patuh ketika diawasi di depan umum',
                            'kunci_jawaban'   => 'b',
                            'urutan'          => 2,
                        ],
                    ],
                ],
            ],
            // MAT005 (Penguatan Demokratis)
            [
                'judul'           => 'Membangun Komunikasi Terbuka dengan Anak',
                'kategori_target' => 'penguatan_demokratis',
                'tipe_konten'     => 'artikel',
                'url_video'       => null,
                'url_pdf'         => 'https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf',
                'ringkasan'       => 'Melatih komunikasi dua arah, mendengarkan aktif, dan menghargai pendapat anak.',
                'isi_artikel'     => 'TUJUAN MATERI
Melatih komunikasi dua arah, mendengarkan aktif, dan menghargai pendapat anak.

MENGAPA HAL INI PENTING
Hubungan yang hangat dan aturan yang jelas saling melengkapi. Anak belajar bukan hanya dari nasihat, tetapi juga dari cara orang tua merespons, mendengarkan, memberi contoh, dan melibatkan anak dalam keputusan yang sesuai usianya.

LANGKAH PRAKTIS
Luangkan waktu singkat tanpa gawai untuk mengikuti minat anak. Dengarkan ceritanya, beri nama pada perasaan yang muncul, dan jelaskan aturan dengan kalimat sederhana. Berikan apresiasi yang spesifik ketika anak mencoba bekerja sama atau bertanggung jawab.

LATIHAN UNTUK ORANG TUA
Pilih satu kebiasaan yang ingin dipertahankan selama tujuh hari. Catat kapan orang tua berhasil bersikap hangat sekaligus tegas, dan situasi apa yang masih membutuhkan latihan.

REFLEKSI
Apa satu hal yang sudah berjalan baik? Apa satu respons kecil yang ingin diperbaiki pada kesempatan berikutnya? Ingat, sesuaikan strategi dengan usia dan kebutuhan perkembangan anak. Materi ini bersifat edukatif dan bukan pengganti konsultasi profesional bila keluarga menghadapi masalah perkembangan atau perilaku yang menetap.',
                'referensi'       => 'Sumber utama: American Academy of Pediatrics – HealthyChildren | Bahan bacaan pendukung PDF: https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf | Sumber: https://www.healthychildren.org/English/family-life/family-dynamics/communication-discipline/Pages/Communication-Dos-and-Donts.aspx',
                'durasi_menit'    => 7,
                'quiz'            => [
                    'judul_quiz'        => 'Kuis: Membangun Komunikasi Terbuka dengan Anak',
                    'deskripsi'         => 'Evaluasi pemahaman materi: Membangun Komunikasi Terbuka dengan Anak.',
                    'batas_waktu_menit' => 10,
                    'min_skor_lulus'    => 70.00,
                    'pertanyaan'        => [
                        [
                            'teks_pertanyaan' => 'Apa prinsip utama dalam menerapkan topik "Membangun Komunikasi Terbuka dengan Anak" pada pola asuh demokratis?',
                            'pilihan_a'       => 'Menyeimbangkan kehangatan emosional dengan batasan yang tegas dan konsisten',
                            'pilihan_b'       => 'Mengutamakan kepatuhan mutlak tanpa memberi ruang diskusi pada anak',
                            'pilihan_c'       => 'Menghindari aturan sama sekali agar anak selalu merasa bebas',
                            'pilihan_d'       => 'Membiarkan anak mengambil semua keputusan keluarga sendiri',
                            'kunci_jawaban'   => 'a',
                            'urutan'          => 1,
                        ],
                        [
                            'teks_pertanyaan' => 'Mengapa konsistensi dalam "Membangun Komunikasi Terbuka dengan Anak" penting bagi perkembangan jangka panjang anak?',
                            'pilihan_a'       => 'Agar anak takut kepada orang tua dan langsung diam',
                            'pilihan_b'       => 'Membantu anak merasa aman, mandiri, dan mampu meregulasi diri dengan baik',
                            'pilihan_c'       => 'Membuat orang tua tidak perlu lagi mengawasi kegiatan anak',
                            'pilihan_d'       => 'Agar anak hanya patuh ketika diawasi di depan umum',
                            'kunci_jawaban'   => 'b',
                            'urutan'          => 2,
                        ],
                    ],
                ],
            ],
            // MAT006 (Penguatan Demokratis)
            [
                'judul'           => 'Membangun Hubungan Positif dengan Anak',
                'kategori_target' => 'penguatan_demokratis',
                'tipe_konten'     => 'video',
                'url_video'       => 'https://www.youtube.com/watch?v=KNrnZag17Ek',
                'url_pdf'         => 'https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf',
                'ringkasan'       => 'Menguatkan hubungan orang tua-anak melalui interaksi positif dan waktu berkualitas.',
                'isi_artikel'     => 'TUJUAN MATERI
Menguatkan hubungan orang tua-anak melalui interaksi positif dan waktu berkualitas.

MENGAPA HAL INI PENTING
Hubungan yang hangat dan aturan yang jelas saling melengkapi. Anak belajar bukan hanya dari nasihat, tetapi juga dari cara orang tua merespons, mendengarkan, memberi contoh, dan melibatkan anak dalam keputusan yang sesuai usianya.

LANGKAH PRAKTIS
Luangkan waktu singkat tanpa gawai untuk mengikuti minat anak. Dengarkan ceritanya, beri nama pada perasaan yang muncul, dan jelaskan aturan dengan kalimat sederhana. Berikan apresiasi yang spesifik ketika anak mencoba bekerja sama atau bertanggung jawab.

LATIHAN UNTUK ORANG TUA
Pilih satu kebiasaan yang ingin dipertahankan selama tujuh hari. Catat kapan orang tua berhasil bersikap hangat sekaligus tegas, dan situasi apa yang masih membutuhkan latihan.

REFLEKSI
Apa satu hal yang sudah berjalan baik? Apa satu respons kecil yang ingin diperbaiki pada kesempatan berikutnya? Ingat, sesuaikan strategi dengan usia dan kebutuhan perkembangan anak. Materi ini bersifat edukatif dan bukan pengganti konsultasi profesional bila keluarga menghadapi masalah perkembangan atau perilaku yang menetap.',
                'referensi'       => 'Sumber utama: Child Mind Institute | Bahan bacaan pendukung PDF: https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf | Sumber: https://childmind.org/positiveparenting/',
                'durasi_menit'    => 5,
                'quiz'            => [
                    'judul_quiz'        => 'Kuis: Membangun Hubungan Positif dengan Anak',
                    'deskripsi'         => 'Evaluasi pemahaman materi: Membangun Hubungan Positif dengan Anak.',
                    'batas_waktu_menit' => 10,
                    'min_skor_lulus'    => 70.00,
                    'pertanyaan'        => [
                        [
                            'teks_pertanyaan' => 'Apa prinsip utama dalam menerapkan topik "Membangun Hubungan Positif dengan Anak" pada pola asuh demokratis?',
                            'pilihan_a'       => 'Menyeimbangkan kehangatan emosional dengan batasan yang tegas dan konsisten',
                            'pilihan_b'       => 'Mengutamakan kepatuhan mutlak tanpa memberi ruang diskusi pada anak',
                            'pilihan_c'       => 'Menghindari aturan sama sekali agar anak selalu merasa bebas',
                            'pilihan_d'       => 'Membiarkan anak mengambil semua keputusan keluarga sendiri',
                            'kunci_jawaban'   => 'a',
                            'urutan'          => 1,
                        ],
                        [
                            'teks_pertanyaan' => 'Mengapa konsistensi dalam "Membangun Hubungan Positif dengan Anak" penting bagi perkembangan jangka panjang anak?',
                            'pilihan_a'       => 'Agar anak takut kepada orang tua dan langsung diam',
                            'pilihan_b'       => 'Membantu anak merasa aman, mandiri, dan mampu meregulasi diri dengan baik',
                            'pilihan_c'       => 'Membuat orang tua tidak perlu lagi mengawasi kegiatan anak',
                            'pilihan_d'       => 'Agar anak hanya patuh ketika diawasi di depan umum',
                            'kunci_jawaban'   => 'b',
                            'urutan'          => 2,
                        ],
                    ],
                ],
            ],
            // MAT007 (Penguatan Demokratis)
            [
                'judul'           => 'Mengembangkan Kemandirian Anak',
                'kategori_target' => 'penguatan_demokratis',
                'tipe_konten'     => 'artikel',
                'url_video'       => null,
                'url_pdf'         => 'https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf',
                'ringkasan'       => 'Memberikan kesempatan kepada anak untuk mencoba, memilih, dan menyelesaikan tugas sesuai tahap perkembangannya.',
                'isi_artikel'     => 'TUJUAN MATERI
Memberikan kesempatan kepada anak untuk mencoba, memilih, dan menyelesaikan tugas sesuai tahap perkembangannya.

MENGAPA HAL INI PENTING
Hubungan yang hangat dan aturan yang jelas saling melengkapi. Anak belajar bukan hanya dari nasihat, tetapi juga dari cara orang tua merespons, mendengarkan, memberi contoh, dan melibatkan anak dalam keputusan yang sesuai usianya.

LANGKAH PRAKTIS
Luangkan waktu singkat tanpa gawai untuk mengikuti minat anak. Dengarkan ceritanya, beri nama pada perasaan yang muncul, dan jelaskan aturan dengan kalimat sederhana. Berikan apresiasi yang spesifik ketika anak mencoba bekerja sama atau bertanggung jawab.

LATIHAN UNTUK ORANG TUA
Pilih satu kebiasaan yang ingin dipertahankan selama tujuh hari. Catat kapan orang tua berhasil bersikap hangat sekaligus tegas, dan situasi apa yang masih membutuhkan latihan.

REFLEKSI
Apa satu hal yang sudah berjalan baik? Apa satu respons kecil yang ingin diperbaiki pada kesempatan berikutnya? Ingat, sesuaikan strategi dengan usia dan kebutuhan perkembangan anak. Materi ini bersifat edukatif dan bukan pengganti konsultasi profesional bila keluarga menghadapi masalah perkembangan atau perilaku yang menetap.',
                'referensi'       => 'Sumber utama: CDC | Bahan bacaan pendukung PDF: https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf | Sumber: https://www.cdc.gov/child-development/positive-parenting-tips/index.html',
                'durasi_menit'    => 6,
                'quiz'            => [
                    'judul_quiz'        => 'Kuis: Mengembangkan Kemandirian Anak',
                    'deskripsi'         => 'Evaluasi pemahaman materi: Mengembangkan Kemandirian Anak.',
                    'batas_waktu_menit' => 10,
                    'min_skor_lulus'    => 70.00,
                    'pertanyaan'        => [
                        [
                            'teks_pertanyaan' => 'Apa prinsip utama dalam menerapkan topik "Mengembangkan Kemandirian Anak" pada pola asuh demokratis?',
                            'pilihan_a'       => 'Menyeimbangkan kehangatan emosional dengan batasan yang tegas dan konsisten',
                            'pilihan_b'       => 'Mengutamakan kepatuhan mutlak tanpa memberi ruang diskusi pada anak',
                            'pilihan_c'       => 'Menghindari aturan sama sekali agar anak selalu merasa bebas',
                            'pilihan_d'       => 'Membiarkan anak mengambil semua keputusan keluarga sendiri',
                            'kunci_jawaban'   => 'a',
                            'urutan'          => 1,
                        ],
                        [
                            'teks_pertanyaan' => 'Mengapa konsistensi dalam "Mengembangkan Kemandirian Anak" penting bagi perkembangan jangka panjang anak?',
                            'pilihan_a'       => 'Agar anak takut kepada orang tua dan langsung diam',
                            'pilihan_b'       => 'Membantu anak merasa aman, mandiri, dan mampu meregulasi diri dengan baik',
                            'pilihan_c'       => 'Membuat orang tua tidak perlu lagi mengawasi kegiatan anak',
                            'pilihan_d'       => 'Agar anak hanya patuh ketika diawasi di depan umum',
                            'kunci_jawaban'   => 'b',
                            'urutan'          => 2,
                        ],
                    ],
                ],
            ],
            // MAT008 (Penguatan Demokratis)
            [
                'judul'           => 'Memberikan Pujian yang Membangun',
                'kategori_target' => 'penguatan_demokratis',
                'tipe_konten'     => 'artikel',
                'url_video'       => null,
                'url_pdf'         => 'https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf',
                'ringkasan'       => 'Menggunakan pujian yang spesifik untuk memperkuat perilaku positif dan usaha anak.',
                'isi_artikel'     => 'TUJUAN MATERI
Menggunakan pujian yang spesifik untuk memperkuat perilaku positif dan usaha anak.

MENGAPA HAL INI PENTING
Hubungan yang hangat dan aturan yang jelas saling melengkapi. Anak belajar bukan hanya dari nasihat, tetapi juga dari cara orang tua merespons, mendengarkan, memberi contoh, dan melibatkan anak dalam keputusan yang sesuai usianya.

LANGKAH PRAKTIS
Luangkan waktu singkat tanpa gawai untuk mengikuti minat anak. Dengarkan ceritanya, beri nama pada perasaan yang muncul, dan jelaskan aturan dengan kalimat sederhana. Berikan apresiasi yang spesifik ketika anak mencoba bekerja sama atau bertanggung jawab.

LATIHAN UNTUK ORANG TUA
Pilih satu kebiasaan yang ingin dipertahankan selama tujuh hari. Catat kapan orang tua berhasil bersikap hangat sekaligus tegas, dan situasi apa yang masih membutuhkan latihan.

REFLEKSI
Apa satu hal yang sudah berjalan baik? Apa satu respons kecil yang ingin diperbaiki pada kesempatan berikutnya? Ingat, sesuaikan strategi dengan usia dan kebutuhan perkembangan anak. Materi ini bersifat edukatif dan bukan pengganti konsultasi profesional bila keluarga menghadapi masalah perkembangan atau perilaku yang menetap.',
                'referensi'       => 'Sumber utama: UNICEF Parenting | Bahan bacaan pendukung PDF: https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf | Sumber: https://www.unicef.org/parenting/child-care/how-discipline-your-child-smart-and-healthy-way',
                'durasi_menit'    => 5,
                'quiz'            => [
                    'judul_quiz'        => 'Kuis: Memberikan Pujian yang Membangun',
                    'deskripsi'         => 'Evaluasi pemahaman materi: Memberikan Pujian yang Membangun.',
                    'batas_waktu_menit' => 10,
                    'min_skor_lulus'    => 70.00,
                    'pertanyaan'        => [
                        [
                            'teks_pertanyaan' => 'Apa prinsip utama dalam menerapkan topik "Memberikan Pujian yang Membangun" pada pola asuh demokratis?',
                            'pilihan_a'       => 'Menyeimbangkan kehangatan emosional dengan batasan yang tegas dan konsisten',
                            'pilihan_b'       => 'Mengutamakan kepatuhan mutlak tanpa memberi ruang diskusi pada anak',
                            'pilihan_c'       => 'Menghindari aturan sama sekali agar anak selalu merasa bebas',
                            'pilihan_d'       => 'Membiarkan anak mengambil semua keputusan keluarga sendiri',
                            'kunci_jawaban'   => 'a',
                            'urutan'          => 1,
                        ],
                        [
                            'teks_pertanyaan' => 'Mengapa konsistensi dalam "Memberikan Pujian yang Membangun" penting bagi perkembangan jangka panjang anak?',
                            'pilihan_a'       => 'Agar anak takut kepada orang tua dan langsung diam',
                            'pilihan_b'       => 'Membantu anak merasa aman, mandiri, dan mampu meregulasi diri dengan baik',
                            'pilihan_c'       => 'Membuat orang tua tidak perlu lagi mengawasi kegiatan anak',
                            'pilihan_d'       => 'Agar anak hanya patuh ketika diawasi di depan umum',
                            'kunci_jawaban'   => 'b',
                            'urutan'          => 2,
                        ],
                    ],
                ],
            ],
            // MAT009 (Penguatan Demokratis)
            [
                'judul'           => 'Memahami Interaksi Serve and Return',
                'kategori_target' => 'penguatan_demokratis',
                'tipe_konten'     => 'video',
                'url_video'       => 'https://www.youtube.com/watch?v=m_5u8-QSh6A',
                'url_pdf'         => 'https://developingchild.harvard.edu/wp-content/uploads/2026/11/Serve-Return-At-A-Glance-print.pdf',
                'ringkasan'       => 'Memahami interaksi timbal balik orang dewasa dan anak yang mendukung perkembangan otak.',
                'isi_artikel'     => 'TUJUAN MATERI
Memahami interaksi timbal balik orang dewasa dan anak yang mendukung perkembangan otak.

MENGAPA HAL INI PENTING
Hubungan yang hangat dan aturan yang jelas saling melengkapi. Anak belajar bukan hanya dari nasihat, tetapi juga dari cara orang tua merespons, mendengarkan, memberi contoh, dan melibatkan anak dalam keputusan yang sesuai usianya.

LANGKAH PRAKTIS
Luangkan waktu singkat tanpa gawai untuk mengikuti minat anak. Dengarkan ceritanya, beri nama pada perasaan yang muncul, dan jelaskan aturan dengan kalimat sederhana. Berikan apresiasi yang spesifik ketika anak mencoba bekerja sama atau bertanggung jawab.

LATIHAN UNTUK ORANG TUA
Pilih satu kebiasaan yang ingin dipertahankan selama tujuh hari. Catat kapan orang tua berhasil bersikap hangat sekaligus tegas, dan situasi apa yang masih membutuhkan latihan.

REFLEKSI
Apa satu hal yang sudah berjalan baik? Apa satu respons kecil yang ingin diperbaiki pada kesempatan berikutnya? Ingat, sesuaikan strategi dengan usia dan kebutuhan perkembangan anak. Materi ini bersifat edukatif dan bukan pengganti konsultasi profesional bila keluarga menghadapi masalah perkembangan atau perilaku yang menetap.',
                'referensi'       => 'Sumber utama: Harvard Center on the Developing Child | Bahan bacaan pendukung PDF: https://developingchild.harvard.edu/wp-content/uploads/2026/11/Serve-Return-At-A-Glance-print.pdf | Sumber: https://developingchild.harvard.edu/resources/videos/serve-return-interaction-shapes-brain-circuitry/',
                'durasi_menit'    => 4,
                'quiz'            => [
                    'judul_quiz'        => 'Kuis: Memahami Interaksi Serve and Return',
                    'deskripsi'         => 'Evaluasi pemahaman materi: Memahami Interaksi Serve and Return.',
                    'batas_waktu_menit' => 10,
                    'min_skor_lulus'    => 70.00,
                    'pertanyaan'        => [
                        [
                            'teks_pertanyaan' => 'Apa prinsip utama dalam menerapkan topik "Memahami Interaksi Serve and Return" pada pola asuh demokratis?',
                            'pilihan_a'       => 'Menyeimbangkan kehangatan emosional dengan batasan yang tegas dan konsisten',
                            'pilihan_b'       => 'Mengutamakan kepatuhan mutlak tanpa memberi ruang diskusi pada anak',
                            'pilihan_c'       => 'Menghindari aturan sama sekali agar anak selalu merasa bebas',
                            'pilihan_d'       => 'Membiarkan anak mengambil semua keputusan keluarga sendiri',
                            'kunci_jawaban'   => 'a',
                            'urutan'          => 1,
                        ],
                        [
                            'teks_pertanyaan' => 'Mengapa konsistensi dalam "Memahami Interaksi Serve and Return" penting bagi perkembangan jangka panjang anak?',
                            'pilihan_a'       => 'Agar anak takut kepada orang tua dan langsung diam',
                            'pilihan_b'       => 'Membantu anak merasa aman, mandiri, dan mampu meregulasi diri dengan baik',
                            'pilihan_c'       => 'Membuat orang tua tidak perlu lagi mengawasi kegiatan anak',
                            'pilihan_d'       => 'Agar anak hanya patuh ketika diawasi di depan umum',
                            'kunci_jawaban'   => 'b',
                            'urutan'          => 2,
                        ],
                    ],
                ],
            ],
            // MAT010 (Penguatan Demokratis)
            [
                'judul'           => 'Menerapkan Disiplin Positif dalam Keluarga',
                'kategori_target' => 'penguatan_demokratis',
                'tipe_konten'     => 'artikel',
                'url_video'       => null,
                'url_pdf'         => 'https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf',
                'ringkasan'       => 'Menerapkan disiplin yang mengajarkan perilaku dan keterampilan tanpa kekerasan.',
                'isi_artikel'     => 'TUJUAN MATERI
Menerapkan disiplin yang mengajarkan perilaku dan keterampilan tanpa kekerasan.

MENGAPA HAL INI PENTING
Hubungan yang hangat dan aturan yang jelas saling melengkapi. Anak belajar bukan hanya dari nasihat, tetapi juga dari cara orang tua merespons, mendengarkan, memberi contoh, dan melibatkan anak dalam keputusan yang sesuai usianya.

LANGKAH PRAKTIS
Luangkan waktu singkat tanpa gawai untuk mengikuti minat anak. Dengarkan ceritanya, beri nama pada perasaan yang muncul, dan jelaskan aturan dengan kalimat sederhana. Berikan apresiasi yang spesifik ketika anak mencoba bekerja sama atau bertanggung jawab.

LATIHAN UNTUK ORANG TUA
Pilih satu kebiasaan yang ingin dipertahankan selama tujuh hari. Catat kapan orang tua berhasil bersikap hangat sekaligus tegas, dan situasi apa yang masih membutuhkan latihan.

REFLEKSI
Apa satu hal yang sudah berjalan baik? Apa satu respons kecil yang ingin diperbaiki pada kesempatan berikutnya? Ingat, sesuaikan strategi dengan usia dan kebutuhan perkembangan anak. Materi ini bersifat edukatif dan bukan pengganti konsultasi profesional bila keluarga menghadapi masalah perkembangan atau perilaku yang menetap.',
                'referensi'       => 'Sumber utama: World Health Organization | Bahan bacaan pendukung PDF: https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf | Sumber: https://www.who.int/publications/b/58002',
                'durasi_menit'    => 8,
                'quiz'            => [
                    'judul_quiz'        => 'Kuis: Menerapkan Disiplin Positif dalam Keluarga',
                    'deskripsi'         => 'Evaluasi pemahaman materi: Menerapkan Disiplin Positif dalam Keluarga.',
                    'batas_waktu_menit' => 10,
                    'min_skor_lulus'    => 70.00,
                    'pertanyaan'        => [
                        [
                            'teks_pertanyaan' => 'Apa prinsip utama dalam menerapkan topik "Menerapkan Disiplin Positif dalam Keluarga" pada pola asuh demokratis?',
                            'pilihan_a'       => 'Menyeimbangkan kehangatan emosional dengan batasan yang tegas dan konsisten',
                            'pilihan_b'       => 'Mengutamakan kepatuhan mutlak tanpa memberi ruang diskusi pada anak',
                            'pilihan_c'       => 'Menghindari aturan sama sekali agar anak selalu merasa bebas',
                            'pilihan_d'       => 'Membiarkan anak mengambil semua keputusan keluarga sendiri',
                            'kunci_jawaban'   => 'a',
                            'urutan'          => 1,
                        ],
                        [
                            'teks_pertanyaan' => 'Mengapa konsistensi dalam "Menerapkan Disiplin Positif dalam Keluarga" penting bagi perkembangan jangka panjang anak?',
                            'pilihan_a'       => 'Agar anak takut kepada orang tua dan langsung diam',
                            'pilihan_b'       => 'Membantu anak merasa aman, mandiri, dan mampu meregulasi diri dengan baik',
                            'pilihan_c'       => 'Membuat orang tua tidak perlu lagi mengawasi kegiatan anak',
                            'pilihan_d'       => 'Agar anak hanya patuh ketika diawasi di depan umum',
                            'kunci_jawaban'   => 'b',
                            'urutan'          => 2,
                        ],
                    ],
                ],
            ],
            // MAT011 (Demokratis dengan Tendensi Kontrol)
            [
                'judul'           => 'Mengenali Pemicu Refleks Kontrol Saat Tertekan',
                'kategori_target' => 'demokratis_tendensi_kontrol',
                'tipe_konten'     => 'artikel',
                'url_video'       => null,
                'url_pdf'         => 'https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf',
                'ringkasan'       => 'Mengenali situasi seperti kelelahan, terburu-buru, dan penolakan anak yang dapat memicu reaksi keras.',
                'isi_artikel'     => 'TUJUAN MATERI
Mengenali situasi seperti kelelahan, terburu-buru, dan penolakan anak yang dapat memicu reaksi keras.

MENGAPA HAL INI PENTING
Ketika orang tua lelah, terburu-buru, atau menghadapi penolakan berulang, respons yang biasanya hangat dapat berubah menjadi perintah keras. Perubahan ini dapat dilatih. Tujuannya bukan meniadakan emosi, melainkan mengenali tanda awal dan memilih respons yang tetap tegas serta menghormati anak.

LANGKAH PRAKTIS
Saat mulai terpancing, berhenti sejenak dan tarik napas perlahan. Sebutkan apa yang terlihat tanpa memberi label pada anak, misalnya, “Mainnya belum selesai dan kamu kecewa.” Setelah anak lebih tenang, sampaikan satu arahan singkat dan jelas.

LATIHAN UNTUK ORANG TUA
Selama tujuh hari, catat satu situasi pemicu, tanda tubuh yang muncul, respons yang diberikan, dan hal yang ingin dicoba berbeda. Pilih satu kalimat jeda seperti, “Ibu perlu menenangkan diri sebentar, setelah itu kita bicara.”

REFLEKSI
Apa satu hal yang sudah berjalan baik? Apa satu respons kecil yang ingin diperbaiki pada kesempatan berikutnya? Ingat, sesuaikan strategi dengan usia dan kebutuhan perkembangan anak. Materi ini bersifat edukatif dan bukan pengganti konsultasi profesional bila keluarga menghadapi masalah perkembangan atau perilaku yang menetap.',
                'referensi'       => 'Sumber utama: UNICEF Parenting | Bahan bacaan pendukung PDF: https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf | Sumber: https://www.unicef.org/parenting-village',
                'durasi_menit'    => 6,
                'quiz'            => [
                    'judul_quiz'        => 'Kuis: Mengenali Pemicu Refleks Kontrol Saat Tertekan',
                    'deskripsi'         => 'Evaluasi pemahaman materi: Mengenali Pemicu Refleks Kontrol Saat Tertekan.',
                    'batas_waktu_menit' => 10,
                    'min_skor_lulus'    => 70.00,
                    'pertanyaan'        => [
                        [
                            'teks_pertanyaan' => 'Saat berada di bawah tekanan terkait "Mengenali Pemicu Refleks Kontrol Saat Tertekan", langkah terbaik orang tua adalah...',
                            'pilihan_a'       => 'Langsung meninggikan suara agar situasi cepat terkendali',
                            'pilihan_b'       => 'Mengambil jeda sejenak untuk menenangkan emosi sebelum merespons anak',
                            'pilihan_c'       => 'Memberi hukuman spontan agar anak jera',
                            'pilihan_d'       => 'Mengabaikan perasaan anak hingga anak selesai menangis',
                            'kunci_jawaban'   => 'b',
                            'urutan'          => 1,
                        ],
                        [
                            'teks_pertanyaan' => 'Dalam konteks "Mengenali Pemicu Refleks Kontrol Saat Tertekan", pendekatan yang lebih efektif dibandingkan kontrol keras adalah...',
                            'pilihan_a'       => 'Mengancam anak dengan konsekuensi berat tanpa penjelasan',
                            'pilihan_b'       => 'Memaksa anak mengikuti instruksi tanpa mendengar sudut pandangnya',
                            'pilihan_c'       => 'Membangun koneksi dan mendengarkan terlebih dahulu sebelum mengarahkan',
                            'pilihan_d'       => 'Menyerah sepenuhnya agar tidak terjadi konflik',
                            'kunci_jawaban'   => 'c',
                            'urutan'          => 2,
                        ],
                    ],
                ],
            ],
            // MAT012 (Demokratis dengan Tendensi Kontrol)
            [
                'judul'           => 'Menghindari Perebutan Kuasa dengan Anak',
                'kategori_target' => 'demokratis_tendensi_kontrol',
                'tipe_konten'     => 'video',
                'url_video'       => 'https://www.youtube.com/watch?v=Rx8_6Vmgcjk',
                'url_pdf'         => 'https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf',
                'ringkasan'       => 'Mengganti perebutan kekuasaan dengan kerja sama dan pengajaran keterampilan pengendalian diri.',
                'isi_artikel'     => 'TUJUAN MATERI
Mengganti perebutan kekuasaan dengan kerja sama dan pengajaran keterampilan pengendalian diri.

MENGAPA HAL INI PENTING
Ketika orang tua lelah, terburu-buru, atau menghadapi penolakan berulang, respons yang biasanya hangat dapat berubah menjadi perintah keras. Perubahan ini dapat dilatih. Tujuannya bukan meniadakan emosi, melainkan mengenali tanda awal dan memilih respons yang tetap tegas serta menghormati anak.

LANGKAH PRAKTIS
Saat mulai terpancing, berhenti sejenak dan tarik napas perlahan. Sebutkan apa yang terlihat tanpa memberi label pada anak, misalnya, “Mainnya belum selesai dan kamu kecewa.” Setelah anak lebih tenang, sampaikan satu arahan singkat dan jelas.

LATIHAN UNTUK ORANG TUA
Selama tujuh hari, catat satu situasi pemicu, tanda tubuh yang muncul, respons yang diberikan, dan hal yang ingin dicoba berbeda. Pilih satu kalimat jeda seperti, “Ibu perlu menenangkan diri sebentar, setelah itu kita bicara.”

REFLEKSI
Apa satu hal yang sudah berjalan baik? Apa satu respons kecil yang ingin diperbaiki pada kesempatan berikutnya? Ingat, sesuaikan strategi dengan usia dan kebutuhan perkembangan anak. Materi ini bersifat edukatif dan bukan pengganti konsultasi profesional bila keluarga menghadapi masalah perkembangan atau perilaku yang menetap.',
                'referensi'       => 'Sumber utama: Positive Discipline | Bahan bacaan pendukung PDF: https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf | Sumber: https://positivediscipline.org/Positive-Discipline-Videos',
                'durasi_menit'    => 5,
                'quiz'            => [
                    'judul_quiz'        => 'Kuis: Menghindari Perebutan Kuasa dengan Anak',
                    'deskripsi'         => 'Evaluasi pemahaman materi: Menghindari Perebutan Kuasa dengan Anak.',
                    'batas_waktu_menit' => 10,
                    'min_skor_lulus'    => 70.00,
                    'pertanyaan'        => [
                        [
                            'teks_pertanyaan' => 'Saat berada di bawah tekanan terkait "Menghindari Perebutan Kuasa dengan Anak", langkah terbaik orang tua adalah...',
                            'pilihan_a'       => 'Langsung meninggikan suara agar situasi cepat terkendali',
                            'pilihan_b'       => 'Mengambil jeda sejenak untuk menenangkan emosi sebelum merespons anak',
                            'pilihan_c'       => 'Memberi hukuman spontan agar anak jera',
                            'pilihan_d'       => 'Mengabaikan perasaan anak hingga anak selesai menangis',
                            'kunci_jawaban'   => 'b',
                            'urutan'          => 1,
                        ],
                        [
                            'teks_pertanyaan' => 'Dalam konteks "Menghindari Perebutan Kuasa dengan Anak", pendekatan yang lebih efektif dibandingkan kontrol keras adalah...',
                            'pilihan_a'       => 'Mengancam anak dengan konsekuensi berat tanpa penjelasan',
                            'pilihan_b'       => 'Memaksa anak mengikuti instruksi tanpa mendengar sudut pandangnya',
                            'pilihan_c'       => 'Membangun koneksi dan mendengarkan terlebih dahulu sebelum mengarahkan',
                            'pilihan_d'       => 'Menyerah sepenuhnya agar tidak terjadi konflik',
                            'kunci_jawaban'   => 'c',
                            'urutan'          => 2,
                        ],
                    ],
                ],
            ],
            // MAT013 (Demokratis dengan Tendensi Kontrol)
            [
                'judul'           => 'Mendengarkan Dulu, Baru Mengarahkan',
                'kategori_target' => 'demokratis_tendensi_kontrol',
                'tipe_konten'     => 'video',
                'url_video'       => 'https://www.youtube.com/watch?v=4C7Fxc6LbeU',
                'url_pdf'         => 'https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf',
                'ringkasan'       => 'Mendengarkan perspektif anak, mengakui perasaannya, kemudian memberi arahan singkat.',
                'isi_artikel'     => 'TUJUAN MATERI
Mendengarkan perspektif anak, mengakui perasaannya, kemudian memberi arahan singkat.

MENGAPA HAL INI PENTING
Ketika orang tua lelah, terburu-buru, atau menghadapi penolakan berulang, respons yang biasanya hangat dapat berubah menjadi perintah keras. Perubahan ini dapat dilatih. Tujuannya bukan meniadakan emosi, melainkan mengenali tanda awal dan memilih respons yang tetap tegas serta menghormati anak.

LANGKAH PRAKTIS
Saat mulai terpancing, berhenti sejenak dan tarik napas perlahan. Sebutkan apa yang terlihat tanpa memberi label pada anak, misalnya, “Mainnya belum selesai dan kamu kecewa.” Setelah anak lebih tenang, sampaikan satu arahan singkat dan jelas.

LATIHAN UNTUK ORANG TUA
Selama tujuh hari, catat satu situasi pemicu, tanda tubuh yang muncul, respons yang diberikan, dan hal yang ingin dicoba berbeda. Pilih satu kalimat jeda seperti, “Ibu perlu menenangkan diri sebentar, setelah itu kita bicara.”

REFLEKSI
Apa satu hal yang sudah berjalan baik? Apa satu respons kecil yang ingin diperbaiki pada kesempatan berikutnya? Ingat, sesuaikan strategi dengan usia dan kebutuhan perkembangan anak. Materi ini bersifat edukatif dan bukan pengganti konsultasi profesional bila keluarga menghadapi masalah perkembangan atau perilaku yang menetap.',
                'referensi'       => 'Sumber utama: American Academy of Pediatrics – HealthyChildren | Bahan bacaan pendukung PDF: https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf | Sumber: https://www.healthychildren.org/English/family-life/family-dynamics/communication-discipline/Pages/Communication-Dos-and-Donts.aspx',
                'durasi_menit'    => 3,
                'quiz'            => [
                    'judul_quiz'        => 'Kuis: Mendengarkan Dulu, Baru Mengarahkan',
                    'deskripsi'         => 'Evaluasi pemahaman materi: Mendengarkan Dulu, Baru Mengarahkan.',
                    'batas_waktu_menit' => 10,
                    'min_skor_lulus'    => 70.00,
                    'pertanyaan'        => [
                        [
                            'teks_pertanyaan' => 'Saat berada di bawah tekanan terkait "Mendengarkan Dulu, Baru Mengarahkan", langkah terbaik orang tua adalah...',
                            'pilihan_a'       => 'Langsung meninggikan suara agar situasi cepat terkendali',
                            'pilihan_b'       => 'Mengambil jeda sejenak untuk menenangkan emosi sebelum merespons anak',
                            'pilihan_c'       => 'Memberi hukuman spontan agar anak jera',
                            'pilihan_d'       => 'Mengabaikan perasaan anak hingga anak selesai menangis',
                            'kunci_jawaban'   => 'b',
                            'urutan'          => 1,
                        ],
                        [
                            'teks_pertanyaan' => 'Dalam konteks "Mendengarkan Dulu, Baru Mengarahkan", pendekatan yang lebih efektif dibandingkan kontrol keras adalah...',
                            'pilihan_a'       => 'Mengancam anak dengan konsekuensi berat tanpa penjelasan',
                            'pilihan_b'       => 'Memaksa anak mengikuti instruksi tanpa mendengar sudut pandangnya',
                            'pilihan_c'       => 'Membangun koneksi dan mendengarkan terlebih dahulu sebelum mengarahkan',
                            'pilihan_d'       => 'Menyerah sepenuhnya agar tidak terjadi konflik',
                            'kunci_jawaban'   => 'c',
                            'urutan'          => 2,
                        ],
                    ],
                ],
            ],
            // MAT014 (Demokratis dengan Tendensi Kontrol)
            [
                'judul'           => 'Jeda dan Memperbaiki Hubungan Setelah Terlanjur Keras',
                'kategori_target' => 'demokratis_tendensi_kontrol',
                'tipe_konten'     => 'artikel',
                'url_video'       => null,
                'url_pdf'         => 'https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf',
                'ringkasan'       => 'Mengambil jeda, mengakui kesalahan, meminta maaf, dan membangun kembali komunikasi.',
                'isi_artikel'     => 'TUJUAN MATERI
Mengambil jeda, mengakui kesalahan, meminta maaf, dan membangun kembali komunikasi.

MENGAPA HAL INI PENTING
Ketika orang tua lelah, terburu-buru, atau menghadapi penolakan berulang, respons yang biasanya hangat dapat berubah menjadi perintah keras. Perubahan ini dapat dilatih. Tujuannya bukan meniadakan emosi, melainkan mengenali tanda awal dan memilih respons yang tetap tegas serta menghormati anak.

LANGKAH PRAKTIS
Saat mulai terpancing, berhenti sejenak dan tarik napas perlahan. Sebutkan apa yang terlihat tanpa memberi label pada anak, misalnya, “Mainnya belum selesai dan kamu kecewa.” Setelah anak lebih tenang, sampaikan satu arahan singkat dan jelas.

LATIHAN UNTUK ORANG TUA
Selama tujuh hari, catat satu situasi pemicu, tanda tubuh yang muncul, respons yang diberikan, dan hal yang ingin dicoba berbeda. Pilih satu kalimat jeda seperti, “Ibu perlu menenangkan diri sebentar, setelah itu kita bicara.”

REFLEKSI
Apa satu hal yang sudah berjalan baik? Apa satu respons kecil yang ingin diperbaiki pada kesempatan berikutnya? Ingat, sesuaikan strategi dengan usia dan kebutuhan perkembangan anak. Materi ini bersifat edukatif dan bukan pengganti konsultasi profesional bila keluarga menghadapi masalah perkembangan atau perilaku yang menetap.',
                'referensi'       => 'Sumber utama: UNICEF | Bahan bacaan pendukung PDF: https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf | Sumber: https://www.unicef.org/asia-pacific/place-for-parents/positive-parenting',
                'durasi_menit'    => 6,
                'quiz'            => [
                    'judul_quiz'        => 'Kuis: Jeda dan Memperbaiki Hubungan Setelah Terlanjur Keras',
                    'deskripsi'         => 'Evaluasi pemahaman materi: Jeda dan Memperbaiki Hubungan Setelah Terlanjur Keras.',
                    'batas_waktu_menit' => 10,
                    'min_skor_lulus'    => 70.00,
                    'pertanyaan'        => [
                        [
                            'teks_pertanyaan' => 'Saat berada di bawah tekanan terkait "Jeda dan Memperbaiki Hubungan Setelah Terlanjur Keras", langkah terbaik orang tua adalah...',
                            'pilihan_a'       => 'Langsung meninggikan suara agar situasi cepat terkendali',
                            'pilihan_b'       => 'Mengambil jeda sejenak untuk menenangkan emosi sebelum merespons anak',
                            'pilihan_c'       => 'Memberi hukuman spontan agar anak jera',
                            'pilihan_d'       => 'Mengabaikan perasaan anak hingga anak selesai menangis',
                            'kunci_jawaban'   => 'b',
                            'urutan'          => 1,
                        ],
                        [
                            'teks_pertanyaan' => 'Dalam konteks "Jeda dan Memperbaiki Hubungan Setelah Terlanjur Keras", pendekatan yang lebih efektif dibandingkan kontrol keras adalah...',
                            'pilihan_a'       => 'Mengancam anak dengan konsekuensi berat tanpa penjelasan',
                            'pilihan_b'       => 'Memaksa anak mengikuti instruksi tanpa mendengar sudut pandangnya',
                            'pilihan_c'       => 'Membangun koneksi dan mendengarkan terlebih dahulu sebelum mengarahkan',
                            'pilihan_d'       => 'Menyerah sepenuhnya agar tidak terjadi konflik',
                            'kunci_jawaban'   => 'c',
                            'urutan'          => 2,
                        ],
                    ],
                ],
            ],
            // MAT015 (Demokratis dengan Tendensi Kontrol)
            [
                'judul'           => 'Mengelola Emosi Ketika Anak Tantrum',
                'kategori_target' => 'demokratis_tendensi_kontrol',
                'tipe_konten'     => 'video',
                'url_video'       => 'https://www.youtube.com/watch?v=2EOo_BuRAL4',
                'url_pdf'         => 'https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf',
                'ringkasan'       => 'Mengenali kebutuhan emosional anak dan memilih respons orang tua yang tenang.',
                'isi_artikel'     => 'TUJUAN MATERI
Mengenali kebutuhan emosional anak dan memilih respons orang tua yang tenang.

MENGAPA HAL INI PENTING
Ketika orang tua lelah, terburu-buru, atau menghadapi penolakan berulang, respons yang biasanya hangat dapat berubah menjadi perintah keras. Perubahan ini dapat dilatih. Tujuannya bukan meniadakan emosi, melainkan mengenali tanda awal dan memilih respons yang tetap tegas serta menghormati anak.

LANGKAH PRAKTIS
Saat mulai terpancing, berhenti sejenak dan tarik napas perlahan. Sebutkan apa yang terlihat tanpa memberi label pada anak, misalnya, “Mainnya belum selesai dan kamu kecewa.” Setelah anak lebih tenang, sampaikan satu arahan singkat dan jelas.

LATIHAN UNTUK ORANG TUA
Selama tujuh hari, catat satu situasi pemicu, tanda tubuh yang muncul, respons yang diberikan, dan hal yang ingin dicoba berbeda. Pilih satu kalimat jeda seperti, “Ibu perlu menenangkan diri sebentar, setelah itu kita bicara.”

REFLEKSI
Apa satu hal yang sudah berjalan baik? Apa satu respons kecil yang ingin diperbaiki pada kesempatan berikutnya? Ingat, sesuaikan strategi dengan usia dan kebutuhan perkembangan anak. Materi ini bersifat edukatif dan bukan pengganti konsultasi profesional bila keluarga menghadapi masalah perkembangan atau perilaku yang menetap.',
                'referensi'       => 'Sumber utama: UNICEF Parenting | Bahan bacaan pendukung PDF: https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf | Sumber: https://www.unicef.org/parenting/child-care/lets-talk-parenting',
                'durasi_menit'    => 5,
                'quiz'            => [
                    'judul_quiz'        => 'Kuis: Mengelola Emosi Ketika Anak Tantrum',
                    'deskripsi'         => 'Evaluasi pemahaman materi: Mengelola Emosi Ketika Anak Tantrum.',
                    'batas_waktu_menit' => 10,
                    'min_skor_lulus'    => 70.00,
                    'pertanyaan'        => [
                        [
                            'teks_pertanyaan' => 'Saat berada di bawah tekanan terkait "Mengelola Emosi Ketika Anak Tantrum", langkah terbaik orang tua adalah...',
                            'pilihan_a'       => 'Langsung meninggikan suara agar situasi cepat terkendali',
                            'pilihan_b'       => 'Mengambil jeda sejenak untuk menenangkan emosi sebelum merespons anak',
                            'pilihan_c'       => 'Memberi hukuman spontan agar anak jera',
                            'pilihan_d'       => 'Mengabaikan perasaan anak hingga anak selesai menangis',
                            'kunci_jawaban'   => 'b',
                            'urutan'          => 1,
                        ],
                        [
                            'teks_pertanyaan' => 'Dalam konteks "Mengelola Emosi Ketika Anak Tantrum", pendekatan yang lebih efektif dibandingkan kontrol keras adalah...',
                            'pilihan_a'       => 'Mengancam anak dengan konsekuensi berat tanpa penjelasan',
                            'pilihan_b'       => 'Memaksa anak mengikuti instruksi tanpa mendengar sudut pandangnya',
                            'pilihan_c'       => 'Membangun koneksi dan mendengarkan terlebih dahulu sebelum mengarahkan',
                            'pilihan_d'       => 'Menyerah sepenuhnya agar tidak terjadi konflik',
                            'kunci_jawaban'   => 'c',
                            'urutan'          => 2,
                        ],
                    ],
                ],
            ],
            // MAT016 (Demokratis dengan Tendensi Kontrol)
            [
                'judul'           => 'Mengubah Bentakan Menjadi Komunikasi Positif',
                'kategori_target' => 'demokratis_tendensi_kontrol',
                'tipe_konten'     => 'artikel',
                'url_video'       => null,
                'url_pdf'         => 'https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf',
                'ringkasan'       => 'Mengganti ancaman dan bentakan dengan kalimat yang jelas, tenang, dan menghargai anak.',
                'isi_artikel'     => 'TUJUAN MATERI
Mengganti ancaman dan bentakan dengan kalimat yang jelas, tenang, dan menghargai anak.

MENGAPA HAL INI PENTING
Ketika orang tua lelah, terburu-buru, atau menghadapi penolakan berulang, respons yang biasanya hangat dapat berubah menjadi perintah keras. Perubahan ini dapat dilatih. Tujuannya bukan meniadakan emosi, melainkan mengenali tanda awal dan memilih respons yang tetap tegas serta menghormati anak.

LANGKAH PRAKTIS
Saat mulai terpancing, berhenti sejenak dan tarik napas perlahan. Sebutkan apa yang terlihat tanpa memberi label pada anak, misalnya, “Mainnya belum selesai dan kamu kecewa.” Setelah anak lebih tenang, sampaikan satu arahan singkat dan jelas.

LATIHAN UNTUK ORANG TUA
Selama tujuh hari, catat satu situasi pemicu, tanda tubuh yang muncul, respons yang diberikan, dan hal yang ingin dicoba berbeda. Pilih satu kalimat jeda seperti, “Ibu perlu menenangkan diri sebentar, setelah itu kita bicara.”

REFLEKSI
Apa satu hal yang sudah berjalan baik? Apa satu respons kecil yang ingin diperbaiki pada kesempatan berikutnya? Ingat, sesuaikan strategi dengan usia dan kebutuhan perkembangan anak. Materi ini bersifat edukatif dan bukan pengganti konsultasi profesional bila keluarga menghadapi masalah perkembangan atau perilaku yang menetap.',
                'referensi'       => 'Sumber utama: American Academy of Pediatrics – HealthyChildren | Bahan bacaan pendukung PDF: https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf | Sumber: https://www.healthychildren.org/English/family-life/family-dynamics/communication-discipline/Pages/improving-family-communications.aspx',
                'durasi_menit'    => 7,
                'quiz'            => [
                    'judul_quiz'        => 'Kuis: Mengubah Bentakan Menjadi Komunikasi Positif',
                    'deskripsi'         => 'Evaluasi pemahaman materi: Mengubah Bentakan Menjadi Komunikasi Positif.',
                    'batas_waktu_menit' => 10,
                    'min_skor_lulus'    => 70.00,
                    'pertanyaan'        => [
                        [
                            'teks_pertanyaan' => 'Saat berada di bawah tekanan terkait "Mengubah Bentakan Menjadi Komunikasi Positif", langkah terbaik orang tua adalah...',
                            'pilihan_a'       => 'Langsung meninggikan suara agar situasi cepat terkendali',
                            'pilihan_b'       => 'Mengambil jeda sejenak untuk menenangkan emosi sebelum merespons anak',
                            'pilihan_c'       => 'Memberi hukuman spontan agar anak jera',
                            'pilihan_d'       => 'Mengabaikan perasaan anak hingga anak selesai menangis',
                            'kunci_jawaban'   => 'b',
                            'urutan'          => 1,
                        ],
                        [
                            'teks_pertanyaan' => 'Dalam konteks "Mengubah Bentakan Menjadi Komunikasi Positif", pendekatan yang lebih efektif dibandingkan kontrol keras adalah...',
                            'pilihan_a'       => 'Mengancam anak dengan konsekuensi berat tanpa penjelasan',
                            'pilihan_b'       => 'Memaksa anak mengikuti instruksi tanpa mendengar sudut pandangnya',
                            'pilihan_c'       => 'Membangun koneksi dan mendengarkan terlebih dahulu sebelum mengarahkan',
                            'pilihan_d'       => 'Menyerah sepenuhnya agar tidak terjadi konflik',
                            'kunci_jawaban'   => 'c',
                            'urutan'          => 2,
                        ],
                    ],
                ],
            ],
            // MAT017 (Demokratis dengan Tendensi Kontrol)
            [
                'judul'           => 'Memahami Cara Kerja Emosi Anak',
                'kategori_target' => 'demokratis_tendensi_kontrol',
                'tipe_konten'     => 'video',
                'url_video'       => 'https://www.youtube.com/watch?v=f-e4H2rsEww',
                'url_pdf'         => 'https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf',
                'ringkasan'       => 'Memahami perkembangan emosi anak dan alasan anak membutuhkan bantuan orang dewasa untuk menenangkan diri.',
                'isi_artikel'     => 'TUJUAN MATERI
Memahami perkembangan emosi anak dan alasan anak membutuhkan bantuan orang dewasa untuk menenangkan diri.

MENGAPA HAL INI PENTING
Ketika orang tua lelah, terburu-buru, atau menghadapi penolakan berulang, respons yang biasanya hangat dapat berubah menjadi perintah keras. Perubahan ini dapat dilatih. Tujuannya bukan meniadakan emosi, melainkan mengenali tanda awal dan memilih respons yang tetap tegas serta menghormati anak.

LANGKAH PRAKTIS
Saat mulai terpancing, berhenti sejenak dan tarik napas perlahan. Sebutkan apa yang terlihat tanpa memberi label pada anak, misalnya, “Mainnya belum selesai dan kamu kecewa.” Setelah anak lebih tenang, sampaikan satu arahan singkat dan jelas.

LATIHAN UNTUK ORANG TUA
Selama tujuh hari, catat satu situasi pemicu, tanda tubuh yang muncul, respons yang diberikan, dan hal yang ingin dicoba berbeda. Pilih satu kalimat jeda seperti, “Ibu perlu menenangkan diri sebentar, setelah itu kita bicara.”

REFLEKSI
Apa satu hal yang sudah berjalan baik? Apa satu respons kecil yang ingin diperbaiki pada kesempatan berikutnya? Ingat, sesuaikan strategi dengan usia dan kebutuhan perkembangan anak. Materi ini bersifat edukatif dan bukan pengganti konsultasi profesional bila keluarga menghadapi masalah perkembangan atau perilaku yang menetap.',
                'referensi'       => 'Sumber utama: Child Mind Institute | Bahan bacaan pendukung PDF: https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf | Sumber: https://childmind.org/positiveparenting/',
                'durasi_menit'    => 5,
                'quiz'            => [
                    'judul_quiz'        => 'Kuis: Memahami Cara Kerja Emosi Anak',
                    'deskripsi'         => 'Evaluasi pemahaman materi: Memahami Cara Kerja Emosi Anak.',
                    'batas_waktu_menit' => 10,
                    'min_skor_lulus'    => 70.00,
                    'pertanyaan'        => [
                        [
                            'teks_pertanyaan' => 'Saat berada di bawah tekanan terkait "Memahami Cara Kerja Emosi Anak", langkah terbaik orang tua adalah...',
                            'pilihan_a'       => 'Langsung meninggikan suara agar situasi cepat terkendali',
                            'pilihan_b'       => 'Mengambil jeda sejenak untuk menenangkan emosi sebelum merespons anak',
                            'pilihan_c'       => 'Memberi hukuman spontan agar anak jera',
                            'pilihan_d'       => 'Mengabaikan perasaan anak hingga anak selesai menangis',
                            'kunci_jawaban'   => 'b',
                            'urutan'          => 1,
                        ],
                        [
                            'teks_pertanyaan' => 'Dalam konteks "Memahami Cara Kerja Emosi Anak", pendekatan yang lebih efektif dibandingkan kontrol keras adalah...',
                            'pilihan_a'       => 'Mengancam anak dengan konsekuensi berat tanpa penjelasan',
                            'pilihan_b'       => 'Memaksa anak mengikuti instruksi tanpa mendengar sudut pandangnya',
                            'pilihan_c'       => 'Membangun koneksi dan mendengarkan terlebih dahulu sebelum mengarahkan',
                            'pilihan_d'       => 'Menyerah sepenuhnya agar tidak terjadi konflik',
                            'kunci_jawaban'   => 'c',
                            'urutan'          => 2,
                        ],
                    ],
                ],
            ],
            // MAT018 (Demokratis dengan Tendensi Kontrol)
            [
                'judul'           => 'Mengenali Tanda Stres pada Orang Tua',
                'kategori_target' => 'demokratis_tendensi_kontrol',
                'tipe_konten'     => 'artikel',
                'url_video'       => null,
                'url_pdf'         => 'https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf',
                'ringkasan'       => 'Mengenali tekanan pengasuhan dan pentingnya dukungan serta perawatan diri orang tua.',
                'isi_artikel'     => 'TUJUAN MATERI
Mengenali tekanan pengasuhan dan pentingnya dukungan serta perawatan diri orang tua.

MENGAPA HAL INI PENTING
Ketika orang tua lelah, terburu-buru, atau menghadapi penolakan berulang, respons yang biasanya hangat dapat berubah menjadi perintah keras. Perubahan ini dapat dilatih. Tujuannya bukan meniadakan emosi, melainkan mengenali tanda awal dan memilih respons yang tetap tegas serta menghormati anak.

LANGKAH PRAKTIS
Saat mulai terpancing, berhenti sejenak dan tarik napas perlahan. Sebutkan apa yang terlihat tanpa memberi label pada anak, misalnya, “Mainnya belum selesai dan kamu kecewa.” Setelah anak lebih tenang, sampaikan satu arahan singkat dan jelas.

LATIHAN UNTUK ORANG TUA
Selama tujuh hari, catat satu situasi pemicu, tanda tubuh yang muncul, respons yang diberikan, dan hal yang ingin dicoba berbeda. Pilih satu kalimat jeda seperti, “Ibu perlu menenangkan diri sebentar, setelah itu kita bicara.”

REFLEKSI
Apa satu hal yang sudah berjalan baik? Apa satu respons kecil yang ingin diperbaiki pada kesempatan berikutnya? Ingat, sesuaikan strategi dengan usia dan kebutuhan perkembangan anak. Materi ini bersifat edukatif dan bukan pengganti konsultasi profesional bila keluarga menghadapi masalah perkembangan atau perilaku yang menetap.',
                'referensi'       => 'Sumber utama: Child Mind Institute | Bahan bacaan pendukung PDF: https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf | Sumber: https://childmind.org/positiveparenting/',
                'durasi_menit'    => 6,
                'quiz'            => [
                    'judul_quiz'        => 'Kuis: Mengenali Tanda Stres pada Orang Tua',
                    'deskripsi'         => 'Evaluasi pemahaman materi: Mengenali Tanda Stres pada Orang Tua.',
                    'batas_waktu_menit' => 10,
                    'min_skor_lulus'    => 70.00,
                    'pertanyaan'        => [
                        [
                            'teks_pertanyaan' => 'Saat berada di bawah tekanan terkait "Mengenali Tanda Stres pada Orang Tua", langkah terbaik orang tua adalah...',
                            'pilihan_a'       => 'Langsung meninggikan suara agar situasi cepat terkendali',
                            'pilihan_b'       => 'Mengambil jeda sejenak untuk menenangkan emosi sebelum merespons anak',
                            'pilihan_c'       => 'Memberi hukuman spontan agar anak jera',
                            'pilihan_d'       => 'Mengabaikan perasaan anak hingga anak selesai menangis',
                            'kunci_jawaban'   => 'b',
                            'urutan'          => 1,
                        ],
                        [
                            'teks_pertanyaan' => 'Dalam konteks "Mengenali Tanda Stres pada Orang Tua", pendekatan yang lebih efektif dibandingkan kontrol keras adalah...',
                            'pilihan_a'       => 'Mengancam anak dengan konsekuensi berat tanpa penjelasan',
                            'pilihan_b'       => 'Memaksa anak mengikuti instruksi tanpa mendengar sudut pandangnya',
                            'pilihan_c'       => 'Membangun koneksi dan mendengarkan terlebih dahulu sebelum mengarahkan',
                            'pilihan_d'       => 'Menyerah sepenuhnya agar tidak terjadi konflik',
                            'kunci_jawaban'   => 'c',
                            'urutan'          => 2,
                        ],
                    ],
                ],
            ],
            // MAT019 (Demokratis dengan Tendensi Kontrol)
            [
                'judul'           => 'Mengembangkan Positive Time-Out',
                'kategori_target' => 'demokratis_tendensi_kontrol',
                'tipe_konten'     => 'artikel',
                'url_video'       => null,
                'url_pdf'         => 'https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf',
                'ringkasan'       => 'Mengenalkan ruang tenang yang disiapkan bersama untuk membantu anak mengatur emosi, bukan sebagai hukuman.',
                'isi_artikel'     => 'TUJUAN MATERI
Mengenalkan ruang tenang yang disiapkan bersama untuk membantu anak mengatur emosi, bukan sebagai hukuman.

MENGAPA HAL INI PENTING
Ketika orang tua lelah, terburu-buru, atau menghadapi penolakan berulang, respons yang biasanya hangat dapat berubah menjadi perintah keras. Perubahan ini dapat dilatih. Tujuannya bukan meniadakan emosi, melainkan mengenali tanda awal dan memilih respons yang tetap tegas serta menghormati anak.

LANGKAH PRAKTIS
Saat mulai terpancing, berhenti sejenak dan tarik napas perlahan. Sebutkan apa yang terlihat tanpa memberi label pada anak, misalnya, “Mainnya belum selesai dan kamu kecewa.” Setelah anak lebih tenang, sampaikan satu arahan singkat dan jelas.

LATIHAN UNTUK ORANG TUA
Selama tujuh hari, catat satu situasi pemicu, tanda tubuh yang muncul, respons yang diberikan, dan hal yang ingin dicoba berbeda. Pilih satu kalimat jeda seperti, “Ibu perlu menenangkan diri sebentar, setelah itu kita bicara.”

REFLEKSI
Apa satu hal yang sudah berjalan baik? Apa satu respons kecil yang ingin diperbaiki pada kesempatan berikutnya? Ingat, sesuaikan strategi dengan usia dan kebutuhan perkembangan anak. Materi ini bersifat edukatif dan bukan pengganti konsultasi profesional bila keluarga menghadapi masalah perkembangan atau perilaku yang menetap.',
                'referensi'       => 'Sumber utama: Positive Discipline | Bahan bacaan pendukung PDF: https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf | Sumber: https://www.positivediscipline.com/resources/',
                'durasi_menit'    => 6,
                'quiz'            => [
                    'judul_quiz'        => 'Kuis: Mengembangkan Positive Time-Out',
                    'deskripsi'         => 'Evaluasi pemahaman materi: Mengembangkan Positive Time-Out.',
                    'batas_waktu_menit' => 10,
                    'min_skor_lulus'    => 70.00,
                    'pertanyaan'        => [
                        [
                            'teks_pertanyaan' => 'Saat berada di bawah tekanan terkait "Mengembangkan Positive Time-Out", langkah terbaik orang tua adalah...',
                            'pilihan_a'       => 'Langsung meninggikan suara agar situasi cepat terkendali',
                            'pilihan_b'       => 'Mengambil jeda sejenak untuk menenangkan emosi sebelum merespons anak',
                            'pilihan_c'       => 'Memberi hukuman spontan agar anak jera',
                            'pilihan_d'       => 'Mengabaikan perasaan anak hingga anak selesai menangis',
                            'kunci_jawaban'   => 'b',
                            'urutan'          => 1,
                        ],
                        [
                            'teks_pertanyaan' => 'Dalam konteks "Mengembangkan Positive Time-Out", pendekatan yang lebih efektif dibandingkan kontrol keras adalah...',
                            'pilihan_a'       => 'Mengancam anak dengan konsekuensi berat tanpa penjelasan',
                            'pilihan_b'       => 'Memaksa anak mengikuti instruksi tanpa mendengar sudut pandangnya',
                            'pilihan_c'       => 'Membangun koneksi dan mendengarkan terlebih dahulu sebelum mengarahkan',
                            'pilihan_d'       => 'Menyerah sepenuhnya agar tidak terjadi konflik',
                            'kunci_jawaban'   => 'c',
                            'urutan'          => 2,
                        ],
                    ],
                ],
            ],
            // MAT020 (Demokratis dengan Tendensi Kontrol)
            [
                'judul'           => 'Membangun Koneksi Sebelum Memberikan Koreksi',
                'kategori_target' => 'demokratis_tendensi_kontrol',
                'tipe_konten'     => 'artikel',
                'url_video'       => null,
                'url_pdf'         => 'https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf',
                'ringkasan'       => 'Menguatkan koneksi emosional sebelum mengoreksi perilaku agar anak lebih siap menerima arahan.',
                'isi_artikel'     => 'TUJUAN MATERI
Menguatkan koneksi emosional sebelum mengoreksi perilaku agar anak lebih siap menerima arahan.

MENGAPA HAL INI PENTING
Ketika orang tua lelah, terburu-buru, atau menghadapi penolakan berulang, respons yang biasanya hangat dapat berubah menjadi perintah keras. Perubahan ini dapat dilatih. Tujuannya bukan meniadakan emosi, melainkan mengenali tanda awal dan memilih respons yang tetap tegas serta menghormati anak.

LANGKAH PRAKTIS
Saat mulai terpancing, berhenti sejenak dan tarik napas perlahan. Sebutkan apa yang terlihat tanpa memberi label pada anak, misalnya, “Mainnya belum selesai dan kamu kecewa.” Setelah anak lebih tenang, sampaikan satu arahan singkat dan jelas.

LATIHAN UNTUK ORANG TUA
Selama tujuh hari, catat satu situasi pemicu, tanda tubuh yang muncul, respons yang diberikan, dan hal yang ingin dicoba berbeda. Pilih satu kalimat jeda seperti, “Ibu perlu menenangkan diri sebentar, setelah itu kita bicara.”

REFLEKSI
Apa satu hal yang sudah berjalan baik? Apa satu respons kecil yang ingin diperbaiki pada kesempatan berikutnya? Ingat, sesuaikan strategi dengan usia dan kebutuhan perkembangan anak. Materi ini bersifat edukatif dan bukan pengganti konsultasi profesional bila keluarga menghadapi masalah perkembangan atau perilaku yang menetap.',
                'referensi'       => 'Sumber utama: Harvard Center on the Developing Child | Bahan bacaan pendukung PDF: https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf | Sumber: https://developingchild.harvard.edu/resource-guides/guide-serve-and-return/',
                'durasi_menit'    => 6,
                'quiz'            => [
                    'judul_quiz'        => 'Kuis: Membangun Koneksi Sebelum Memberikan Koreksi',
                    'deskripsi'         => 'Evaluasi pemahaman materi: Membangun Koneksi Sebelum Memberikan Koreksi.',
                    'batas_waktu_menit' => 10,
                    'min_skor_lulus'    => 70.00,
                    'pertanyaan'        => [
                        [
                            'teks_pertanyaan' => 'Saat berada di bawah tekanan terkait "Membangun Koneksi Sebelum Memberikan Koreksi", langkah terbaik orang tua adalah...',
                            'pilihan_a'       => 'Langsung meninggikan suara agar situasi cepat terkendali',
                            'pilihan_b'       => 'Mengambil jeda sejenak untuk menenangkan emosi sebelum merespons anak',
                            'pilihan_c'       => 'Memberi hukuman spontan agar anak jera',
                            'pilihan_d'       => 'Mengabaikan perasaan anak hingga anak selesai menangis',
                            'kunci_jawaban'   => 'b',
                            'urutan'          => 1,
                        ],
                        [
                            'teks_pertanyaan' => 'Dalam konteks "Membangun Koneksi Sebelum Memberikan Koreksi", pendekatan yang lebih efektif dibandingkan kontrol keras adalah...',
                            'pilihan_a'       => 'Mengancam anak dengan konsekuensi berat tanpa penjelasan',
                            'pilihan_b'       => 'Memaksa anak mengikuti instruksi tanpa mendengar sudut pandangnya',
                            'pilihan_c'       => 'Membangun koneksi dan mendengarkan terlebih dahulu sebelum mengarahkan',
                            'pilihan_d'       => 'Menyerah sepenuhnya agar tidak terjadi konflik',
                            'kunci_jawaban'   => 'c',
                            'urutan'          => 2,
                        ],
                    ],
                ],
            ],
            // MAT021 (Demokratis dengan Tendensi Longgar)
            [
                'judul'           => 'Tegas Tanpa Galak: Mengucapkan Tidak dengan Hangat',
                'kategori_target' => 'demokratis_tendensi_longgar',
                'tipe_konten'     => 'artikel',
                'url_video'       => null,
                'url_pdf'         => 'https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf',
                'ringkasan'       => 'Mengakui keinginan anak, menyampaikan batasan singkat, dan menawarkan pilihan dalam batas yang aman.',
                'isi_artikel'     => 'TUJUAN MATERI
Mengakui keinginan anak, menyampaikan batasan singkat, dan menawarkan pilihan dalam batas yang aman.

MENGAPA HAL INI PENTING
Kehangatan dan kedekatan tidak bertentangan dengan batasan. Anak membutuhkan aturan yang sederhana dan dapat diprediksi agar memahami apa yang diharapkan. Ketegasan yang sehat bukan membentak atau mempermalukan, melainkan menyampaikan batas dengan tenang dan menepatinya.

LANGKAH PRAKTIS
Gunakan tiga langkah: akui perasaan anak, nyatakan batas secara singkat, lalu berikan pilihan terbatas. Contoh: “Kamu masih ingin bermain. Waktu bermain sudah selesai. Kamu mau menyimpan balok sendiri atau bersama Ayah?”

LATIHAN UNTUK ORANG TUA
Pilih satu aturan yang sering berubah, tulis kalimat batasannya, tentukan konsekuensi yang berkaitan dengan perilaku, lalu terapkan secara konsisten. Sesuaikan tuntutan dengan usia, kemampuan, dan keselamatan anak.

REFLEKSI
Apa satu hal yang sudah berjalan baik? Apa satu respons kecil yang ingin diperbaiki pada kesempatan berikutnya? Ingat, sesuaikan strategi dengan usia dan kebutuhan perkembangan anak. Materi ini bersifat edukatif dan bukan pengganti konsultasi profesional bila keluarga menghadapi masalah perkembangan atau perilaku yang menetap.',
                'referensi'       => 'Sumber utama: UNICEF | Bahan bacaan pendukung PDF: https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf | Sumber: https://www.unicef.org/asia-pacific/place-for-parents/positive-parenting',
                'durasi_menit'    => 6,
                'quiz'            => [
                    'judul_quiz'        => 'Kuis: Tegas Tanpa Galak: Mengucapkan Tidak dengan Hangat',
                    'deskripsi'         => 'Evaluasi pemahaman materi: Tegas Tanpa Galak: Mengucapkan Tidak dengan Hangat.',
                    'batas_waktu_menit' => 10,
                    'min_skor_lulus'    => 70.00,
                    'pertanyaan'        => [
                        [
                            'teks_pertanyaan' => 'Apa kunci utama menerapkan "Tegas Tanpa Galak: Mengucapkan Tidak dengan Hangat" agar tetap hangat namun tidak menjadi permisif?',
                            'pilihan_a'       => 'Menyampaikan aturan secara lembut tetapi tetap konsisten menjalankan konsekuensinya',
                            'pilihan_b'       => 'Mengubah aturan setiap kali anak menangis atau menawar',
                            'pilihan_c'       => 'Membentak anak agar langsung mengerti batasan',
                            'pilihan_d'       => 'Menunda aturan hingga anak sudah remaja',
                            'kunci_jawaban'   => 'a',
                            'urutan'          => 1,
                        ],
                        [
                            'teks_pertanyaan' => 'Bagaimana respons yang tepat dalam "Tegas Tanpa Galak: Mengucapkan Tidak dengan Hangat" ketika anak menolak atau merengek terhadap aturan?',
                            'pilihan_a'       => 'Langsung membatalkan aturan agar suasana kembali tenang',
                            'pilihan_b'       => 'Membandingkan anak dengan anak lain yang lebih patuh',
                            'pilihan_c'       => 'Memvalidasi perasaan anak sambil tetap mempertahankan keputusan yang sudah disepakati',
                            'pilihan_d'       => 'Membiarkan anak melakukan apa saja yang diinginkan saat itu',
                            'kunci_jawaban'   => 'c',
                            'urutan'          => 2,
                        ],
                    ],
                ],
            ],
            // MAT022 (Demokratis dengan Tendensi Longgar)
            [
                'judul'           => 'Disiplin Positif Bukan Berarti Permisif',
                'kategori_target' => 'demokratis_tendensi_longgar',
                'tipe_konten'     => 'video',
                'url_video'       => 'https://www.youtube.com/watch?v=T4ATYLnzoe4',
                'url_pdf'         => 'https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf',
                'ringkasan'       => 'Memahami bahwa disiplin positif tetap membutuhkan batasan dan konsekuensi yang jelas.',
                'isi_artikel'     => 'TUJUAN MATERI
Memahami bahwa disiplin positif tetap membutuhkan batasan dan konsekuensi yang jelas.

MENGAPA HAL INI PENTING
Kehangatan dan kedekatan tidak bertentangan dengan batasan. Anak membutuhkan aturan yang sederhana dan dapat diprediksi agar memahami apa yang diharapkan. Ketegasan yang sehat bukan membentak atau mempermalukan, melainkan menyampaikan batas dengan tenang dan menepatinya.

LANGKAH PRAKTIS
Gunakan tiga langkah: akui perasaan anak, nyatakan batas secara singkat, lalu berikan pilihan terbatas. Contoh: “Kamu masih ingin bermain. Waktu bermain sudah selesai. Kamu mau menyimpan balok sendiri atau bersama Ayah?”

LATIHAN UNTUK ORANG TUA
Pilih satu aturan yang sering berubah, tulis kalimat batasannya, tentukan konsekuensi yang berkaitan dengan perilaku, lalu terapkan secara konsisten. Sesuaikan tuntutan dengan usia, kemampuan, dan keselamatan anak.

REFLEKSI
Apa satu hal yang sudah berjalan baik? Apa satu respons kecil yang ingin diperbaiki pada kesempatan berikutnya? Ingat, sesuaikan strategi dengan usia dan kebutuhan perkembangan anak. Materi ini bersifat edukatif dan bukan pengganti konsultasi profesional bila keluarga menghadapi masalah perkembangan atau perilaku yang menetap.',
                'referensi'       => 'Sumber utama: Positive Discipline | Bahan bacaan pendukung PDF: https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf | Sumber: https://positivediscipline.org/Positive-Discipline-Videos',
                'durasi_menit'    => 4,
                'quiz'            => [
                    'judul_quiz'        => 'Kuis: Disiplin Positif Bukan Berarti Permisif',
                    'deskripsi'         => 'Evaluasi pemahaman materi: Disiplin Positif Bukan Berarti Permisif.',
                    'batas_waktu_menit' => 10,
                    'min_skor_lulus'    => 70.00,
                    'pertanyaan'        => [
                        [
                            'teks_pertanyaan' => 'Apa kunci utama menerapkan "Disiplin Positif Bukan Berarti Permisif" agar tetap hangat namun tidak menjadi permisif?',
                            'pilihan_a'       => 'Menyampaikan aturan secara lembut tetapi tetap konsisten menjalankan konsekuensinya',
                            'pilihan_b'       => 'Mengubah aturan setiap kali anak menangis atau menawar',
                            'pilihan_c'       => 'Membentak anak agar langsung mengerti batasan',
                            'pilihan_d'       => 'Menunda aturan hingga anak sudah remaja',
                            'kunci_jawaban'   => 'a',
                            'urutan'          => 1,
                        ],
                        [
                            'teks_pertanyaan' => 'Bagaimana respons yang tepat dalam "Disiplin Positif Bukan Berarti Permisif" ketika anak menolak atau merengek terhadap aturan?',
                            'pilihan_a'       => 'Langsung membatalkan aturan agar suasana kembali tenang',
                            'pilihan_b'       => 'Membandingkan anak dengan anak lain yang lebih patuh',
                            'pilihan_c'       => 'Memvalidasi perasaan anak sambil tetap mempertahankan keputusan yang sudah disepakati',
                            'pilihan_d'       => 'Membiarkan anak melakukan apa saja yang diinginkan saat itu',
                            'kunci_jawaban'   => 'c',
                            'urutan'          => 2,
                        ],
                    ],
                ],
            ],
            // MAT023 (Demokratis dengan Tendensi Longgar)
            [
                'judul'           => 'Katakan yang Harus Dilakukan, Bukan yang Dilarang',
                'kategori_target' => 'demokratis_tendensi_longgar',
                'tipe_konten'     => 'artikel',
                'url_video'       => null,
                'url_pdf'         => 'https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf',
                'ringkasan'       => 'Mengubah larangan menjadi instruksi positif, spesifik, dan mudah dipahami anak.',
                'isi_artikel'     => 'TUJUAN MATERI
Mengubah larangan menjadi instruksi positif, spesifik, dan mudah dipahami anak.

MENGAPA HAL INI PENTING
Kehangatan dan kedekatan tidak bertentangan dengan batasan. Anak membutuhkan aturan yang sederhana dan dapat diprediksi agar memahami apa yang diharapkan. Ketegasan yang sehat bukan membentak atau mempermalukan, melainkan menyampaikan batas dengan tenang dan menepatinya.

LANGKAH PRAKTIS
Gunakan tiga langkah: akui perasaan anak, nyatakan batas secara singkat, lalu berikan pilihan terbatas. Contoh: “Kamu masih ingin bermain. Waktu bermain sudah selesai. Kamu mau menyimpan balok sendiri atau bersama Ayah?”

LATIHAN UNTUK ORANG TUA
Pilih satu aturan yang sering berubah, tulis kalimat batasannya, tentukan konsekuensi yang berkaitan dengan perilaku, lalu terapkan secara konsisten. Sesuaikan tuntutan dengan usia, kemampuan, dan keselamatan anak.

REFLEKSI
Apa satu hal yang sudah berjalan baik? Apa satu respons kecil yang ingin diperbaiki pada kesempatan berikutnya? Ingat, sesuaikan strategi dengan usia dan kebutuhan perkembangan anak. Materi ini bersifat edukatif dan bukan pengganti konsultasi profesional bila keluarga menghadapi masalah perkembangan atau perilaku yang menetap.',
                'referensi'       => 'Sumber utama: CDC | Bahan bacaan pendukung PDF: https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf | Sumber: https://www.cdc.gov/parenting-toddlers/discipline-consequences/parenting-skills.html',
                'durasi_menit'    => 3,
                'quiz'            => [
                    'judul_quiz'        => 'Kuis: Katakan yang Harus Dilakukan, Bukan yang Dilarang',
                    'deskripsi'         => 'Evaluasi pemahaman materi: Katakan yang Harus Dilakukan, Bukan yang Dilarang.',
                    'batas_waktu_menit' => 10,
                    'min_skor_lulus'    => 70.00,
                    'pertanyaan'        => [
                        [
                            'teks_pertanyaan' => 'Apa kunci utama menerapkan "Katakan yang Harus Dilakukan, Bukan yang Dilarang" agar tetap hangat namun tidak menjadi permisif?',
                            'pilihan_a'       => 'Menyampaikan aturan secara lembut tetapi tetap konsisten menjalankan konsekuensinya',
                            'pilihan_b'       => 'Mengubah aturan setiap kali anak menangis atau menawar',
                            'pilihan_c'       => 'Membentak anak agar langsung mengerti batasan',
                            'pilihan_d'       => 'Menunda aturan hingga anak sudah remaja',
                            'kunci_jawaban'   => 'a',
                            'urutan'          => 1,
                        ],
                        [
                            'teks_pertanyaan' => 'Bagaimana respons yang tepat dalam "Katakan yang Harus Dilakukan, Bukan yang Dilarang" ketika anak menolak atau merengek terhadap aturan?',
                            'pilihan_a'       => 'Langsung membatalkan aturan agar suasana kembali tenang',
                            'pilihan_b'       => 'Membandingkan anak dengan anak lain yang lebih patuh',
                            'pilihan_c'       => 'Memvalidasi perasaan anak sambil tetap mempertahankan keputusan yang sudah disepakati',
                            'pilihan_d'       => 'Membiarkan anak melakukan apa saja yang diinginkan saat itu',
                            'kunci_jawaban'   => 'c',
                            'urutan'          => 2,
                        ],
                    ],
                ],
            ],
            // MAT024 (Demokratis dengan Tendensi Longgar)
            [
                'judul'           => 'Konsekuensi Logis yang Konsisten',
                'kategori_target' => 'demokratis_tendensi_longgar',
                'tipe_konten'     => 'artikel',
                'url_video'       => null,
                'url_pdf'         => 'https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf',
                'ringkasan'       => 'Menerapkan konsekuensi yang berkaitan dengan perilaku, menghormati anak, dan membantu anak belajar.',
                'isi_artikel'     => 'TUJUAN MATERI
Menerapkan konsekuensi yang berkaitan dengan perilaku, menghormati anak, dan membantu anak belajar.

MENGAPA HAL INI PENTING
Kehangatan dan kedekatan tidak bertentangan dengan batasan. Anak membutuhkan aturan yang sederhana dan dapat diprediksi agar memahami apa yang diharapkan. Ketegasan yang sehat bukan membentak atau mempermalukan, melainkan menyampaikan batas dengan tenang dan menepatinya.

LANGKAH PRAKTIS
Gunakan tiga langkah: akui perasaan anak, nyatakan batas secara singkat, lalu berikan pilihan terbatas. Contoh: “Kamu masih ingin bermain. Waktu bermain sudah selesai. Kamu mau menyimpan balok sendiri atau bersama Ayah?”

LATIHAN UNTUK ORANG TUA
Pilih satu aturan yang sering berubah, tulis kalimat batasannya, tentukan konsekuensi yang berkaitan dengan perilaku, lalu terapkan secara konsisten. Sesuaikan tuntutan dengan usia, kemampuan, dan keselamatan anak.

REFLEKSI
Apa satu hal yang sudah berjalan baik? Apa satu respons kecil yang ingin diperbaiki pada kesempatan berikutnya? Ingat, sesuaikan strategi dengan usia dan kebutuhan perkembangan anak. Materi ini bersifat edukatif dan bukan pengganti konsultasi profesional bila keluarga menghadapi masalah perkembangan atau perilaku yang menetap.',
                'referensi'       => 'Sumber utama: American Academy of Pediatrics – HealthyChildren | Bahan bacaan pendukung PDF: https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf | Sumber: https://www.healthychildren.org/English/family-life/family-dynamics/communication-discipline/pages/Disciplining-Your-Child.aspx',
                'durasi_menit'    => 7,
                'quiz'            => [
                    'judul_quiz'        => 'Kuis: Konsekuensi Logis yang Konsisten',
                    'deskripsi'         => 'Evaluasi pemahaman materi: Konsekuensi Logis yang Konsisten.',
                    'batas_waktu_menit' => 10,
                    'min_skor_lulus'    => 70.00,
                    'pertanyaan'        => [
                        [
                            'teks_pertanyaan' => 'Apa kunci utama menerapkan "Konsekuensi Logis yang Konsisten" agar tetap hangat namun tidak menjadi permisif?',
                            'pilihan_a'       => 'Menyampaikan aturan secara lembut tetapi tetap konsisten menjalankan konsekuensinya',
                            'pilihan_b'       => 'Mengubah aturan setiap kali anak menangis atau menawar',
                            'pilihan_c'       => 'Membentak anak agar langsung mengerti batasan',
                            'pilihan_d'       => 'Menunda aturan hingga anak sudah remaja',
                            'kunci_jawaban'   => 'a',
                            'urutan'          => 1,
                        ],
                        [
                            'teks_pertanyaan' => 'Bagaimana respons yang tepat dalam "Konsekuensi Logis yang Konsisten" ketika anak menolak atau merengek terhadap aturan?',
                            'pilihan_a'       => 'Langsung membatalkan aturan agar suasana kembali tenang',
                            'pilihan_b'       => 'Membandingkan anak dengan anak lain yang lebih patuh',
                            'pilihan_c'       => 'Memvalidasi perasaan anak sambil tetap mempertahankan keputusan yang sudah disepakati',
                            'pilihan_d'       => 'Membiarkan anak melakukan apa saja yang diinginkan saat itu',
                            'kunci_jawaban'   => 'c',
                            'urutan'          => 2,
                        ],
                    ],
                ],
            ],
            // MAT025 (Demokratis dengan Tendensi Longgar)
            [
                'judul'           => 'Membangun Aturan Keluarga yang Jelas',
                'kategori_target' => 'demokratis_tendensi_longgar',
                'tipe_konten'     => 'artikel',
                'url_video'       => null,
                'url_pdf'         => 'https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf',
                'ringkasan'       => 'Menentukan sejumlah kecil aturan inti dengan bahasa positif dan sesuai usia anak.',
                'isi_artikel'     => 'TUJUAN MATERI
Menentukan sejumlah kecil aturan inti dengan bahasa positif dan sesuai usia anak.

MENGAPA HAL INI PENTING
Kehangatan dan kedekatan tidak bertentangan dengan batasan. Anak membutuhkan aturan yang sederhana dan dapat diprediksi agar memahami apa yang diharapkan. Ketegasan yang sehat bukan membentak atau mempermalukan, melainkan menyampaikan batas dengan tenang dan menepatinya.

LANGKAH PRAKTIS
Gunakan tiga langkah: akui perasaan anak, nyatakan batas secara singkat, lalu berikan pilihan terbatas. Contoh: “Kamu masih ingin bermain. Waktu bermain sudah selesai. Kamu mau menyimpan balok sendiri atau bersama Ayah?”

LATIHAN UNTUK ORANG TUA
Pilih satu aturan yang sering berubah, tulis kalimat batasannya, tentukan konsekuensi yang berkaitan dengan perilaku, lalu terapkan secara konsisten. Sesuaikan tuntutan dengan usia, kemampuan, dan keselamatan anak.

REFLEKSI
Apa satu hal yang sudah berjalan baik? Apa satu respons kecil yang ingin diperbaiki pada kesempatan berikutnya? Ingat, sesuaikan strategi dengan usia dan kebutuhan perkembangan anak. Materi ini bersifat edukatif dan bukan pengganti konsultasi profesional bila keluarga menghadapi masalah perkembangan atau perilaku yang menetap.',
                'referensi'       => 'Sumber utama: Positive Discipline | Bahan bacaan pendukung PDF: https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf | Sumber: https://www.positivediscipline.com/free-downloads/',
                'durasi_menit'    => 6,
                'quiz'            => [
                    'judul_quiz'        => 'Kuis: Membangun Aturan Keluarga yang Jelas',
                    'deskripsi'         => 'Evaluasi pemahaman materi: Membangun Aturan Keluarga yang Jelas.',
                    'batas_waktu_menit' => 10,
                    'min_skor_lulus'    => 70.00,
                    'pertanyaan'        => [
                        [
                            'teks_pertanyaan' => 'Apa kunci utama menerapkan "Membangun Aturan Keluarga yang Jelas" agar tetap hangat namun tidak menjadi permisif?',
                            'pilihan_a'       => 'Menyampaikan aturan secara lembut tetapi tetap konsisten menjalankan konsekuensinya',
                            'pilihan_b'       => 'Mengubah aturan setiap kali anak menangis atau menawar',
                            'pilihan_c'       => 'Membentak anak agar langsung mengerti batasan',
                            'pilihan_d'       => 'Menunda aturan hingga anak sudah remaja',
                            'kunci_jawaban'   => 'a',
                            'urutan'          => 1,
                        ],
                        [
                            'teks_pertanyaan' => 'Bagaimana respons yang tepat dalam "Membangun Aturan Keluarga yang Jelas" ketika anak menolak atau merengek terhadap aturan?',
                            'pilihan_a'       => 'Langsung membatalkan aturan agar suasana kembali tenang',
                            'pilihan_b'       => 'Membandingkan anak dengan anak lain yang lebih patuh',
                            'pilihan_c'       => 'Memvalidasi perasaan anak sambil tetap mempertahankan keputusan yang sudah disepakati',
                            'pilihan_d'       => 'Membiarkan anak melakukan apa saja yang diinginkan saat itu',
                            'kunci_jawaban'   => 'c',
                            'urutan'          => 2,
                        ],
                    ],
                ],
            ],
            // MAT026 (Demokratis dengan Tendensi Longgar)
            [
                'judul'           => 'Mengajarkan Anak Bertanggung Jawab',
                'kategori_target' => 'demokratis_tendensi_longgar',
                'tipe_konten'     => 'artikel',
                'url_video'       => null,
                'url_pdf'         => 'https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf',
                'ringkasan'       => 'Melibatkan anak dalam memperbaiki kesalahan dan menyelesaikan tanggung jawab sederhana.',
                'isi_artikel'     => 'TUJUAN MATERI
Melibatkan anak dalam memperbaiki kesalahan dan menyelesaikan tanggung jawab sederhana.

MENGAPA HAL INI PENTING
Kehangatan dan kedekatan tidak bertentangan dengan batasan. Anak membutuhkan aturan yang sederhana dan dapat diprediksi agar memahami apa yang diharapkan. Ketegasan yang sehat bukan membentak atau mempermalukan, melainkan menyampaikan batas dengan tenang dan menepatinya.

LANGKAH PRAKTIS
Gunakan tiga langkah: akui perasaan anak, nyatakan batas secara singkat, lalu berikan pilihan terbatas. Contoh: “Kamu masih ingin bermain. Waktu bermain sudah selesai. Kamu mau menyimpan balok sendiri atau bersama Ayah?”

LATIHAN UNTUK ORANG TUA
Pilih satu aturan yang sering berubah, tulis kalimat batasannya, tentukan konsekuensi yang berkaitan dengan perilaku, lalu terapkan secara konsisten. Sesuaikan tuntutan dengan usia, kemampuan, dan keselamatan anak.

REFLEKSI
Apa satu hal yang sudah berjalan baik? Apa satu respons kecil yang ingin diperbaiki pada kesempatan berikutnya? Ingat, sesuaikan strategi dengan usia dan kebutuhan perkembangan anak. Materi ini bersifat edukatif dan bukan pengganti konsultasi profesional bila keluarga menghadapi masalah perkembangan atau perilaku yang menetap.',
                'referensi'       => 'Sumber utama: UNICEF Parenting | Bahan bacaan pendukung PDF: https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf | Sumber: https://www.unicef.org/parenting/child-care/how-discipline-your-child-smart-and-healthy-way',
                'durasi_menit'    => 6,
                'quiz'            => [
                    'judul_quiz'        => 'Kuis: Mengajarkan Anak Bertanggung Jawab',
                    'deskripsi'         => 'Evaluasi pemahaman materi: Mengajarkan Anak Bertanggung Jawab.',
                    'batas_waktu_menit' => 10,
                    'min_skor_lulus'    => 70.00,
                    'pertanyaan'        => [
                        [
                            'teks_pertanyaan' => 'Apa kunci utama menerapkan "Mengajarkan Anak Bertanggung Jawab" agar tetap hangat namun tidak menjadi permisif?',
                            'pilihan_a'       => 'Menyampaikan aturan secara lembut tetapi tetap konsisten menjalankan konsekuensinya',
                            'pilihan_b'       => 'Mengubah aturan setiap kali anak menangis atau menawar',
                            'pilihan_c'       => 'Membentak anak agar langsung mengerti batasan',
                            'pilihan_d'       => 'Menunda aturan hingga anak sudah remaja',
                            'kunci_jawaban'   => 'a',
                            'urutan'          => 1,
                        ],
                        [
                            'teks_pertanyaan' => 'Bagaimana respons yang tepat dalam "Mengajarkan Anak Bertanggung Jawab" ketika anak menolak atau merengek terhadap aturan?',
                            'pilihan_a'       => 'Langsung membatalkan aturan agar suasana kembali tenang',
                            'pilihan_b'       => 'Membandingkan anak dengan anak lain yang lebih patuh',
                            'pilihan_c'       => 'Memvalidasi perasaan anak sambil tetap mempertahankan keputusan yang sudah disepakati',
                            'pilihan_d'       => 'Membiarkan anak melakukan apa saja yang diinginkan saat itu',
                            'kunci_jawaban'   => 'c',
                            'urutan'          => 2,
                        ],
                    ],
                ],
            ],
            // MAT027 (Demokratis dengan Tendensi Longgar)
            [
                'judul'           => 'Memberikan Pilihan Terbatas kepada Anak',
                'kategori_target' => 'demokratis_tendensi_longgar',
                'tipe_konten'     => 'artikel',
                'url_video'       => null,
                'url_pdf'         => 'https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf',
                'ringkasan'       => 'Memberi anak kesempatan memilih di antara pilihan yang sama-sama dapat diterima orang tua.',
                'isi_artikel'     => 'TUJUAN MATERI
Memberi anak kesempatan memilih di antara pilihan yang sama-sama dapat diterima orang tua.

MENGAPA HAL INI PENTING
Kehangatan dan kedekatan tidak bertentangan dengan batasan. Anak membutuhkan aturan yang sederhana dan dapat diprediksi agar memahami apa yang diharapkan. Ketegasan yang sehat bukan membentak atau mempermalukan, melainkan menyampaikan batas dengan tenang dan menepatinya.

LANGKAH PRAKTIS
Gunakan tiga langkah: akui perasaan anak, nyatakan batas secara singkat, lalu berikan pilihan terbatas. Contoh: “Kamu masih ingin bermain. Waktu bermain sudah selesai. Kamu mau menyimpan balok sendiri atau bersama Ayah?”

LATIHAN UNTUK ORANG TUA
Pilih satu aturan yang sering berubah, tulis kalimat batasannya, tentukan konsekuensi yang berkaitan dengan perilaku, lalu terapkan secara konsisten. Sesuaikan tuntutan dengan usia, kemampuan, dan keselamatan anak.

REFLEKSI
Apa satu hal yang sudah berjalan baik? Apa satu respons kecil yang ingin diperbaiki pada kesempatan berikutnya? Ingat, sesuaikan strategi dengan usia dan kebutuhan perkembangan anak. Materi ini bersifat edukatif dan bukan pengganti konsultasi profesional bila keluarga menghadapi masalah perkembangan atau perilaku yang menetap.',
                'referensi'       => 'Sumber utama: American Academy of Pediatrics – HealthyChildren | Bahan bacaan pendukung PDF: https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf | Sumber: https://www.healthychildren.org/English/family-life/family-dynamics/communication-discipline/pages/Disciplining-Your-Child.aspx',
                'durasi_menit'    => 5,
                'quiz'            => [
                    'judul_quiz'        => 'Kuis: Memberikan Pilihan Terbatas kepada Anak',
                    'deskripsi'         => 'Evaluasi pemahaman materi: Memberikan Pilihan Terbatas kepada Anak.',
                    'batas_waktu_menit' => 10,
                    'min_skor_lulus'    => 70.00,
                    'pertanyaan'        => [
                        [
                            'teks_pertanyaan' => 'Apa kunci utama menerapkan "Memberikan Pilihan Terbatas kepada Anak" agar tetap hangat namun tidak menjadi permisif?',
                            'pilihan_a'       => 'Menyampaikan aturan secara lembut tetapi tetap konsisten menjalankan konsekuensinya',
                            'pilihan_b'       => 'Mengubah aturan setiap kali anak menangis atau menawar',
                            'pilihan_c'       => 'Membentak anak agar langsung mengerti batasan',
                            'pilihan_d'       => 'Menunda aturan hingga anak sudah remaja',
                            'kunci_jawaban'   => 'a',
                            'urutan'          => 1,
                        ],
                        [
                            'teks_pertanyaan' => 'Bagaimana respons yang tepat dalam "Memberikan Pilihan Terbatas kepada Anak" ketika anak menolak atau merengek terhadap aturan?',
                            'pilihan_a'       => 'Langsung membatalkan aturan agar suasana kembali tenang',
                            'pilihan_b'       => 'Membandingkan anak dengan anak lain yang lebih patuh',
                            'pilihan_c'       => 'Memvalidasi perasaan anak sambil tetap mempertahankan keputusan yang sudah disepakati',
                            'pilihan_d'       => 'Membiarkan anak melakukan apa saja yang diinginkan saat itu',
                            'kunci_jawaban'   => 'c',
                            'urutan'          => 2,
                        ],
                    ],
                ],
            ],
            // MAT028 (Demokratis dengan Tendensi Longgar)
            [
                'judul'           => 'Mengurangi Perilaku Menawar Aturan',
                'kategori_target' => 'demokratis_tendensi_longgar',
                'tipe_konten'     => 'video',
                'url_video'       => 'https://www.youtube.com/watch?v=opUc2V0_Czw',
                'url_pdf'         => 'https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf',
                'ringkasan'       => 'Menggunakan arahan yang jelas dan konsisten untuk mengurangi tawar-menawar dalam rutinitas.',
                'isi_artikel'     => 'TUJUAN MATERI
Menggunakan arahan yang jelas dan konsisten untuk mengurangi tawar-menawar dalam rutinitas.

MENGAPA HAL INI PENTING
Kehangatan dan kedekatan tidak bertentangan dengan batasan. Anak membutuhkan aturan yang sederhana dan dapat diprediksi agar memahami apa yang diharapkan. Ketegasan yang sehat bukan membentak atau mempermalukan, melainkan menyampaikan batas dengan tenang dan menepatinya.

LANGKAH PRAKTIS
Gunakan tiga langkah: akui perasaan anak, nyatakan batas secara singkat, lalu berikan pilihan terbatas. Contoh: “Kamu masih ingin bermain. Waktu bermain sudah selesai. Kamu mau menyimpan balok sendiri atau bersama Ayah?”

LATIHAN UNTUK ORANG TUA
Pilih satu aturan yang sering berubah, tulis kalimat batasannya, tentukan konsekuensi yang berkaitan dengan perilaku, lalu terapkan secara konsisten. Sesuaikan tuntutan dengan usia, kemampuan, dan keselamatan anak.

REFLEKSI
Apa satu hal yang sudah berjalan baik? Apa satu respons kecil yang ingin diperbaiki pada kesempatan berikutnya? Ingat, sesuaikan strategi dengan usia dan kebutuhan perkembangan anak. Materi ini bersifat edukatif dan bukan pengganti konsultasi profesional bila keluarga menghadapi masalah perkembangan atau perilaku yang menetap.',
                'referensi'       => 'Sumber utama: CDC | Bahan bacaan pendukung PDF: https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf | Sumber: https://www.cdc.gov/parenting-toddlers/about/',
                'durasi_menit'    => 4,
                'quiz'            => [
                    'judul_quiz'        => 'Kuis: Mengurangi Perilaku Menawar Aturan',
                    'deskripsi'         => 'Evaluasi pemahaman materi: Mengurangi Perilaku Menawar Aturan.',
                    'batas_waktu_menit' => 10,
                    'min_skor_lulus'    => 70.00,
                    'pertanyaan'        => [
                        [
                            'teks_pertanyaan' => 'Apa kunci utama menerapkan "Mengurangi Perilaku Menawar Aturan" agar tetap hangat namun tidak menjadi permisif?',
                            'pilihan_a'       => 'Menyampaikan aturan secara lembut tetapi tetap konsisten menjalankan konsekuensinya',
                            'pilihan_b'       => 'Mengubah aturan setiap kali anak menangis atau menawar',
                            'pilihan_c'       => 'Membentak anak agar langsung mengerti batasan',
                            'pilihan_d'       => 'Menunda aturan hingga anak sudah remaja',
                            'kunci_jawaban'   => 'a',
                            'urutan'          => 1,
                        ],
                        [
                            'teks_pertanyaan' => 'Bagaimana respons yang tepat dalam "Mengurangi Perilaku Menawar Aturan" ketika anak menolak atau merengek terhadap aturan?',
                            'pilihan_a'       => 'Langsung membatalkan aturan agar suasana kembali tenang',
                            'pilihan_b'       => 'Membandingkan anak dengan anak lain yang lebih patuh',
                            'pilihan_c'       => 'Memvalidasi perasaan anak sambil tetap mempertahankan keputusan yang sudah disepakati',
                            'pilihan_d'       => 'Membiarkan anak melakukan apa saja yang diinginkan saat itu',
                            'kunci_jawaban'   => 'c',
                            'urutan'          => 2,
                        ],
                    ],
                ],
            ],
            // MAT029 (Demokratis dengan Tendensi Longgar)
            [
                'judul'           => 'Membangun Rutinitas Harian Anak',
                'kategori_target' => 'demokratis_tendensi_longgar',
                'tipe_konten'     => 'artikel',
                'url_video'       => null,
                'url_pdf'         => 'https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf',
                'ringkasan'       => 'Membentuk urutan kegiatan harian yang dapat diprediksi untuk membantu anak memahami harapan.',
                'isi_artikel'     => 'TUJUAN MATERI
Membentuk urutan kegiatan harian yang dapat diprediksi untuk membantu anak memahami harapan.

MENGAPA HAL INI PENTING
Kehangatan dan kedekatan tidak bertentangan dengan batasan. Anak membutuhkan aturan yang sederhana dan dapat diprediksi agar memahami apa yang diharapkan. Ketegasan yang sehat bukan membentak atau mempermalukan, melainkan menyampaikan batas dengan tenang dan menepatinya.

LANGKAH PRAKTIS
Gunakan tiga langkah: akui perasaan anak, nyatakan batas secara singkat, lalu berikan pilihan terbatas. Contoh: “Kamu masih ingin bermain. Waktu bermain sudah selesai. Kamu mau menyimpan balok sendiri atau bersama Ayah?”

LATIHAN UNTUK ORANG TUA
Pilih satu aturan yang sering berubah, tulis kalimat batasannya, tentukan konsekuensi yang berkaitan dengan perilaku, lalu terapkan secara konsisten. Sesuaikan tuntutan dengan usia, kemampuan, dan keselamatan anak.

REFLEKSI
Apa satu hal yang sudah berjalan baik? Apa satu respons kecil yang ingin diperbaiki pada kesempatan berikutnya? Ingat, sesuaikan strategi dengan usia dan kebutuhan perkembangan anak. Materi ini bersifat edukatif dan bukan pengganti konsultasi profesional bila keluarga menghadapi masalah perkembangan atau perilaku yang menetap.',
                'referensi'       => 'Sumber utama: Positive Discipline | Bahan bacaan pendukung PDF: https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf | Sumber: https://www.positivediscipline.com/resources/',
                'durasi_menit'    => 6,
                'quiz'            => [
                    'judul_quiz'        => 'Kuis: Membangun Rutinitas Harian Anak',
                    'deskripsi'         => 'Evaluasi pemahaman materi: Membangun Rutinitas Harian Anak.',
                    'batas_waktu_menit' => 10,
                    'min_skor_lulus'    => 70.00,
                    'pertanyaan'        => [
                        [
                            'teks_pertanyaan' => 'Apa kunci utama menerapkan "Membangun Rutinitas Harian Anak" agar tetap hangat namun tidak menjadi permisif?',
                            'pilihan_a'       => 'Menyampaikan aturan secara lembut tetapi tetap konsisten menjalankan konsekuensinya',
                            'pilihan_b'       => 'Mengubah aturan setiap kali anak menangis atau menawar',
                            'pilihan_c'       => 'Membentak anak agar langsung mengerti batasan',
                            'pilihan_d'       => 'Menunda aturan hingga anak sudah remaja',
                            'kunci_jawaban'   => 'a',
                            'urutan'          => 1,
                        ],
                        [
                            'teks_pertanyaan' => 'Bagaimana respons yang tepat dalam "Membangun Rutinitas Harian Anak" ketika anak menolak atau merengek terhadap aturan?',
                            'pilihan_a'       => 'Langsung membatalkan aturan agar suasana kembali tenang',
                            'pilihan_b'       => 'Membandingkan anak dengan anak lain yang lebih patuh',
                            'pilihan_c'       => 'Memvalidasi perasaan anak sambil tetap mempertahankan keputusan yang sudah disepakati',
                            'pilihan_d'       => 'Membiarkan anak melakukan apa saja yang diinginkan saat itu',
                            'kunci_jawaban'   => 'c',
                            'urutan'          => 2,
                        ],
                    ],
                ],
            ],
            // MAT030 (Demokratis dengan Tendensi Longgar)
            [
                'judul'           => 'Menghadapi Rengekan Tanpa Mengubah Keputusan',
                'kategori_target' => 'demokratis_tendensi_longgar',
                'tipe_konten'     => 'artikel',
                'url_video'       => null,
                'url_pdf'         => 'https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf',
                'ringkasan'       => 'Mengakui perasaan anak sambil mempertahankan batasan dengan tenang dan konsisten.',
                'isi_artikel'     => 'TUJUAN MATERI
Mengakui perasaan anak sambil mempertahankan batasan dengan tenang dan konsisten.

MENGAPA HAL INI PENTING
Kehangatan dan kedekatan tidak bertentangan dengan batasan. Anak membutuhkan aturan yang sederhana dan dapat diprediksi agar memahami apa yang diharapkan. Ketegasan yang sehat bukan membentak atau mempermalukan, melainkan menyampaikan batas dengan tenang dan menepatinya.

LANGKAH PRAKTIS
Gunakan tiga langkah: akui perasaan anak, nyatakan batas secara singkat, lalu berikan pilihan terbatas. Contoh: “Kamu masih ingin bermain. Waktu bermain sudah selesai. Kamu mau menyimpan balok sendiri atau bersama Ayah?”

LATIHAN UNTUK ORANG TUA
Pilih satu aturan yang sering berubah, tulis kalimat batasannya, tentukan konsekuensi yang berkaitan dengan perilaku, lalu terapkan secara konsisten. Sesuaikan tuntutan dengan usia, kemampuan, dan keselamatan anak.

REFLEKSI
Apa satu hal yang sudah berjalan baik? Apa satu respons kecil yang ingin diperbaiki pada kesempatan berikutnya? Ingat, sesuaikan strategi dengan usia dan kebutuhan perkembangan anak. Materi ini bersifat edukatif dan bukan pengganti konsultasi profesional bila keluarga menghadapi masalah perkembangan atau perilaku yang menetap.',
                'referensi'       => 'Sumber utama: UNICEF Parenting | Bahan bacaan pendukung PDF: https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf | Sumber: https://www.unicef.org/parenting/child-care/lets-talk-parenting',
                'durasi_menit'    => 6,
                'quiz'            => [
                    'judul_quiz'        => 'Kuis: Menghadapi Rengekan Tanpa Mengubah Keputusan',
                    'deskripsi'         => 'Evaluasi pemahaman materi: Menghadapi Rengekan Tanpa Mengubah Keputusan.',
                    'batas_waktu_menit' => 10,
                    'min_skor_lulus'    => 70.00,
                    'pertanyaan'        => [
                        [
                            'teks_pertanyaan' => 'Apa kunci utama menerapkan "Menghadapi Rengekan Tanpa Mengubah Keputusan" agar tetap hangat namun tidak menjadi permisif?',
                            'pilihan_a'       => 'Menyampaikan aturan secara lembut tetapi tetap konsisten menjalankan konsekuensinya',
                            'pilihan_b'       => 'Mengubah aturan setiap kali anak menangis atau menawar',
                            'pilihan_c'       => 'Membentak anak agar langsung mengerti batasan',
                            'pilihan_d'       => 'Menunda aturan hingga anak sudah remaja',
                            'kunci_jawaban'   => 'a',
                            'urutan'          => 1,
                        ],
                        [
                            'teks_pertanyaan' => 'Bagaimana respons yang tepat dalam "Menghadapi Rengekan Tanpa Mengubah Keputusan" ketika anak menolak atau merengek terhadap aturan?',
                            'pilihan_a'       => 'Langsung membatalkan aturan agar suasana kembali tenang',
                            'pilihan_b'       => 'Membandingkan anak dengan anak lain yang lebih patuh',
                            'pilihan_c'       => 'Memvalidasi perasaan anak sambil tetap mempertahankan keputusan yang sudah disepakati',
                            'pilihan_d'       => 'Membiarkan anak melakukan apa saja yang diinginkan saat itu',
                            'kunci_jawaban'   => 'c',
                            'urutan'          => 2,
                        ],
                    ],
                ],
            ],
            // MAT031 (Otoriter ke Demokratis)
            [
                'judul'           => 'Dari Perintah ke Percakapan: Langkah Pertama',
                'kategori_target' => 'otoriter_ke_demokratis',
                'tipe_konten'     => 'artikel',
                'url_video'       => null,
                'url_pdf'         => 'https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf',
                'ringkasan'       => 'Menamai perasaan anak sebelum memberikan arahan agar anak merasa didengar.',
                'isi_artikel'     => 'TUJUAN MATERI
Menamai perasaan anak sebelum memberikan arahan agar anak merasa didengar.

MENGAPA HAL INI PENTING
Anak tetap membutuhkan arahan dan batasan, tetapi kepatuhan yang dibangun melalui rasa takut tidak sama dengan pemahaman. Mengubah pola komunikasi dapat dimulai dari langkah kecil: dengarkan, akui perasaan, jelaskan alasan aturan, lalu ajak anak mencari solusi yang sesuai.

LANGKAH PRAKTIS
Turunkan posisi tubuh agar sejajar dengan anak. Dengarkan tanpa memotong, ulangi inti yang disampaikan anak, kemudian berikan instruksi positif. Misalnya, alih-alih “Jangan berantakan”, katakan “Letakkan mainan di kotak setelah selesai.”

LATIHAN UNTUK ORANG TUA
Pilih satu rutinitas harian, misalnya waktu mandi atau tidur. Selama seminggu, ganti satu perintah keras dengan percakapan singkat yang memuat pengakuan perasaan, alasan aturan, dan arahan yang jelas.

REFLEKSI
Apa satu hal yang sudah berjalan baik? Apa satu respons kecil yang ingin diperbaiki pada kesempatan berikutnya? Ingat, sesuaikan strategi dengan usia dan kebutuhan perkembangan anak. Materi ini bersifat edukatif dan bukan pengganti konsultasi profesional bila keluarga menghadapi masalah perkembangan atau perilaku yang menetap.',
                'referensi'       => 'Sumber utama: American Academy of Pediatrics – HealthyChildren | Bahan bacaan pendukung PDF: https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf | Sumber: https://www.healthychildren.org/English/family-life/family-dynamics/communication-discipline/Pages/Communication-Dos-and-Donts.aspx',
                'durasi_menit'    => 6,
                'quiz'            => [
                    'judul_quiz'        => 'Kuis: Dari Perintah ke Percakapan: Langkah Pertama',
                    'deskripsi'         => 'Evaluasi pemahaman materi: Dari Perintah ke Percakapan: Langkah Pertama.',
                    'batas_waktu_menit' => 10,
                    'min_skor_lulus'    => 70.00,
                    'pertanyaan'        => [
                        [
                            'teks_pertanyaan' => 'Perubahan sikap utama yang diharapkan dari materi "Dari Perintah ke Percakapan: Langkah Pertama" adalah...',
                            'pilihan_a'       => 'Mengganti dialog dua arah dengan perintah satu arah yang tegas',
                            'pilihan_b'       => 'Beralih dari kontrol dan hukuman menuju komunikasi empatik dan solusi bersama',
                            'pilihan_c'       => 'Menghapus seluruh aturan rumah agar anak tidak merasa tertekan',
                            'pilihan_d'       => 'Mengurangi interaksi hangat supaya orang tua tetap disegani',
                            'kunci_jawaban'   => 'b',
                            'urutan'          => 1,
                        ],
                        [
                            'teks_pertanyaan' => 'Mengapa pendekatan pada "Dari Perintah ke Percakapan: Langkah Pertama" lebih mendukung perkembangan emosi anak dibanding hukuman?',
                            'pilihan_a'       => 'Karena hukuman selalu efektif untuk membangun tanggung jawab jangka panjang',
                            'pilihan_b'       => 'Karena anak tidak memerlukan aturan sama sekali',
                            'pilihan_c'       => 'Karena penjelasan dan konsekuensi logis melatih anak memahami alasan di balik perilaku baik',
                            'pilihan_d'       => 'Karena anak akan lebih cepat diam karena rasa takut',
                            'kunci_jawaban'   => 'c',
                            'urutan'          => 2,
                        ],
                    ],
                ],
            ],
            // MAT032 (Otoriter ke Demokratis)
            [
                'judul'           => 'Mengganti Hukuman dengan Konsekuensi dan Solusi',
                'kategori_target' => 'otoriter_ke_demokratis',
                'tipe_konten'     => 'artikel',
                'url_video'       => null,
                'url_pdf'         => 'https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf',
                'ringkasan'       => 'Menggunakan konsekuensi logis, mengajak anak mencari solusi, dan memperkuat perilaku baik.',
                'isi_artikel'     => 'TUJUAN MATERI
Menggunakan konsekuensi logis, mengajak anak mencari solusi, dan memperkuat perilaku baik.

MENGAPA HAL INI PENTING
Anak tetap membutuhkan arahan dan batasan, tetapi kepatuhan yang dibangun melalui rasa takut tidak sama dengan pemahaman. Mengubah pola komunikasi dapat dimulai dari langkah kecil: dengarkan, akui perasaan, jelaskan alasan aturan, lalu ajak anak mencari solusi yang sesuai.

LANGKAH PRAKTIS
Turunkan posisi tubuh agar sejajar dengan anak. Dengarkan tanpa memotong, ulangi inti yang disampaikan anak, kemudian berikan instruksi positif. Misalnya, alih-alih “Jangan berantakan”, katakan “Letakkan mainan di kotak setelah selesai.”

LATIHAN UNTUK ORANG TUA
Pilih satu rutinitas harian, misalnya waktu mandi atau tidur. Selama seminggu, ganti satu perintah keras dengan percakapan singkat yang memuat pengakuan perasaan, alasan aturan, dan arahan yang jelas.

REFLEKSI
Apa satu hal yang sudah berjalan baik? Apa satu respons kecil yang ingin diperbaiki pada kesempatan berikutnya? Ingat, sesuaikan strategi dengan usia dan kebutuhan perkembangan anak. Materi ini bersifat edukatif dan bukan pengganti konsultasi profesional bila keluarga menghadapi masalah perkembangan atau perilaku yang menetap.',
                'referensi'       => 'Sumber utama: American Academy of Pediatrics | Bahan bacaan pendukung PDF: https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf | Sumber: https://doi.org/10.1542/peds.2018-3112',
                'durasi_menit'    => 8,
                'quiz'            => [
                    'judul_quiz'        => 'Kuis: Mengganti Hukuman dengan Konsekuensi dan Solusi',
                    'deskripsi'         => 'Evaluasi pemahaman materi: Mengganti Hukuman dengan Konsekuensi dan Solusi.',
                    'batas_waktu_menit' => 10,
                    'min_skor_lulus'    => 70.00,
                    'pertanyaan'        => [
                        [
                            'teks_pertanyaan' => 'Perubahan sikap utama yang diharapkan dari materi "Mengganti Hukuman dengan Konsekuensi dan Solusi" adalah...',
                            'pilihan_a'       => 'Mengganti dialog dua arah dengan perintah satu arah yang tegas',
                            'pilihan_b'       => 'Beralih dari kontrol dan hukuman menuju komunikasi empatik dan solusi bersama',
                            'pilihan_c'       => 'Menghapus seluruh aturan rumah agar anak tidak merasa tertekan',
                            'pilihan_d'       => 'Mengurangi interaksi hangat supaya orang tua tetap disegani',
                            'kunci_jawaban'   => 'b',
                            'urutan'          => 1,
                        ],
                        [
                            'teks_pertanyaan' => 'Mengapa pendekatan pada "Mengganti Hukuman dengan Konsekuensi dan Solusi" lebih mendukung perkembangan emosi anak dibanding hukuman?',
                            'pilihan_a'       => 'Karena hukuman selalu efektif untuk membangun tanggung jawab jangka panjang',
                            'pilihan_b'       => 'Karena anak tidak memerlukan aturan sama sekali',
                            'pilihan_c'       => 'Karena penjelasan dan konsekuensi logis melatih anak memahami alasan di balik perilaku baik',
                            'pilihan_d'       => 'Karena anak akan lebih cepat diam karena rasa takut',
                            'kunci_jawaban'   => 'c',
                            'urutan'          => 2,
                        ],
                    ],
                ],
            ],
            // MAT033 (Otoriter ke Demokratis)
            [
                'judul'           => 'Mengapa Interaksi Hangat Membentuk Otak Anak',
                'kategori_target' => 'otoriter_ke_demokratis',
                'tipe_konten'     => 'video',
                'url_video'       => 'https://www.youtube.com/watch?v=m_5u8-QSh6A',
                'url_pdf'         => 'https://developingchild.harvard.edu/wp-content/uploads/2026/11/Serve-Return-At-A-Glance-print.pdf',
                'ringkasan'       => 'Memahami konsep serve and return dan pentingnya respons timbal balik dalam perkembangan anak.',
                'isi_artikel'     => 'TUJUAN MATERI
Memahami konsep serve and return dan pentingnya respons timbal balik dalam perkembangan anak.

MENGAPA HAL INI PENTING
Anak tetap membutuhkan arahan dan batasan, tetapi kepatuhan yang dibangun melalui rasa takut tidak sama dengan pemahaman. Mengubah pola komunikasi dapat dimulai dari langkah kecil: dengarkan, akui perasaan, jelaskan alasan aturan, lalu ajak anak mencari solusi yang sesuai.

LANGKAH PRAKTIS
Turunkan posisi tubuh agar sejajar dengan anak. Dengarkan tanpa memotong, ulangi inti yang disampaikan anak, kemudian berikan instruksi positif. Misalnya, alih-alih “Jangan berantakan”, katakan “Letakkan mainan di kotak setelah selesai.”

LATIHAN UNTUK ORANG TUA
Pilih satu rutinitas harian, misalnya waktu mandi atau tidur. Selama seminggu, ganti satu perintah keras dengan percakapan singkat yang memuat pengakuan perasaan, alasan aturan, dan arahan yang jelas.

REFLEKSI
Apa satu hal yang sudah berjalan baik? Apa satu respons kecil yang ingin diperbaiki pada kesempatan berikutnya? Ingat, sesuaikan strategi dengan usia dan kebutuhan perkembangan anak. Materi ini bersifat edukatif dan bukan pengganti konsultasi profesional bila keluarga menghadapi masalah perkembangan atau perilaku yang menetap.',
                'referensi'       => 'Sumber utama: Harvard Center on the Developing Child | Bahan bacaan pendukung PDF: https://developingchild.harvard.edu/wp-content/uploads/2026/11/Serve-Return-At-A-Glance-print.pdf | Sumber: https://developingchild.harvard.edu/resources/videos/serve-return-interaction-shapes-brain-circuitry/',
                'durasi_menit'    => 2,
                'quiz'            => [
                    'judul_quiz'        => 'Kuis: Mengapa Interaksi Hangat Membentuk Otak Anak',
                    'deskripsi'         => 'Evaluasi pemahaman materi: Mengapa Interaksi Hangat Membentuk Otak Anak.',
                    'batas_waktu_menit' => 10,
                    'min_skor_lulus'    => 70.00,
                    'pertanyaan'        => [
                        [
                            'teks_pertanyaan' => 'Perubahan sikap utama yang diharapkan dari materi "Mengapa Interaksi Hangat Membentuk Otak Anak" adalah...',
                            'pilihan_a'       => 'Mengganti dialog dua arah dengan perintah satu arah yang tegas',
                            'pilihan_b'       => 'Beralih dari kontrol dan hukuman menuju komunikasi empatik dan solusi bersama',
                            'pilihan_c'       => 'Menghapus seluruh aturan rumah agar anak tidak merasa tertekan',
                            'pilihan_d'       => 'Mengurangi interaksi hangat supaya orang tua tetap disegani',
                            'kunci_jawaban'   => 'b',
                            'urutan'          => 1,
                        ],
                        [
                            'teks_pertanyaan' => 'Mengapa pendekatan pada "Mengapa Interaksi Hangat Membentuk Otak Anak" lebih mendukung perkembangan emosi anak dibanding hukuman?',
                            'pilihan_a'       => 'Karena hukuman selalu efektif untuk membangun tanggung jawab jangka panjang',
                            'pilihan_b'       => 'Karena anak tidak memerlukan aturan sama sekali',
                            'pilihan_c'       => 'Karena penjelasan dan konsekuensi logis melatih anak memahami alasan di balik perilaku baik',
                            'pilihan_d'       => 'Karena anak akan lebih cepat diam karena rasa takut',
                            'kunci_jawaban'   => 'c',
                            'urutan'          => 2,
                        ],
                    ],
                ],
            ],
            // MAT034 (Otoriter ke Demokratis)
            [
                'judul'           => 'Aturan yang Dijelaskan, Bukan Dipaksakan',
                'kategori_target' => 'otoriter_ke_demokratis',
                'tipe_konten'     => 'artikel',
                'url_video'       => null,
                'url_pdf'         => 'https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf',
                'ringkasan'       => 'Membatasi aturan inti, menjelaskan alasan, dan memberi ruang anak bertanya.',
                'isi_artikel'     => 'TUJUAN MATERI
Membatasi aturan inti, menjelaskan alasan, dan memberi ruang anak bertanya.

MENGAPA HAL INI PENTING
Anak tetap membutuhkan arahan dan batasan, tetapi kepatuhan yang dibangun melalui rasa takut tidak sama dengan pemahaman. Mengubah pola komunikasi dapat dimulai dari langkah kecil: dengarkan, akui perasaan, jelaskan alasan aturan, lalu ajak anak mencari solusi yang sesuai.

LANGKAH PRAKTIS
Turunkan posisi tubuh agar sejajar dengan anak. Dengarkan tanpa memotong, ulangi inti yang disampaikan anak, kemudian berikan instruksi positif. Misalnya, alih-alih “Jangan berantakan”, katakan “Letakkan mainan di kotak setelah selesai.”

LATIHAN UNTUK ORANG TUA
Pilih satu rutinitas harian, misalnya waktu mandi atau tidur. Selama seminggu, ganti satu perintah keras dengan percakapan singkat yang memuat pengakuan perasaan, alasan aturan, dan arahan yang jelas.

REFLEKSI
Apa satu hal yang sudah berjalan baik? Apa satu respons kecil yang ingin diperbaiki pada kesempatan berikutnya? Ingat, sesuaikan strategi dengan usia dan kebutuhan perkembangan anak. Materi ini bersifat edukatif dan bukan pengganti konsultasi profesional bila keluarga menghadapi masalah perkembangan atau perilaku yang menetap.',
                'referensi'       => 'Sumber utama: UNICEF | Bahan bacaan pendukung PDF: https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf | Sumber: https://www.unicef.org/asia-pacific/place-for-parents/positive-parenting',
                'durasi_menit'    => 6,
                'quiz'            => [
                    'judul_quiz'        => 'Kuis: Aturan yang Dijelaskan, Bukan Dipaksakan',
                    'deskripsi'         => 'Evaluasi pemahaman materi: Aturan yang Dijelaskan, Bukan Dipaksakan.',
                    'batas_waktu_menit' => 10,
                    'min_skor_lulus'    => 70.00,
                    'pertanyaan'        => [
                        [
                            'teks_pertanyaan' => 'Perubahan sikap utama yang diharapkan dari materi "Aturan yang Dijelaskan, Bukan Dipaksakan" adalah...',
                            'pilihan_a'       => 'Mengganti dialog dua arah dengan perintah satu arah yang tegas',
                            'pilihan_b'       => 'Beralih dari kontrol dan hukuman menuju komunikasi empatik dan solusi bersama',
                            'pilihan_c'       => 'Menghapus seluruh aturan rumah agar anak tidak merasa tertekan',
                            'pilihan_d'       => 'Mengurangi interaksi hangat supaya orang tua tetap disegani',
                            'kunci_jawaban'   => 'b',
                            'urutan'          => 1,
                        ],
                        [
                            'teks_pertanyaan' => 'Mengapa pendekatan pada "Aturan yang Dijelaskan, Bukan Dipaksakan" lebih mendukung perkembangan emosi anak dibanding hukuman?',
                            'pilihan_a'       => 'Karena hukuman selalu efektif untuk membangun tanggung jawab jangka panjang',
                            'pilihan_b'       => 'Karena anak tidak memerlukan aturan sama sekali',
                            'pilihan_c'       => 'Karena penjelasan dan konsekuensi logis melatih anak memahami alasan di balik perilaku baik',
                            'pilihan_d'       => 'Karena anak akan lebih cepat diam karena rasa takut',
                            'kunci_jawaban'   => 'c',
                            'urutan'          => 2,
                        ],
                    ],
                ],
            ],
            // MAT035 (Otoriter ke Demokratis)
            [
                'judul'           => 'Memahami Dampak Hukuman Fisik pada Anak',
                'kategori_target' => 'otoriter_ke_demokratis',
                'tipe_konten'     => 'artikel',
                'url_video'       => null,
                'url_pdf'         => 'https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf',
                'ringkasan'       => 'Mengenali risiko hukuman fisik dan pendekatan disiplin tanpa kekerasan.',
                'isi_artikel'     => 'TUJUAN MATERI
Mengenali risiko hukuman fisik dan pendekatan disiplin tanpa kekerasan.

MENGAPA HAL INI PENTING
Anak tetap membutuhkan arahan dan batasan, tetapi kepatuhan yang dibangun melalui rasa takut tidak sama dengan pemahaman. Mengubah pola komunikasi dapat dimulai dari langkah kecil: dengarkan, akui perasaan, jelaskan alasan aturan, lalu ajak anak mencari solusi yang sesuai.

LANGKAH PRAKTIS
Turunkan posisi tubuh agar sejajar dengan anak. Dengarkan tanpa memotong, ulangi inti yang disampaikan anak, kemudian berikan instruksi positif. Misalnya, alih-alih “Jangan berantakan”, katakan “Letakkan mainan di kotak setelah selesai.”

LATIHAN UNTUK ORANG TUA
Pilih satu rutinitas harian, misalnya waktu mandi atau tidur. Selama seminggu, ganti satu perintah keras dengan percakapan singkat yang memuat pengakuan perasaan, alasan aturan, dan arahan yang jelas.

REFLEKSI
Apa satu hal yang sudah berjalan baik? Apa satu respons kecil yang ingin diperbaiki pada kesempatan berikutnya? Ingat, sesuaikan strategi dengan usia dan kebutuhan perkembangan anak. Materi ini bersifat edukatif dan bukan pengganti konsultasi profesional bila keluarga menghadapi masalah perkembangan atau perilaku yang menetap.',
                'referensi'       => 'Sumber utama: World Health Organization | Bahan bacaan pendukung PDF: https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf | Sumber: https://www.who.int/publications/b/58002',
                'durasi_menit'    => 8,
                'quiz'            => [
                    'judul_quiz'        => 'Kuis: Memahami Dampak Hukuman Fisik pada Anak',
                    'deskripsi'         => 'Evaluasi pemahaman materi: Memahami Dampak Hukuman Fisik pada Anak.',
                    'batas_waktu_menit' => 10,
                    'min_skor_lulus'    => 70.00,
                    'pertanyaan'        => [
                        [
                            'teks_pertanyaan' => 'Perubahan sikap utama yang diharapkan dari materi "Memahami Dampak Hukuman Fisik pada Anak" adalah...',
                            'pilihan_a'       => 'Mengganti dialog dua arah dengan perintah satu arah yang tegas',
                            'pilihan_b'       => 'Beralih dari kontrol dan hukuman menuju komunikasi empatik dan solusi bersama',
                            'pilihan_c'       => 'Menghapus seluruh aturan rumah agar anak tidak merasa tertekan',
                            'pilihan_d'       => 'Mengurangi interaksi hangat supaya orang tua tetap disegani',
                            'kunci_jawaban'   => 'b',
                            'urutan'          => 1,
                        ],
                        [
                            'teks_pertanyaan' => 'Mengapa pendekatan pada "Memahami Dampak Hukuman Fisik pada Anak" lebih mendukung perkembangan emosi anak dibanding hukuman?',
                            'pilihan_a'       => 'Karena hukuman selalu efektif untuk membangun tanggung jawab jangka panjang',
                            'pilihan_b'       => 'Karena anak tidak memerlukan aturan sama sekali',
                            'pilihan_c'       => 'Karena penjelasan dan konsekuensi logis melatih anak memahami alasan di balik perilaku baik',
                            'pilihan_d'       => 'Karena anak akan lebih cepat diam karena rasa takut',
                            'kunci_jawaban'   => 'c',
                            'urutan'          => 2,
                        ],
                    ],
                ],
            ],
            // MAT036 (Otoriter ke Demokratis)
            [
                'judul'           => 'Mengembangkan Empati dalam Pengasuhan',
                'kategori_target' => 'otoriter_ke_demokratis',
                'tipe_konten'     => 'artikel',
                'url_video'       => null,
                'url_pdf'         => 'https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf',
                'ringkasan'       => 'Melihat situasi dari sudut pandang anak dan merespons kebutuhan emosionalnya.',
                'isi_artikel'     => 'TUJUAN MATERI
Melihat situasi dari sudut pandang anak dan merespons kebutuhan emosionalnya.

MENGAPA HAL INI PENTING
Anak tetap membutuhkan arahan dan batasan, tetapi kepatuhan yang dibangun melalui rasa takut tidak sama dengan pemahaman. Mengubah pola komunikasi dapat dimulai dari langkah kecil: dengarkan, akui perasaan, jelaskan alasan aturan, lalu ajak anak mencari solusi yang sesuai.

LANGKAH PRAKTIS
Turunkan posisi tubuh agar sejajar dengan anak. Dengarkan tanpa memotong, ulangi inti yang disampaikan anak, kemudian berikan instruksi positif. Misalnya, alih-alih “Jangan berantakan”, katakan “Letakkan mainan di kotak setelah selesai.”

LATIHAN UNTUK ORANG TUA
Pilih satu rutinitas harian, misalnya waktu mandi atau tidur. Selama seminggu, ganti satu perintah keras dengan percakapan singkat yang memuat pengakuan perasaan, alasan aturan, dan arahan yang jelas.

REFLEKSI
Apa satu hal yang sudah berjalan baik? Apa satu respons kecil yang ingin diperbaiki pada kesempatan berikutnya? Ingat, sesuaikan strategi dengan usia dan kebutuhan perkembangan anak. Materi ini bersifat edukatif dan bukan pengganti konsultasi profesional bila keluarga menghadapi masalah perkembangan atau perilaku yang menetap.',
                'referensi'       => 'Sumber utama: UNICEF Parenting | Bahan bacaan pendukung PDF: https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf | Sumber: https://www.unicef.org/parenting-village',
                'durasi_menit'    => 6,
                'quiz'            => [
                    'judul_quiz'        => 'Kuis: Mengembangkan Empati dalam Pengasuhan',
                    'deskripsi'         => 'Evaluasi pemahaman materi: Mengembangkan Empati dalam Pengasuhan.',
                    'batas_waktu_menit' => 10,
                    'min_skor_lulus'    => 70.00,
                    'pertanyaan'        => [
                        [
                            'teks_pertanyaan' => 'Perubahan sikap utama yang diharapkan dari materi "Mengembangkan Empati dalam Pengasuhan" adalah...',
                            'pilihan_a'       => 'Mengganti dialog dua arah dengan perintah satu arah yang tegas',
                            'pilihan_b'       => 'Beralih dari kontrol dan hukuman menuju komunikasi empatik dan solusi bersama',
                            'pilihan_c'       => 'Menghapus seluruh aturan rumah agar anak tidak merasa tertekan',
                            'pilihan_d'       => 'Mengurangi interaksi hangat supaya orang tua tetap disegani',
                            'kunci_jawaban'   => 'b',
                            'urutan'          => 1,
                        ],
                        [
                            'teks_pertanyaan' => 'Mengapa pendekatan pada "Mengembangkan Empati dalam Pengasuhan" lebih mendukung perkembangan emosi anak dibanding hukuman?',
                            'pilihan_a'       => 'Karena hukuman selalu efektif untuk membangun tanggung jawab jangka panjang',
                            'pilihan_b'       => 'Karena anak tidak memerlukan aturan sama sekali',
                            'pilihan_c'       => 'Karena penjelasan dan konsekuensi logis melatih anak memahami alasan di balik perilaku baik',
                            'pilihan_d'       => 'Karena anak akan lebih cepat diam karena rasa takut',
                            'kunci_jawaban'   => 'c',
                            'urutan'          => 2,
                        ],
                    ],
                ],
            ],
            // MAT037 (Otoriter ke Demokratis)
            [
                'judul'           => 'Mendengarkan Anak Tanpa Menghakimi',
                'kategori_target' => 'otoriter_ke_demokratis',
                'tipe_konten'     => 'artikel',
                'url_video'       => null,
                'url_pdf'         => 'https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf',
                'ringkasan'       => 'Memberikan perhatian, mengajukan pertanyaan terbuka, dan menghindari respons yang meremehkan.',
                'isi_artikel'     => 'TUJUAN MATERI
Memberikan perhatian, mengajukan pertanyaan terbuka, dan menghindari respons yang meremehkan.

MENGAPA HAL INI PENTING
Anak tetap membutuhkan arahan dan batasan, tetapi kepatuhan yang dibangun melalui rasa takut tidak sama dengan pemahaman. Mengubah pola komunikasi dapat dimulai dari langkah kecil: dengarkan, akui perasaan, jelaskan alasan aturan, lalu ajak anak mencari solusi yang sesuai.

LANGKAH PRAKTIS
Turunkan posisi tubuh agar sejajar dengan anak. Dengarkan tanpa memotong, ulangi inti yang disampaikan anak, kemudian berikan instruksi positif. Misalnya, alih-alih “Jangan berantakan”, katakan “Letakkan mainan di kotak setelah selesai.”

LATIHAN UNTUK ORANG TUA
Pilih satu rutinitas harian, misalnya waktu mandi atau tidur. Selama seminggu, ganti satu perintah keras dengan percakapan singkat yang memuat pengakuan perasaan, alasan aturan, dan arahan yang jelas.

REFLEKSI
Apa satu hal yang sudah berjalan baik? Apa satu respons kecil yang ingin diperbaiki pada kesempatan berikutnya? Ingat, sesuaikan strategi dengan usia dan kebutuhan perkembangan anak. Materi ini bersifat edukatif dan bukan pengganti konsultasi profesional bila keluarga menghadapi masalah perkembangan atau perilaku yang menetap.',
                'referensi'       => 'Sumber utama: American Academy of Pediatrics – HealthyChildren | Bahan bacaan pendukung PDF: https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf | Sumber: https://www.healthychildren.org/English/family-life/family-dynamics/communication-discipline/Pages/Communication-Dos-and-Donts.aspx',
                'durasi_menit'    => 6,
                'quiz'            => [
                    'judul_quiz'        => 'Kuis: Mendengarkan Anak Tanpa Menghakimi',
                    'deskripsi'         => 'Evaluasi pemahaman materi: Mendengarkan Anak Tanpa Menghakimi.',
                    'batas_waktu_menit' => 10,
                    'min_skor_lulus'    => 70.00,
                    'pertanyaan'        => [
                        [
                            'teks_pertanyaan' => 'Perubahan sikap utama yang diharapkan dari materi "Mendengarkan Anak Tanpa Menghakimi" adalah...',
                            'pilihan_a'       => 'Mengganti dialog dua arah dengan perintah satu arah yang tegas',
                            'pilihan_b'       => 'Beralih dari kontrol dan hukuman menuju komunikasi empatik dan solusi bersama',
                            'pilihan_c'       => 'Menghapus seluruh aturan rumah agar anak tidak merasa tertekan',
                            'pilihan_d'       => 'Mengurangi interaksi hangat supaya orang tua tetap disegani',
                            'kunci_jawaban'   => 'b',
                            'urutan'          => 1,
                        ],
                        [
                            'teks_pertanyaan' => 'Mengapa pendekatan pada "Mendengarkan Anak Tanpa Menghakimi" lebih mendukung perkembangan emosi anak dibanding hukuman?',
                            'pilihan_a'       => 'Karena hukuman selalu efektif untuk membangun tanggung jawab jangka panjang',
                            'pilihan_b'       => 'Karena anak tidak memerlukan aturan sama sekali',
                            'pilihan_c'       => 'Karena penjelasan dan konsekuensi logis melatih anak memahami alasan di balik perilaku baik',
                            'pilihan_d'       => 'Karena anak akan lebih cepat diam karena rasa takut',
                            'kunci_jawaban'   => 'c',
                            'urutan'          => 2,
                        ],
                    ],
                ],
            ],
            // MAT038 (Otoriter ke Demokratis)
            [
                'judul'           => 'Menerapkan Disiplin Tanpa Kekerasan',
                'kategori_target' => 'otoriter_ke_demokratis',
                'tipe_konten'     => 'artikel',
                'url_video'       => null,
                'url_pdf'         => 'https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf',
                'ringkasan'       => 'Mempelajari pendekatan disiplin yang aman, menghormati anak, dan berorientasi pembelajaran.',
                'isi_artikel'     => 'TUJUAN MATERI
Mempelajari pendekatan disiplin yang aman, menghormati anak, dan berorientasi pembelajaran.

MENGAPA HAL INI PENTING
Anak tetap membutuhkan arahan dan batasan, tetapi kepatuhan yang dibangun melalui rasa takut tidak sama dengan pemahaman. Mengubah pola komunikasi dapat dimulai dari langkah kecil: dengarkan, akui perasaan, jelaskan alasan aturan, lalu ajak anak mencari solusi yang sesuai.

LANGKAH PRAKTIS
Turunkan posisi tubuh agar sejajar dengan anak. Dengarkan tanpa memotong, ulangi inti yang disampaikan anak, kemudian berikan instruksi positif. Misalnya, alih-alih “Jangan berantakan”, katakan “Letakkan mainan di kotak setelah selesai.”

LATIHAN UNTUK ORANG TUA
Pilih satu rutinitas harian, misalnya waktu mandi atau tidur. Selama seminggu, ganti satu perintah keras dengan percakapan singkat yang memuat pengakuan perasaan, alasan aturan, dan arahan yang jelas.

REFLEKSI
Apa satu hal yang sudah berjalan baik? Apa satu respons kecil yang ingin diperbaiki pada kesempatan berikutnya? Ingat, sesuaikan strategi dengan usia dan kebutuhan perkembangan anak. Materi ini bersifat edukatif dan bukan pengganti konsultasi profesional bila keluarga menghadapi masalah perkembangan atau perilaku yang menetap.',
                'referensi'       => 'Sumber utama: UNICEF Parenting | Bahan bacaan pendukung PDF: https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf | Sumber: https://www.unicef.org/parenting/child-care/how-discipline-your-child-smart-and-healthy-way',
                'durasi_menit'    => 7,
                'quiz'            => [
                    'judul_quiz'        => 'Kuis: Menerapkan Disiplin Tanpa Kekerasan',
                    'deskripsi'         => 'Evaluasi pemahaman materi: Menerapkan Disiplin Tanpa Kekerasan.',
                    'batas_waktu_menit' => 10,
                    'min_skor_lulus'    => 70.00,
                    'pertanyaan'        => [
                        [
                            'teks_pertanyaan' => 'Perubahan sikap utama yang diharapkan dari materi "Menerapkan Disiplin Tanpa Kekerasan" adalah...',
                            'pilihan_a'       => 'Mengganti dialog dua arah dengan perintah satu arah yang tegas',
                            'pilihan_b'       => 'Beralih dari kontrol dan hukuman menuju komunikasi empatik dan solusi bersama',
                            'pilihan_c'       => 'Menghapus seluruh aturan rumah agar anak tidak merasa tertekan',
                            'pilihan_d'       => 'Mengurangi interaksi hangat supaya orang tua tetap disegani',
                            'kunci_jawaban'   => 'b',
                            'urutan'          => 1,
                        ],
                        [
                            'teks_pertanyaan' => 'Mengapa pendekatan pada "Menerapkan Disiplin Tanpa Kekerasan" lebih mendukung perkembangan emosi anak dibanding hukuman?',
                            'pilihan_a'       => 'Karena hukuman selalu efektif untuk membangun tanggung jawab jangka panjang',
                            'pilihan_b'       => 'Karena anak tidak memerlukan aturan sama sekali',
                            'pilihan_c'       => 'Karena penjelasan dan konsekuensi logis melatih anak memahami alasan di balik perilaku baik',
                            'pilihan_d'       => 'Karena anak akan lebih cepat diam karena rasa takut',
                            'kunci_jawaban'   => 'c',
                            'urutan'          => 2,
                        ],
                    ],
                ],
            ],
            // MAT039 (Otoriter ke Demokratis)
            [
                'judul'           => 'Membangun Hubungan Aman antara Orang Tua dan Anak',
                'kategori_target' => 'otoriter_ke_demokratis',
                'tipe_konten'     => 'video',
                'url_video'       => 'https://www.youtube.com/watch?v=4C7Fxc6LbeU',
                'url_pdf'         => 'https://developingchild.harvard.edu/wp-content/uploads/2026/11/Serve-Return-At-A-Glance-print.pdf',
                'ringkasan'       => 'Memahami pentingnya respons hangat dan konsisten dalam membangun rasa aman anak.',
                'isi_artikel'     => 'TUJUAN MATERI
Memahami pentingnya respons hangat dan konsisten dalam membangun rasa aman anak.

MENGAPA HAL INI PENTING
Anak tetap membutuhkan arahan dan batasan, tetapi kepatuhan yang dibangun melalui rasa takut tidak sama dengan pemahaman. Mengubah pola komunikasi dapat dimulai dari langkah kecil: dengarkan, akui perasaan, jelaskan alasan aturan, lalu ajak anak mencari solusi yang sesuai.

LANGKAH PRAKTIS
Turunkan posisi tubuh agar sejajar dengan anak. Dengarkan tanpa memotong, ulangi inti yang disampaikan anak, kemudian berikan instruksi positif. Misalnya, alih-alih “Jangan berantakan”, katakan “Letakkan mainan di kotak setelah selesai.”

LATIHAN UNTUK ORANG TUA
Pilih satu rutinitas harian, misalnya waktu mandi atau tidur. Selama seminggu, ganti satu perintah keras dengan percakapan singkat yang memuat pengakuan perasaan, alasan aturan, dan arahan yang jelas.

REFLEKSI
Apa satu hal yang sudah berjalan baik? Apa satu respons kecil yang ingin diperbaiki pada kesempatan berikutnya? Ingat, sesuaikan strategi dengan usia dan kebutuhan perkembangan anak. Materi ini bersifat edukatif dan bukan pengganti konsultasi profesional bila keluarga menghadapi masalah perkembangan atau perilaku yang menetap.',
                'referensi'       => 'Sumber utama: Harvard Center on the Developing Child | Bahan bacaan pendukung PDF: https://developingchild.harvard.edu/wp-content/uploads/2026/11/Serve-Return-At-A-Glance-print.pdf | Sumber: https://developingchild.harvard.edu/resource-guides/guide-serve-and-return/',
                'durasi_menit'    => 5,
                'quiz'            => [
                    'judul_quiz'        => 'Kuis: Membangun Hubungan Aman antara Orang Tua dan Anak',
                    'deskripsi'         => 'Evaluasi pemahaman materi: Membangun Hubungan Aman antara Orang Tua dan Anak.',
                    'batas_waktu_menit' => 10,
                    'min_skor_lulus'    => 70.00,
                    'pertanyaan'        => [
                        [
                            'teks_pertanyaan' => 'Perubahan sikap utama yang diharapkan dari materi "Membangun Hubungan Aman antara Orang Tua dan Anak" adalah...',
                            'pilihan_a'       => 'Mengganti dialog dua arah dengan perintah satu arah yang tegas',
                            'pilihan_b'       => 'Beralih dari kontrol dan hukuman menuju komunikasi empatik dan solusi bersama',
                            'pilihan_c'       => 'Menghapus seluruh aturan rumah agar anak tidak merasa tertekan',
                            'pilihan_d'       => 'Mengurangi interaksi hangat supaya orang tua tetap disegani',
                            'kunci_jawaban'   => 'b',
                            'urutan'          => 1,
                        ],
                        [
                            'teks_pertanyaan' => 'Mengapa pendekatan pada "Membangun Hubungan Aman antara Orang Tua dan Anak" lebih mendukung perkembangan emosi anak dibanding hukuman?',
                            'pilihan_a'       => 'Karena hukuman selalu efektif untuk membangun tanggung jawab jangka panjang',
                            'pilihan_b'       => 'Karena anak tidak memerlukan aturan sama sekali',
                            'pilihan_c'       => 'Karena penjelasan dan konsekuensi logis melatih anak memahami alasan di balik perilaku baik',
                            'pilihan_d'       => 'Karena anak akan lebih cepat diam karena rasa takut',
                            'kunci_jawaban'   => 'c',
                            'urutan'          => 2,
                        ],
                    ],
                ],
            ],
            // MAT040 (Otoriter ke Demokratis)
            [
                'judul'           => 'Mengembangkan Kemandirian melalui Komunikasi',
                'kategori_target' => 'otoriter_ke_demokratis',
                'tipe_konten'     => 'artikel',
                'url_video'       => null,
                'url_pdf'         => 'https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf',
                'ringkasan'       => 'Mengajak anak menyampaikan pendapat dan mengambil keputusan sesuai tahap perkembangannya.',
                'isi_artikel'     => 'TUJUAN MATERI
Mengajak anak menyampaikan pendapat dan mengambil keputusan sesuai tahap perkembangannya.

MENGAPA HAL INI PENTING
Anak tetap membutuhkan arahan dan batasan, tetapi kepatuhan yang dibangun melalui rasa takut tidak sama dengan pemahaman. Mengubah pola komunikasi dapat dimulai dari langkah kecil: dengarkan, akui perasaan, jelaskan alasan aturan, lalu ajak anak mencari solusi yang sesuai.

LANGKAH PRAKTIS
Turunkan posisi tubuh agar sejajar dengan anak. Dengarkan tanpa memotong, ulangi inti yang disampaikan anak, kemudian berikan instruksi positif. Misalnya, alih-alih “Jangan berantakan”, katakan “Letakkan mainan di kotak setelah selesai.”

LATIHAN UNTUK ORANG TUA
Pilih satu rutinitas harian, misalnya waktu mandi atau tidur. Selama seminggu, ganti satu perintah keras dengan percakapan singkat yang memuat pengakuan perasaan, alasan aturan, dan arahan yang jelas.

REFLEKSI
Apa satu hal yang sudah berjalan baik? Apa satu respons kecil yang ingin diperbaiki pada kesempatan berikutnya? Ingat, sesuaikan strategi dengan usia dan kebutuhan perkembangan anak. Materi ini bersifat edukatif dan bukan pengganti konsultasi profesional bila keluarga menghadapi masalah perkembangan atau perilaku yang menetap.',
                'referensi'       => 'Sumber utama: CDC | Bahan bacaan pendukung PDF: https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf | Sumber: https://www.cdc.gov/child-development/positive-parenting-tips/index.html',
                'durasi_menit'    => 6,
                'quiz'            => [
                    'judul_quiz'        => 'Kuis: Mengembangkan Kemandirian melalui Komunikasi',
                    'deskripsi'         => 'Evaluasi pemahaman materi: Mengembangkan Kemandirian melalui Komunikasi.',
                    'batas_waktu_menit' => 10,
                    'min_skor_lulus'    => 70.00,
                    'pertanyaan'        => [
                        [
                            'teks_pertanyaan' => 'Perubahan sikap utama yang diharapkan dari materi "Mengembangkan Kemandirian melalui Komunikasi" adalah...',
                            'pilihan_a'       => 'Mengganti dialog dua arah dengan perintah satu arah yang tegas',
                            'pilihan_b'       => 'Beralih dari kontrol dan hukuman menuju komunikasi empatik dan solusi bersama',
                            'pilihan_c'       => 'Menghapus seluruh aturan rumah agar anak tidak merasa tertekan',
                            'pilihan_d'       => 'Mengurangi interaksi hangat supaya orang tua tetap disegani',
                            'kunci_jawaban'   => 'b',
                            'urutan'          => 1,
                        ],
                        [
                            'teks_pertanyaan' => 'Mengapa pendekatan pada "Mengembangkan Kemandirian melalui Komunikasi" lebih mendukung perkembangan emosi anak dibanding hukuman?',
                            'pilihan_a'       => 'Karena hukuman selalu efektif untuk membangun tanggung jawab jangka panjang',
                            'pilihan_b'       => 'Karena anak tidak memerlukan aturan sama sekali',
                            'pilihan_c'       => 'Karena penjelasan dan konsekuensi logis melatih anak memahami alasan di balik perilaku baik',
                            'pilihan_d'       => 'Karena anak akan lebih cepat diam karena rasa takut',
                            'kunci_jawaban'   => 'c',
                            'urutan'          => 2,
                        ],
                    ],
                ],
            ],
            // MAT041 (Permisif ke Demokratis)
            [
                'judul'           => 'Kasih Sayang Membutuhkan Batasan',
                'kategori_target' => 'permisif_ke_demokratis',
                'tipe_konten'     => 'artikel',
                'url_video'       => null,
                'url_pdf'         => 'https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf',
                'ringkasan'       => 'Memahami bahwa batasan yang jelas membantu anak merasa aman dan belajar mengatur diri.',
                'isi_artikel'     => 'TUJUAN MATERI
Memahami bahwa batasan yang jelas membantu anak merasa aman dan belajar mengatur diri.

MENGAPA HAL INI PENTING
Kasih sayang memberi anak rasa diterima, sedangkan batasan membantu anak memahami harapan dan merasa aman. Anak usia dini belum selalu mampu mengatur perilakunya sendiri. Karena itu, orang tua perlu membuat aturan sederhana, rutinitas yang dapat diprediksi, dan tindak lanjut yang konsisten.

LANGKAH PRAKTIS
Mulailah dari satu aturan penting, seperti menyimpan gawai saat makan atau merapikan mainan sebelum berpindah kegiatan. Sampaikan aturan ketika suasana tenang, jelaskan alasannya dengan bahasa sederhana, dan tunjukkan langkah yang perlu dilakukan.

LATIHAN UNTUK ORANG TUA
Buat jadwal bergambar untuk dua atau tiga kegiatan utama. Ajak anak memilih di antara dua pilihan yang sama-sama dapat diterima. Jika anak kecewa, akui perasaannya tanpa otomatis mengubah keputusan.

REFLEKSI
Apa satu hal yang sudah berjalan baik? Apa satu respons kecil yang ingin diperbaiki pada kesempatan berikutnya? Ingat, sesuaikan strategi dengan usia dan kebutuhan perkembangan anak. Materi ini bersifat edukatif dan bukan pengganti konsultasi profesional bila keluarga menghadapi masalah perkembangan atau perilaku yang menetap.',
                'referensi'       => 'Sumber utama: UNICEF | Bahan bacaan pendukung PDF: https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf | Sumber: https://www.unicef.org/asia-pacific/place-for-parents/positive-parenting',
                'durasi_menit'    => 6,
                'quiz'            => [
                    'judul_quiz'        => 'Kuis: Kasih Sayang Membutuhkan Batasan',
                    'deskripsi'         => 'Evaluasi pemahaman materi: Kasih Sayang Membutuhkan Batasan.',
                    'batas_waktu_menit' => 10,
                    'min_skor_lulus'    => 70.00,
                    'pertanyaan'        => [
                        [
                            'teks_pertanyaan' => 'Pesan inti dari materi "Kasih Sayang Membutuhkan Batasan" bagi orang tua yang cenderung permisif adalah...',
                            'pilihan_a'       => 'Kasih sayang yang sehat tetap membutuhkan batasan dan rutinitas yang jelas',
                            'pilihan_b'       => 'Memberikan batasan berarti tidak menyayangi anak',
                            'pilihan_c'       => 'Aturan hanya diperlukan saat anak sudah masuk sekolah dasar',
                            'pilihan_d'       => 'Orang tua sebaiknya menghindari kata \'tidak\' dalam situasi apa pun',
                            'kunci_jawaban'   => 'a',
                            'urutan'          => 1,
                        ],
                        [
                            'teks_pertanyaan' => 'Apa dampak positif menerapkan "Kasih Sayang Membutuhkan Batasan" secara bertahap di rumah?',
                            'pilihan_a'       => 'Anak menjadi sepenuhnya bergantung pada orang tua',
                            'pilihan_b'       => 'Anak belajar disiplin diri, tanggung jawab, dan rasa aman melalui struktur yang konsisten',
                            'pilihan_c'       => 'Orang tua tidak perlu lagi membangun kedekatan emosional',
                            'pilihan_d'       => 'Konflik tidak akan pernah terjadi lagi di dalam keluarga',
                            'kunci_jawaban'   => 'b',
                            'urutan'          => 2,
                        ],
                    ],
                ],
            ],
            // MAT042 (Permisif ke Demokratis)
            [
                'judul'           => 'Lima Langkah Serve and Return',
                'kategori_target' => 'permisif_ke_demokratis',
                'tipe_konten'     => 'video',
                'url_video'       => 'https://www.youtube.com/watch?v=KNrnZag17Ek',
                'url_pdf'         => 'https://developingchild.harvard.edu/wp-content/uploads/2026/11/Serve-Return-At-A-Glance-print.pdf',
                'ringkasan'       => 'Mempelajari lima langkah interaksi responsif: memperhatikan, mendukung, memberi nama, bergantian, dan mengakhiri interaksi.',
                'isi_artikel'     => 'TUJUAN MATERI
Mempelajari lima langkah interaksi responsif: memperhatikan, mendukung, memberi nama, bergantian, dan mengakhiri interaksi.

MENGAPA HAL INI PENTING
Kasih sayang memberi anak rasa diterima, sedangkan batasan membantu anak memahami harapan dan merasa aman. Anak usia dini belum selalu mampu mengatur perilakunya sendiri. Karena itu, orang tua perlu membuat aturan sederhana, rutinitas yang dapat diprediksi, dan tindak lanjut yang konsisten.

LANGKAH PRAKTIS
Mulailah dari satu aturan penting, seperti menyimpan gawai saat makan atau merapikan mainan sebelum berpindah kegiatan. Sampaikan aturan ketika suasana tenang, jelaskan alasannya dengan bahasa sederhana, dan tunjukkan langkah yang perlu dilakukan.

LATIHAN UNTUK ORANG TUA
Buat jadwal bergambar untuk dua atau tiga kegiatan utama. Ajak anak memilih di antara dua pilihan yang sama-sama dapat diterima. Jika anak kecewa, akui perasaannya tanpa otomatis mengubah keputusan.

REFLEKSI
Apa satu hal yang sudah berjalan baik? Apa satu respons kecil yang ingin diperbaiki pada kesempatan berikutnya? Ingat, sesuaikan strategi dengan usia dan kebutuhan perkembangan anak. Materi ini bersifat edukatif dan bukan pengganti konsultasi profesional bila keluarga menghadapi masalah perkembangan atau perilaku yang menetap.',
                'referensi'       => 'Sumber utama: Harvard Center on the Developing Child | Bahan bacaan pendukung PDF: https://developingchild.harvard.edu/wp-content/uploads/2026/11/Serve-Return-At-A-Glance-print.pdf | Sumber: https://developingchild.harvard.edu/resource-guides/guide-serve-and-return/',
                'durasi_menit'    => 7,
                'quiz'            => [
                    'judul_quiz'        => 'Kuis: Lima Langkah Serve and Return',
                    'deskripsi'         => 'Evaluasi pemahaman materi: Lima Langkah Serve and Return.',
                    'batas_waktu_menit' => 10,
                    'min_skor_lulus'    => 70.00,
                    'pertanyaan'        => [
                        [
                            'teks_pertanyaan' => 'Pesan inti dari materi "Lima Langkah Serve and Return" bagi orang tua yang cenderung permisif adalah...',
                            'pilihan_a'       => 'Kasih sayang yang sehat tetap membutuhkan batasan dan rutinitas yang jelas',
                            'pilihan_b'       => 'Memberikan batasan berarti tidak menyayangi anak',
                            'pilihan_c'       => 'Aturan hanya diperlukan saat anak sudah masuk sekolah dasar',
                            'pilihan_d'       => 'Orang tua sebaiknya menghindari kata \'tidak\' dalam situasi apa pun',
                            'kunci_jawaban'   => 'a',
                            'urutan'          => 1,
                        ],
                        [
                            'teks_pertanyaan' => 'Apa dampak positif menerapkan "Lima Langkah Serve and Return" secara bertahap di rumah?',
                            'pilihan_a'       => 'Anak menjadi sepenuhnya bergantung pada orang tua',
                            'pilihan_b'       => 'Anak belajar disiplin diri, tanggung jawab, dan rasa aman melalui struktur yang konsisten',
                            'pilihan_c'       => 'Orang tua tidak perlu lagi membangun kedekatan emosional',
                            'pilihan_d'       => 'Konflik tidak akan pernah terjadi lagi di dalam keluarga',
                            'kunci_jawaban'   => 'b',
                            'urutan'          => 2,
                        ],
                    ],
                ],
            ],
            // MAT043 (Permisif ke Demokratis)
            [
                'judul'           => 'Rutinitas dan Aturan Sederhana yang Konsisten',
                'kategori_target' => 'permisif_ke_demokratis',
                'tipe_konten'     => 'artikel',
                'url_video'       => null,
                'url_pdf'         => 'https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf',
                'ringkasan'       => 'Menyusun jadwal bergambar dan aturan inti yang mudah diikuti anak.',
                'isi_artikel'     => 'TUJUAN MATERI
Menyusun jadwal bergambar dan aturan inti yang mudah diikuti anak.

MENGAPA HAL INI PENTING
Kasih sayang memberi anak rasa diterima, sedangkan batasan membantu anak memahami harapan dan merasa aman. Anak usia dini belum selalu mampu mengatur perilakunya sendiri. Karena itu, orang tua perlu membuat aturan sederhana, rutinitas yang dapat diprediksi, dan tindak lanjut yang konsisten.

LANGKAH PRAKTIS
Mulailah dari satu aturan penting, seperti menyimpan gawai saat makan atau merapikan mainan sebelum berpindah kegiatan. Sampaikan aturan ketika suasana tenang, jelaskan alasannya dengan bahasa sederhana, dan tunjukkan langkah yang perlu dilakukan.

LATIHAN UNTUK ORANG TUA
Buat jadwal bergambar untuk dua atau tiga kegiatan utama. Ajak anak memilih di antara dua pilihan yang sama-sama dapat diterima. Jika anak kecewa, akui perasaannya tanpa otomatis mengubah keputusan.

REFLEKSI
Apa satu hal yang sudah berjalan baik? Apa satu respons kecil yang ingin diperbaiki pada kesempatan berikutnya? Ingat, sesuaikan strategi dengan usia dan kebutuhan perkembangan anak. Materi ini bersifat edukatif dan bukan pengganti konsultasi profesional bila keluarga menghadapi masalah perkembangan atau perilaku yang menetap.',
                'referensi'       => 'Sumber utama: Positive Discipline | Bahan bacaan pendukung PDF: https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf | Sumber: https://www.positivediscipline.com/resources/',
                'durasi_menit'    => 6,
                'quiz'            => [
                    'judul_quiz'        => 'Kuis: Rutinitas dan Aturan Sederhana yang Konsisten',
                    'deskripsi'         => 'Evaluasi pemahaman materi: Rutinitas dan Aturan Sederhana yang Konsisten.',
                    'batas_waktu_menit' => 10,
                    'min_skor_lulus'    => 70.00,
                    'pertanyaan'        => [
                        [
                            'teks_pertanyaan' => 'Pesan inti dari materi "Rutinitas dan Aturan Sederhana yang Konsisten" bagi orang tua yang cenderung permisif adalah...',
                            'pilihan_a'       => 'Kasih sayang yang sehat tetap membutuhkan batasan dan rutinitas yang jelas',
                            'pilihan_b'       => 'Memberikan batasan berarti tidak menyayangi anak',
                            'pilihan_c'       => 'Aturan hanya diperlukan saat anak sudah masuk sekolah dasar',
                            'pilihan_d'       => 'Orang tua sebaiknya menghindari kata \'tidak\' dalam situasi apa pun',
                            'kunci_jawaban'   => 'a',
                            'urutan'          => 1,
                        ],
                        [
                            'teks_pertanyaan' => 'Apa dampak positif menerapkan "Rutinitas dan Aturan Sederhana yang Konsisten" secara bertahap di rumah?',
                            'pilihan_a'       => 'Anak menjadi sepenuhnya bergantung pada orang tua',
                            'pilihan_b'       => 'Anak belajar disiplin diri, tanggung jawab, dan rasa aman melalui struktur yang konsisten',
                            'pilihan_c'       => 'Orang tua tidak perlu lagi membangun kedekatan emosional',
                            'pilihan_d'       => 'Konflik tidak akan pernah terjadi lagi di dalam keluarga',
                            'kunci_jawaban'   => 'b',
                            'urutan'          => 2,
                        ],
                    ],
                ],
            ],
            // MAT044 (Permisif ke Demokratis)
            [
                'judul'           => 'Bertahan Saat Anak Merengek',
                'kategori_target' => 'permisif_ke_demokratis',
                'tipe_konten'     => 'artikel',
                'url_video'       => null,
                'url_pdf'         => 'https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf',
                'ringkasan'       => 'Mengakui emosi anak, mengulang keputusan dengan tenang, dan menawarkan alternatif yang sesuai batasan.',
                'isi_artikel'     => 'TUJUAN MATERI
Mengakui emosi anak, mengulang keputusan dengan tenang, dan menawarkan alternatif yang sesuai batasan.

MENGAPA HAL INI PENTING
Kasih sayang memberi anak rasa diterima, sedangkan batasan membantu anak memahami harapan dan merasa aman. Anak usia dini belum selalu mampu mengatur perilakunya sendiri. Karena itu, orang tua perlu membuat aturan sederhana, rutinitas yang dapat diprediksi, dan tindak lanjut yang konsisten.

LANGKAH PRAKTIS
Mulailah dari satu aturan penting, seperti menyimpan gawai saat makan atau merapikan mainan sebelum berpindah kegiatan. Sampaikan aturan ketika suasana tenang, jelaskan alasannya dengan bahasa sederhana, dan tunjukkan langkah yang perlu dilakukan.

LATIHAN UNTUK ORANG TUA
Buat jadwal bergambar untuk dua atau tiga kegiatan utama. Ajak anak memilih di antara dua pilihan yang sama-sama dapat diterima. Jika anak kecewa, akui perasaannya tanpa otomatis mengubah keputusan.

REFLEKSI
Apa satu hal yang sudah berjalan baik? Apa satu respons kecil yang ingin diperbaiki pada kesempatan berikutnya? Ingat, sesuaikan strategi dengan usia dan kebutuhan perkembangan anak. Materi ini bersifat edukatif dan bukan pengganti konsultasi profesional bila keluarga menghadapi masalah perkembangan atau perilaku yang menetap.',
                'referensi'       => 'Sumber utama: UNICEF Parenting | Bahan bacaan pendukung PDF: https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf | Sumber: https://www.unicef.org/parenting/child-care/lets-talk-parenting',
                'durasi_menit'    => 6,
                'quiz'            => [
                    'judul_quiz'        => 'Kuis: Bertahan Saat Anak Merengek',
                    'deskripsi'         => 'Evaluasi pemahaman materi: Bertahan Saat Anak Merengek.',
                    'batas_waktu_menit' => 10,
                    'min_skor_lulus'    => 70.00,
                    'pertanyaan'        => [
                        [
                            'teks_pertanyaan' => 'Pesan inti dari materi "Bertahan Saat Anak Merengek" bagi orang tua yang cenderung permisif adalah...',
                            'pilihan_a'       => 'Kasih sayang yang sehat tetap membutuhkan batasan dan rutinitas yang jelas',
                            'pilihan_b'       => 'Memberikan batasan berarti tidak menyayangi anak',
                            'pilihan_c'       => 'Aturan hanya diperlukan saat anak sudah masuk sekolah dasar',
                            'pilihan_d'       => 'Orang tua sebaiknya menghindari kata \'tidak\' dalam situasi apa pun',
                            'kunci_jawaban'   => 'a',
                            'urutan'          => 1,
                        ],
                        [
                            'teks_pertanyaan' => 'Apa dampak positif menerapkan "Bertahan Saat Anak Merengek" secara bertahap di rumah?',
                            'pilihan_a'       => 'Anak menjadi sepenuhnya bergantung pada orang tua',
                            'pilihan_b'       => 'Anak belajar disiplin diri, tanggung jawab, dan rasa aman melalui struktur yang konsisten',
                            'pilihan_c'       => 'Orang tua tidak perlu lagi membangun kedekatan emosional',
                            'pilihan_d'       => 'Konflik tidak akan pernah terjadi lagi di dalam keluarga',
                            'kunci_jawaban'   => 'b',
                            'urutan'          => 2,
                        ],
                    ],
                ],
            ],
            // MAT045 (Permisif ke Demokratis)
            [
                'judul'           => 'Mengajarkan Anak Mengikuti Aturan',
                'kategori_target' => 'permisif_ke_demokratis',
                'tipe_konten'     => 'artikel',
                'url_video'       => null,
                'url_pdf'         => 'https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf',
                'ringkasan'       => 'Menyampaikan aturan yang sederhana, spesifik, dan sesuai tahap perkembangan anak.',
                'isi_artikel'     => 'TUJUAN MATERI
Menyampaikan aturan yang sederhana, spesifik, dan sesuai tahap perkembangan anak.

MENGAPA HAL INI PENTING
Kasih sayang memberi anak rasa diterima, sedangkan batasan membantu anak memahami harapan dan merasa aman. Anak usia dini belum selalu mampu mengatur perilakunya sendiri. Karena itu, orang tua perlu membuat aturan sederhana, rutinitas yang dapat diprediksi, dan tindak lanjut yang konsisten.

LANGKAH PRAKTIS
Mulailah dari satu aturan penting, seperti menyimpan gawai saat makan atau merapikan mainan sebelum berpindah kegiatan. Sampaikan aturan ketika suasana tenang, jelaskan alasannya dengan bahasa sederhana, dan tunjukkan langkah yang perlu dilakukan.

LATIHAN UNTUK ORANG TUA
Buat jadwal bergambar untuk dua atau tiga kegiatan utama. Ajak anak memilih di antara dua pilihan yang sama-sama dapat diterima. Jika anak kecewa, akui perasaannya tanpa otomatis mengubah keputusan.

REFLEKSI
Apa satu hal yang sudah berjalan baik? Apa satu respons kecil yang ingin diperbaiki pada kesempatan berikutnya? Ingat, sesuaikan strategi dengan usia dan kebutuhan perkembangan anak. Materi ini bersifat edukatif dan bukan pengganti konsultasi profesional bila keluarga menghadapi masalah perkembangan atau perilaku yang menetap.',
                'referensi'       => 'Sumber utama: CDC | Bahan bacaan pendukung PDF: https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf | Sumber: https://www.cdc.gov/parenting-toddlers/discipline-consequences/parenting-skills.html',
                'durasi_menit'    => 6,
                'quiz'            => [
                    'judul_quiz'        => 'Kuis: Mengajarkan Anak Mengikuti Aturan',
                    'deskripsi'         => 'Evaluasi pemahaman materi: Mengajarkan Anak Mengikuti Aturan.',
                    'batas_waktu_menit' => 10,
                    'min_skor_lulus'    => 70.00,
                    'pertanyaan'        => [
                        [
                            'teks_pertanyaan' => 'Pesan inti dari materi "Mengajarkan Anak Mengikuti Aturan" bagi orang tua yang cenderung permisif adalah...',
                            'pilihan_a'       => 'Kasih sayang yang sehat tetap membutuhkan batasan dan rutinitas yang jelas',
                            'pilihan_b'       => 'Memberikan batasan berarti tidak menyayangi anak',
                            'pilihan_c'       => 'Aturan hanya diperlukan saat anak sudah masuk sekolah dasar',
                            'pilihan_d'       => 'Orang tua sebaiknya menghindari kata \'tidak\' dalam situasi apa pun',
                            'kunci_jawaban'   => 'a',
                            'urutan'          => 1,
                        ],
                        [
                            'teks_pertanyaan' => 'Apa dampak positif menerapkan "Mengajarkan Anak Mengikuti Aturan" secara bertahap di rumah?',
                            'pilihan_a'       => 'Anak menjadi sepenuhnya bergantung pada orang tua',
                            'pilihan_b'       => 'Anak belajar disiplin diri, tanggung jawab, dan rasa aman melalui struktur yang konsisten',
                            'pilihan_c'       => 'Orang tua tidak perlu lagi membangun kedekatan emosional',
                            'pilihan_d'       => 'Konflik tidak akan pernah terjadi lagi di dalam keluarga',
                            'kunci_jawaban'   => 'b',
                            'urutan'          => 2,
                        ],
                    ],
                ],
            ],
            // MAT046 (Permisif ke Demokratis)
            [
                'judul'           => 'Mengembangkan Tanggung Jawab Sejak Dini',
                'kategori_target' => 'permisif_ke_demokratis',
                'tipe_konten'     => 'artikel',
                'url_video'       => null,
                'url_pdf'         => 'https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf',
                'ringkasan'       => 'Melatih anak melakukan tugas sederhana dan berpartisipasi dalam kegiatan keluarga.',
                'isi_artikel'     => 'TUJUAN MATERI
Melatih anak melakukan tugas sederhana dan berpartisipasi dalam kegiatan keluarga.

MENGAPA HAL INI PENTING
Kasih sayang memberi anak rasa diterima, sedangkan batasan membantu anak memahami harapan dan merasa aman. Anak usia dini belum selalu mampu mengatur perilakunya sendiri. Karena itu, orang tua perlu membuat aturan sederhana, rutinitas yang dapat diprediksi, dan tindak lanjut yang konsisten.

LANGKAH PRAKTIS
Mulailah dari satu aturan penting, seperti menyimpan gawai saat makan atau merapikan mainan sebelum berpindah kegiatan. Sampaikan aturan ketika suasana tenang, jelaskan alasannya dengan bahasa sederhana, dan tunjukkan langkah yang perlu dilakukan.

LATIHAN UNTUK ORANG TUA
Buat jadwal bergambar untuk dua atau tiga kegiatan utama. Ajak anak memilih di antara dua pilihan yang sama-sama dapat diterima. Jika anak kecewa, akui perasaannya tanpa otomatis mengubah keputusan.

REFLEKSI
Apa satu hal yang sudah berjalan baik? Apa satu respons kecil yang ingin diperbaiki pada kesempatan berikutnya? Ingat, sesuaikan strategi dengan usia dan kebutuhan perkembangan anak. Materi ini bersifat edukatif dan bukan pengganti konsultasi profesional bila keluarga menghadapi masalah perkembangan atau perilaku yang menetap.',
                'referensi'       => 'Sumber utama: American Academy of Pediatrics – HealthyChildren | Bahan bacaan pendukung PDF: https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf | Sumber: https://www.healthychildren.org/English/family-life/family-dynamics/communication-discipline/pages/Disciplining-Your-Child.aspx',
                'durasi_menit'    => 6,
                'quiz'            => [
                    'judul_quiz'        => 'Kuis: Mengembangkan Tanggung Jawab Sejak Dini',
                    'deskripsi'         => 'Evaluasi pemahaman materi: Mengembangkan Tanggung Jawab Sejak Dini.',
                    'batas_waktu_menit' => 10,
                    'min_skor_lulus'    => 70.00,
                    'pertanyaan'        => [
                        [
                            'teks_pertanyaan' => 'Pesan inti dari materi "Mengembangkan Tanggung Jawab Sejak Dini" bagi orang tua yang cenderung permisif adalah...',
                            'pilihan_a'       => 'Kasih sayang yang sehat tetap membutuhkan batasan dan rutinitas yang jelas',
                            'pilihan_b'       => 'Memberikan batasan berarti tidak menyayangi anak',
                            'pilihan_c'       => 'Aturan hanya diperlukan saat anak sudah masuk sekolah dasar',
                            'pilihan_d'       => 'Orang tua sebaiknya menghindari kata \'tidak\' dalam situasi apa pun',
                            'kunci_jawaban'   => 'a',
                            'urutan'          => 1,
                        ],
                        [
                            'teks_pertanyaan' => 'Apa dampak positif menerapkan "Mengembangkan Tanggung Jawab Sejak Dini" secara bertahap di rumah?',
                            'pilihan_a'       => 'Anak menjadi sepenuhnya bergantung pada orang tua',
                            'pilihan_b'       => 'Anak belajar disiplin diri, tanggung jawab, dan rasa aman melalui struktur yang konsisten',
                            'pilihan_c'       => 'Orang tua tidak perlu lagi membangun kedekatan emosional',
                            'pilihan_d'       => 'Konflik tidak akan pernah terjadi lagi di dalam keluarga',
                            'kunci_jawaban'   => 'b',
                            'urutan'          => 2,
                        ],
                    ],
                ],
            ],
            // MAT047 (Permisif ke Demokratis)
            [
                'judul'           => 'Membangun Jadwal Keluarga Bersama Anak',
                'kategori_target' => 'permisif_ke_demokratis',
                'tipe_konten'     => 'artikel',
                'url_video'       => null,
                'url_pdf'         => 'https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf',
                'ringkasan'       => 'Melibatkan anak dalam menyusun jadwal agar rutinitas lebih mudah dipahami dan dijalankan.',
                'isi_artikel'     => 'TUJUAN MATERI
Melibatkan anak dalam menyusun jadwal agar rutinitas lebih mudah dipahami dan dijalankan.

MENGAPA HAL INI PENTING
Kasih sayang memberi anak rasa diterima, sedangkan batasan membantu anak memahami harapan dan merasa aman. Anak usia dini belum selalu mampu mengatur perilakunya sendiri. Karena itu, orang tua perlu membuat aturan sederhana, rutinitas yang dapat diprediksi, dan tindak lanjut yang konsisten.

LANGKAH PRAKTIS
Mulailah dari satu aturan penting, seperti menyimpan gawai saat makan atau merapikan mainan sebelum berpindah kegiatan. Sampaikan aturan ketika suasana tenang, jelaskan alasannya dengan bahasa sederhana, dan tunjukkan langkah yang perlu dilakukan.

LATIHAN UNTUK ORANG TUA
Buat jadwal bergambar untuk dua atau tiga kegiatan utama. Ajak anak memilih di antara dua pilihan yang sama-sama dapat diterima. Jika anak kecewa, akui perasaannya tanpa otomatis mengubah keputusan.

REFLEKSI
Apa satu hal yang sudah berjalan baik? Apa satu respons kecil yang ingin diperbaiki pada kesempatan berikutnya? Ingat, sesuaikan strategi dengan usia dan kebutuhan perkembangan anak. Materi ini bersifat edukatif dan bukan pengganti konsultasi profesional bila keluarga menghadapi masalah perkembangan atau perilaku yang menetap.',
                'referensi'       => 'Sumber utama: Positive Discipline | Bahan bacaan pendukung PDF: https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf | Sumber: https://www.positivediscipline.com/free-downloads/',
                'durasi_menit'    => 6,
                'quiz'            => [
                    'judul_quiz'        => 'Kuis: Membangun Jadwal Keluarga Bersama Anak',
                    'deskripsi'         => 'Evaluasi pemahaman materi: Membangun Jadwal Keluarga Bersama Anak.',
                    'batas_waktu_menit' => 10,
                    'min_skor_lulus'    => 70.00,
                    'pertanyaan'        => [
                        [
                            'teks_pertanyaan' => 'Pesan inti dari materi "Membangun Jadwal Keluarga Bersama Anak" bagi orang tua yang cenderung permisif adalah...',
                            'pilihan_a'       => 'Kasih sayang yang sehat tetap membutuhkan batasan dan rutinitas yang jelas',
                            'pilihan_b'       => 'Memberikan batasan berarti tidak menyayangi anak',
                            'pilihan_c'       => 'Aturan hanya diperlukan saat anak sudah masuk sekolah dasar',
                            'pilihan_d'       => 'Orang tua sebaiknya menghindari kata \'tidak\' dalam situasi apa pun',
                            'kunci_jawaban'   => 'a',
                            'urutan'          => 1,
                        ],
                        [
                            'teks_pertanyaan' => 'Apa dampak positif menerapkan "Membangun Jadwal Keluarga Bersama Anak" secara bertahap di rumah?',
                            'pilihan_a'       => 'Anak menjadi sepenuhnya bergantung pada orang tua',
                            'pilihan_b'       => 'Anak belajar disiplin diri, tanggung jawab, dan rasa aman melalui struktur yang konsisten',
                            'pilihan_c'       => 'Orang tua tidak perlu lagi membangun kedekatan emosional',
                            'pilihan_d'       => 'Konflik tidak akan pernah terjadi lagi di dalam keluarga',
                            'kunci_jawaban'   => 'b',
                            'urutan'          => 2,
                        ],
                    ],
                ],
            ],
            // MAT048 (Permisif ke Demokratis)
            [
                'judul'           => 'Menggunakan Konsekuensi yang Mendidik',
                'kategori_target' => 'permisif_ke_demokratis',
                'tipe_konten'     => 'artikel',
                'url_video'       => null,
                'url_pdf'         => 'https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf',
                'ringkasan'       => 'Memilih konsekuensi yang berkaitan langsung dengan perilaku dan membantu anak belajar.',
                'isi_artikel'     => 'TUJUAN MATERI
Memilih konsekuensi yang berkaitan langsung dengan perilaku dan membantu anak belajar.

MENGAPA HAL INI PENTING
Kasih sayang memberi anak rasa diterima, sedangkan batasan membantu anak memahami harapan dan merasa aman. Anak usia dini belum selalu mampu mengatur perilakunya sendiri. Karena itu, orang tua perlu membuat aturan sederhana, rutinitas yang dapat diprediksi, dan tindak lanjut yang konsisten.

LANGKAH PRAKTIS
Mulailah dari satu aturan penting, seperti menyimpan gawai saat makan atau merapikan mainan sebelum berpindah kegiatan. Sampaikan aturan ketika suasana tenang, jelaskan alasannya dengan bahasa sederhana, dan tunjukkan langkah yang perlu dilakukan.

LATIHAN UNTUK ORANG TUA
Buat jadwal bergambar untuk dua atau tiga kegiatan utama. Ajak anak memilih di antara dua pilihan yang sama-sama dapat diterima. Jika anak kecewa, akui perasaannya tanpa otomatis mengubah keputusan.

REFLEKSI
Apa satu hal yang sudah berjalan baik? Apa satu respons kecil yang ingin diperbaiki pada kesempatan berikutnya? Ingat, sesuaikan strategi dengan usia dan kebutuhan perkembangan anak. Materi ini bersifat edukatif dan bukan pengganti konsultasi profesional bila keluarga menghadapi masalah perkembangan atau perilaku yang menetap.',
                'referensi'       => 'Sumber utama: CDC | Bahan bacaan pendukung PDF: https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf | Sumber: https://www.cdc.gov/parenting-toddlers/discipline-consequences/parenting-skills.html',
                'durasi_menit'    => 7,
                'quiz'            => [
                    'judul_quiz'        => 'Kuis: Menggunakan Konsekuensi yang Mendidik',
                    'deskripsi'         => 'Evaluasi pemahaman materi: Menggunakan Konsekuensi yang Mendidik.',
                    'batas_waktu_menit' => 10,
                    'min_skor_lulus'    => 70.00,
                    'pertanyaan'        => [
                        [
                            'teks_pertanyaan' => 'Pesan inti dari materi "Menggunakan Konsekuensi yang Mendidik" bagi orang tua yang cenderung permisif adalah...',
                            'pilihan_a'       => 'Kasih sayang yang sehat tetap membutuhkan batasan dan rutinitas yang jelas',
                            'pilihan_b'       => 'Memberikan batasan berarti tidak menyayangi anak',
                            'pilihan_c'       => 'Aturan hanya diperlukan saat anak sudah masuk sekolah dasar',
                            'pilihan_d'       => 'Orang tua sebaiknya menghindari kata \'tidak\' dalam situasi apa pun',
                            'kunci_jawaban'   => 'a',
                            'urutan'          => 1,
                        ],
                        [
                            'teks_pertanyaan' => 'Apa dampak positif menerapkan "Menggunakan Konsekuensi yang Mendidik" secara bertahap di rumah?',
                            'pilihan_a'       => 'Anak menjadi sepenuhnya bergantung pada orang tua',
                            'pilihan_b'       => 'Anak belajar disiplin diri, tanggung jawab, dan rasa aman melalui struktur yang konsisten',
                            'pilihan_c'       => 'Orang tua tidak perlu lagi membangun kedekatan emosional',
                            'pilihan_d'       => 'Konflik tidak akan pernah terjadi lagi di dalam keluarga',
                            'kunci_jawaban'   => 'b',
                            'urutan'          => 2,
                        ],
                    ],
                ],
            ],
            // MAT049 (Permisif ke Demokratis)
            [
                'judul'           => 'Membangun Kedekatan melalui Aktivitas Bersama',
                'kategori_target' => 'permisif_ke_demokratis',
                'tipe_konten'     => 'video',
                'url_video'       => 'https://www.youtube.com/watch?v=2EOo_BuRAL4',
                'url_pdf'         => 'https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf',
                'ringkasan'       => 'Menguatkan kedekatan melalui perhatian penuh, bermain, dan interaksi sehari-hari.',
                'isi_artikel'     => 'TUJUAN MATERI
Menguatkan kedekatan melalui perhatian penuh, bermain, dan interaksi sehari-hari.

MENGAPA HAL INI PENTING
Kasih sayang memberi anak rasa diterima, sedangkan batasan membantu anak memahami harapan dan merasa aman. Anak usia dini belum selalu mampu mengatur perilakunya sendiri. Karena itu, orang tua perlu membuat aturan sederhana, rutinitas yang dapat diprediksi, dan tindak lanjut yang konsisten.

LANGKAH PRAKTIS
Mulailah dari satu aturan penting, seperti menyimpan gawai saat makan atau merapikan mainan sebelum berpindah kegiatan. Sampaikan aturan ketika suasana tenang, jelaskan alasannya dengan bahasa sederhana, dan tunjukkan langkah yang perlu dilakukan.

LATIHAN UNTUK ORANG TUA
Buat jadwal bergambar untuk dua atau tiga kegiatan utama. Ajak anak memilih di antara dua pilihan yang sama-sama dapat diterima. Jika anak kecewa, akui perasaannya tanpa otomatis mengubah keputusan.

REFLEKSI
Apa satu hal yang sudah berjalan baik? Apa satu respons kecil yang ingin diperbaiki pada kesempatan berikutnya? Ingat, sesuaikan strategi dengan usia dan kebutuhan perkembangan anak. Materi ini bersifat edukatif dan bukan pengganti konsultasi profesional bila keluarga menghadapi masalah perkembangan atau perilaku yang menetap.',
                'referensi'       => 'Sumber utama: Child Mind Institute | Bahan bacaan pendukung PDF: https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf | Sumber: https://childmind.org/positiveparenting/',
                'durasi_menit'    => 5,
                'quiz'            => [
                    'judul_quiz'        => 'Kuis: Membangun Kedekatan melalui Aktivitas Bersama',
                    'deskripsi'         => 'Evaluasi pemahaman materi: Membangun Kedekatan melalui Aktivitas Bersama.',
                    'batas_waktu_menit' => 10,
                    'min_skor_lulus'    => 70.00,
                    'pertanyaan'        => [
                        [
                            'teks_pertanyaan' => 'Pesan inti dari materi "Membangun Kedekatan melalui Aktivitas Bersama" bagi orang tua yang cenderung permisif adalah...',
                            'pilihan_a'       => 'Kasih sayang yang sehat tetap membutuhkan batasan dan rutinitas yang jelas',
                            'pilihan_b'       => 'Memberikan batasan berarti tidak menyayangi anak',
                            'pilihan_c'       => 'Aturan hanya diperlukan saat anak sudah masuk sekolah dasar',
                            'pilihan_d'       => 'Orang tua sebaiknya menghindari kata \'tidak\' dalam situasi apa pun',
                            'kunci_jawaban'   => 'a',
                            'urutan'          => 1,
                        ],
                        [
                            'teks_pertanyaan' => 'Apa dampak positif menerapkan "Membangun Kedekatan melalui Aktivitas Bersama" secara bertahap di rumah?',
                            'pilihan_a'       => 'Anak menjadi sepenuhnya bergantung pada orang tua',
                            'pilihan_b'       => 'Anak belajar disiplin diri, tanggung jawab, dan rasa aman melalui struktur yang konsisten',
                            'pilihan_c'       => 'Orang tua tidak perlu lagi membangun kedekatan emosional',
                            'pilihan_d'       => 'Konflik tidak akan pernah terjadi lagi di dalam keluarga',
                            'kunci_jawaban'   => 'b',
                            'urutan'          => 2,
                        ],
                    ],
                ],
            ],
            // MAT050 (Permisif ke Demokratis)
            [
                'judul'           => 'Menjadi Orang Tua yang Hangat sekaligus Tegas',
                'kategori_target' => 'permisif_ke_demokratis',
                'tipe_konten'     => 'artikel',
                'url_video'       => null,
                'url_pdf'         => 'https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf',
                'ringkasan'       => 'Menggabungkan kehangatan, pengawasan, dan batasan yang sesuai kebutuhan anak.',
                'isi_artikel'     => 'TUJUAN MATERI
Menggabungkan kehangatan, pengawasan, dan batasan yang sesuai kebutuhan anak.

MENGAPA HAL INI PENTING
Kasih sayang memberi anak rasa diterima, sedangkan batasan membantu anak memahami harapan dan merasa aman. Anak usia dini belum selalu mampu mengatur perilakunya sendiri. Karena itu, orang tua perlu membuat aturan sederhana, rutinitas yang dapat diprediksi, dan tindak lanjut yang konsisten.

LANGKAH PRAKTIS
Mulailah dari satu aturan penting, seperti menyimpan gawai saat makan atau merapikan mainan sebelum berpindah kegiatan. Sampaikan aturan ketika suasana tenang, jelaskan alasannya dengan bahasa sederhana, dan tunjukkan langkah yang perlu dilakukan.

LATIHAN UNTUK ORANG TUA
Buat jadwal bergambar untuk dua atau tiga kegiatan utama. Ajak anak memilih di antara dua pilihan yang sama-sama dapat diterima. Jika anak kecewa, akui perasaannya tanpa otomatis mengubah keputusan.

REFLEKSI
Apa satu hal yang sudah berjalan baik? Apa satu respons kecil yang ingin diperbaiki pada kesempatan berikutnya? Ingat, sesuaikan strategi dengan usia dan kebutuhan perkembangan anak. Materi ini bersifat edukatif dan bukan pengganti konsultasi profesional bila keluarga menghadapi masalah perkembangan atau perilaku yang menetap.',
                'referensi'       => 'Sumber utama: American Academy of Pediatrics – HealthyChildren | Bahan bacaan pendukung PDF: https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf | Sumber: https://www.healthychildren.org/English/family-life/family-dynamics/communication-discipline/pages/Disciplining-Your-Child.aspx',
                'durasi_menit'    => 7,
                'quiz'            => [
                    'judul_quiz'        => 'Kuis: Menjadi Orang Tua yang Hangat sekaligus Tegas',
                    'deskripsi'         => 'Evaluasi pemahaman materi: Menjadi Orang Tua yang Hangat sekaligus Tegas.',
                    'batas_waktu_menit' => 10,
                    'min_skor_lulus'    => 70.00,
                    'pertanyaan'        => [
                        [
                            'teks_pertanyaan' => 'Pesan inti dari materi "Menjadi Orang Tua yang Hangat sekaligus Tegas" bagi orang tua yang cenderung permisif adalah...',
                            'pilihan_a'       => 'Kasih sayang yang sehat tetap membutuhkan batasan dan rutinitas yang jelas',
                            'pilihan_b'       => 'Memberikan batasan berarti tidak menyayangi anak',
                            'pilihan_c'       => 'Aturan hanya diperlukan saat anak sudah masuk sekolah dasar',
                            'pilihan_d'       => 'Orang tua sebaiknya menghindari kata \'tidak\' dalam situasi apa pun',
                            'kunci_jawaban'   => 'a',
                            'urutan'          => 1,
                        ],
                        [
                            'teks_pertanyaan' => 'Apa dampak positif menerapkan "Menjadi Orang Tua yang Hangat sekaligus Tegas" secara bertahap di rumah?',
                            'pilihan_a'       => 'Anak menjadi sepenuhnya bergantung pada orang tua',
                            'pilihan_b'       => 'Anak belajar disiplin diri, tanggung jawab, dan rasa aman melalui struktur yang konsisten',
                            'pilihan_c'       => 'Orang tua tidak perlu lagi membangun kedekatan emosional',
                            'pilihan_d'       => 'Konflik tidak akan pernah terjadi lagi di dalam keluarga',
                            'kunci_jawaban'   => 'b',
                            'urutan'          => 2,
                        ],
                    ],
                ],
            ],
            // MAT051 (Pola Asuh Campuran)
            [
                'judul'           => 'Konsistensi Lebih Penting daripada Kesempurnaan',
                'kategori_target' => 'pola_asuh_campuran',
                'tipe_konten'     => 'artikel',
                'url_video'       => null,
                'url_pdf'         => 'https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf',
                'ringkasan'       => 'Mengenali respons yang berubah-ubah dan membangun pola pengasuhan yang lebih dapat diprediksi.',
                'isi_artikel'     => 'TUJUAN MATERI
Mengenali respons yang berubah-ubah dan membangun pola pengasuhan yang lebih dapat diprediksi.

MENGAPA HAL INI PENTING
Respons yang berubah-ubah—kadang sangat keras, kadang membiarkan—dapat membuat anak sulit memperkirakan batasan. Konsistensi bukan berarti orang tua tidak pernah salah. Konsistensi berarti keluarga berusaha menerapkan aturan yang disepakati, memperbaiki kesalahan, dan kembali pada kesepakatan.

LANGKAH PRAKTIS
Pilih tiga aturan inti yang penting bagi keluarga. Bicarakan bersama pasangan atau pengasuh saat anak tidak berada di tengah diskusi. Untuk setiap aturan, sepakati kalimat pengingat, bantuan yang diberikan, dan konsekuensi yang masuk akal.

LATIHAN UNTUK ORANG TUA
Buat catatan singkat selama satu minggu: situasi, respons orang dewasa, apakah aturan diterapkan, dan apa yang perlu diselaraskan. Jika terlanjur bereaksi keras, tenangkan diri, akui kesalahan, minta maaf, lalu jelaskan cara yang akan dicoba berikutnya.

REFLEKSI
Apa satu hal yang sudah berjalan baik? Apa satu respons kecil yang ingin diperbaiki pada kesempatan berikutnya? Ingat, sesuaikan strategi dengan usia dan kebutuhan perkembangan anak. Materi ini bersifat edukatif dan bukan pengganti konsultasi profesional bila keluarga menghadapi masalah perkembangan atau perilaku yang menetap.',
                'referensi'       => 'Sumber utama: UNICEF | Bahan bacaan pendukung PDF: https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf | Sumber: https://www.unicef.org/asia-pacific/place-for-parents/positive-parenting',
                'durasi_menit'    => 6,
                'quiz'            => [
                    'judul_quiz'        => 'Kuis: Konsistensi Lebih Penting daripada Kesempurnaan',
                    'deskripsi'         => 'Evaluasi pemahaman materi: Konsistensi Lebih Penting daripada Kesempurnaan.',
                    'batas_waktu_menit' => 10,
                    'min_skor_lulus'    => 70.00,
                    'pertanyaan'        => [
                        [
                            'teks_pertanyaan' => 'Fokus utama dari materi "Konsistensi Lebih Penting daripada Kesempurnaan" untuk mengatasi pola asuh yang berubah-ubah adalah...',
                            'pilihan_a'       => 'Menuntut kesempurnaan orang tua di setiap situasi',
                            'pilihan_b'       => 'Membangun konsistensi aturan dan kestabilan respons dalam keluarga',
                            'pilihan_c'       => 'Bergantian antara bersikap sangat keras dan sangat longgar setiap hari',
                            'pilihan_d'       => 'Membiarkan setiap pengasuh menerapkan aturan yang berbeda tanpa diskusi',
                            'kunci_jawaban'   => 'b',
                            'urutan'          => 1,
                        ],
                        [
                            'teks_pertanyaan' => 'Langkah praktis yang paling mendukung keberhasilan "Konsistensi Lebih Penting daripada Kesempurnaan" adalah...',
                            'pilihan_a'       => 'Mengambil keputusan secara impulsif sesuai suasana hati orang tua',
                            'pilihan_b'       => 'Menyembunyikan kesalahan orang tua dari anak tanpa pernah meminta maaf',
                            'pilihan_c'       => 'Menyepakati aturan inti dan saling berkoordinasi antara pasangan atau pengasuh',
                            'pilihan_d'       => 'Mengabaikan rutinitas harian agar anak lebih fleksibel',
                            'kunci_jawaban'   => 'c',
                            'urutan'          => 2,
                        ],
                    ],
                ],
            ],
            // MAT052 (Pola Asuh Campuran)
            [
                'judul'           => 'Menyepakati Tiga Aturan Inti Bersama Pasangan',
                'kategori_target' => 'pola_asuh_campuran',
                'tipe_konten'     => 'artikel',
                'url_video'       => null,
                'url_pdf'         => 'https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf',
                'ringkasan'       => 'Menyamakan aturan dan konsekuensi antara orang tua atau pengasuh.',
                'isi_artikel'     => 'TUJUAN MATERI
Menyamakan aturan dan konsekuensi antara orang tua atau pengasuh.

MENGAPA HAL INI PENTING
Respons yang berubah-ubah—kadang sangat keras, kadang membiarkan—dapat membuat anak sulit memperkirakan batasan. Konsistensi bukan berarti orang tua tidak pernah salah. Konsistensi berarti keluarga berusaha menerapkan aturan yang disepakati, memperbaiki kesalahan, dan kembali pada kesepakatan.

LANGKAH PRAKTIS
Pilih tiga aturan inti yang penting bagi keluarga. Bicarakan bersama pasangan atau pengasuh saat anak tidak berada di tengah diskusi. Untuk setiap aturan, sepakati kalimat pengingat, bantuan yang diberikan, dan konsekuensi yang masuk akal.

LATIHAN UNTUK ORANG TUA
Buat catatan singkat selama satu minggu: situasi, respons orang dewasa, apakah aturan diterapkan, dan apa yang perlu diselaraskan. Jika terlanjur bereaksi keras, tenangkan diri, akui kesalahan, minta maaf, lalu jelaskan cara yang akan dicoba berikutnya.

REFLEKSI
Apa satu hal yang sudah berjalan baik? Apa satu respons kecil yang ingin diperbaiki pada kesempatan berikutnya? Ingat, sesuaikan strategi dengan usia dan kebutuhan perkembangan anak. Materi ini bersifat edukatif dan bukan pengganti konsultasi profesional bila keluarga menghadapi masalah perkembangan atau perilaku yang menetap.',
                'referensi'       => 'Sumber utama: Positive Discipline | Bahan bacaan pendukung PDF: https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf | Sumber: https://www.positivediscipline.com/free-downloads/',
                'durasi_menit'    => 6,
                'quiz'            => [
                    'judul_quiz'        => 'Kuis: Menyepakati Tiga Aturan Inti Bersama Pasangan',
                    'deskripsi'         => 'Evaluasi pemahaman materi: Menyepakati Tiga Aturan Inti Bersama Pasangan.',
                    'batas_waktu_menit' => 10,
                    'min_skor_lulus'    => 70.00,
                    'pertanyaan'        => [
                        [
                            'teks_pertanyaan' => 'Fokus utama dari materi "Menyepakati Tiga Aturan Inti Bersama Pasangan" untuk mengatasi pola asuh yang berubah-ubah adalah...',
                            'pilihan_a'       => 'Menuntut kesempurnaan orang tua di setiap situasi',
                            'pilihan_b'       => 'Membangun konsistensi aturan dan kestabilan respons dalam keluarga',
                            'pilihan_c'       => 'Bergantian antara bersikap sangat keras dan sangat longgar setiap hari',
                            'pilihan_d'       => 'Membiarkan setiap pengasuh menerapkan aturan yang berbeda tanpa diskusi',
                            'kunci_jawaban'   => 'b',
                            'urutan'          => 1,
                        ],
                        [
                            'teks_pertanyaan' => 'Langkah praktis yang paling mendukung keberhasilan "Menyepakati Tiga Aturan Inti Bersama Pasangan" adalah...',
                            'pilihan_a'       => 'Mengambil keputusan secara impulsif sesuai suasana hati orang tua',
                            'pilihan_b'       => 'Menyembunyikan kesalahan orang tua dari anak tanpa pernah meminta maaf',
                            'pilihan_c'       => 'Menyepakati aturan inti dan saling berkoordinasi antara pasangan atau pengasuh',
                            'pilihan_d'       => 'Mengabaikan rutinitas harian agar anak lebih fleksibel',
                            'kunci_jawaban'   => 'c',
                            'urutan'          => 2,
                        ],
                    ],
                ],
            ],
            // MAT053 (Pola Asuh Campuran)
            [
                'judul'           => 'Lima Kriteria Disiplin Positif sebagai Pedoman Konsistensi',
                'kategori_target' => 'pola_asuh_campuran',
                'tipe_konten'     => 'video',
                'url_video'       => 'https://www.youtube.com/watch?v=f-e4H2rsEww',
                'url_pdf'         => 'https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf',
                'ringkasan'       => 'Menggunakan lima kriteria disiplin positif sebagai daftar periksa sebelum merespons perilaku anak.',
                'isi_artikel'     => 'TUJUAN MATERI
Menggunakan lima kriteria disiplin positif sebagai daftar periksa sebelum merespons perilaku anak.

MENGAPA HAL INI PENTING
Respons yang berubah-ubah—kadang sangat keras, kadang membiarkan—dapat membuat anak sulit memperkirakan batasan. Konsistensi bukan berarti orang tua tidak pernah salah. Konsistensi berarti keluarga berusaha menerapkan aturan yang disepakati, memperbaiki kesalahan, dan kembali pada kesepakatan.

LANGKAH PRAKTIS
Pilih tiga aturan inti yang penting bagi keluarga. Bicarakan bersama pasangan atau pengasuh saat anak tidak berada di tengah diskusi. Untuk setiap aturan, sepakati kalimat pengingat, bantuan yang diberikan, dan konsekuensi yang masuk akal.

LATIHAN UNTUK ORANG TUA
Buat catatan singkat selama satu minggu: situasi, respons orang dewasa, apakah aturan diterapkan, dan apa yang perlu diselaraskan. Jika terlanjur bereaksi keras, tenangkan diri, akui kesalahan, minta maaf, lalu jelaskan cara yang akan dicoba berikutnya.

REFLEKSI
Apa satu hal yang sudah berjalan baik? Apa satu respons kecil yang ingin diperbaiki pada kesempatan berikutnya? Ingat, sesuaikan strategi dengan usia dan kebutuhan perkembangan anak. Materi ini bersifat edukatif dan bukan pengganti konsultasi profesional bila keluarga menghadapi masalah perkembangan atau perilaku yang menetap.',
                'referensi'       => 'Sumber utama: Positive Discipline | Bahan bacaan pendukung PDF: https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf | Sumber: https://positivediscipline.org/Positive-Discipline-Videos',
                'durasi_menit'    => 5,
                'quiz'            => [
                    'judul_quiz'        => 'Kuis: Lima Kriteria Disiplin Positif sebagai Pedoman Konsistensi',
                    'deskripsi'         => 'Evaluasi pemahaman materi: Lima Kriteria Disiplin Positif sebagai Pedoman Konsistensi.',
                    'batas_waktu_menit' => 10,
                    'min_skor_lulus'    => 70.00,
                    'pertanyaan'        => [
                        [
                            'teks_pertanyaan' => 'Fokus utama dari materi "Lima Kriteria Disiplin Positif sebagai Pedoman Konsistensi" untuk mengatasi pola asuh yang berubah-ubah adalah...',
                            'pilihan_a'       => 'Menuntut kesempurnaan orang tua di setiap situasi',
                            'pilihan_b'       => 'Membangun konsistensi aturan dan kestabilan respons dalam keluarga',
                            'pilihan_c'       => 'Bergantian antara bersikap sangat keras dan sangat longgar setiap hari',
                            'pilihan_d'       => 'Membiarkan setiap pengasuh menerapkan aturan yang berbeda tanpa diskusi',
                            'kunci_jawaban'   => 'b',
                            'urutan'          => 1,
                        ],
                        [
                            'teks_pertanyaan' => 'Langkah praktis yang paling mendukung keberhasilan "Lima Kriteria Disiplin Positif sebagai Pedoman Konsistensi" adalah...',
                            'pilihan_a'       => 'Mengambil keputusan secara impulsif sesuai suasana hati orang tua',
                            'pilihan_b'       => 'Menyembunyikan kesalahan orang tua dari anak tanpa pernah meminta maaf',
                            'pilihan_c'       => 'Menyepakati aturan inti dan saling berkoordinasi antara pasangan atau pengasuh',
                            'pilihan_d'       => 'Mengabaikan rutinitas harian agar anak lebih fleksibel',
                            'kunci_jawaban'   => 'c',
                            'urutan'          => 2,
                        ],
                    ],
                ],
            ],
            // MAT054 (Pola Asuh Campuran)
            [
                'judul'           => 'Mengelola Emosi Sebelum Bereaksi',
                'kategori_target' => 'pola_asuh_campuran',
                'tipe_konten'     => 'artikel',
                'url_video'       => null,
                'url_pdf'         => 'https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf',
                'ringkasan'       => 'Menerapkan jeda, mengenali kebutuhan dasar, dan meminta dukungan saat kewalahan.',
                'isi_artikel'     => 'TUJUAN MATERI
Menerapkan jeda, mengenali kebutuhan dasar, dan meminta dukungan saat kewalahan.

MENGAPA HAL INI PENTING
Respons yang berubah-ubah—kadang sangat keras, kadang membiarkan—dapat membuat anak sulit memperkirakan batasan. Konsistensi bukan berarti orang tua tidak pernah salah. Konsistensi berarti keluarga berusaha menerapkan aturan yang disepakati, memperbaiki kesalahan, dan kembali pada kesepakatan.

LANGKAH PRAKTIS
Pilih tiga aturan inti yang penting bagi keluarga. Bicarakan bersama pasangan atau pengasuh saat anak tidak berada di tengah diskusi. Untuk setiap aturan, sepakati kalimat pengingat, bantuan yang diberikan, dan konsekuensi yang masuk akal.

LATIHAN UNTUK ORANG TUA
Buat catatan singkat selama satu minggu: situasi, respons orang dewasa, apakah aturan diterapkan, dan apa yang perlu diselaraskan. Jika terlanjur bereaksi keras, tenangkan diri, akui kesalahan, minta maaf, lalu jelaskan cara yang akan dicoba berikutnya.

REFLEKSI
Apa satu hal yang sudah berjalan baik? Apa satu respons kecil yang ingin diperbaiki pada kesempatan berikutnya? Ingat, sesuaikan strategi dengan usia dan kebutuhan perkembangan anak. Materi ini bersifat edukatif dan bukan pengganti konsultasi profesional bila keluarga menghadapi masalah perkembangan atau perilaku yang menetap.',
                'referensi'       => 'Sumber utama: Child Mind Institute | Bahan bacaan pendukung PDF: https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf | Sumber: https://childmind.org/positiveparenting/',
                'durasi_menit'    => 6,
                'quiz'            => [
                    'judul_quiz'        => 'Kuis: Mengelola Emosi Sebelum Bereaksi',
                    'deskripsi'         => 'Evaluasi pemahaman materi: Mengelola Emosi Sebelum Bereaksi.',
                    'batas_waktu_menit' => 10,
                    'min_skor_lulus'    => 70.00,
                    'pertanyaan'        => [
                        [
                            'teks_pertanyaan' => 'Fokus utama dari materi "Mengelola Emosi Sebelum Bereaksi" untuk mengatasi pola asuh yang berubah-ubah adalah...',
                            'pilihan_a'       => 'Menuntut kesempurnaan orang tua di setiap situasi',
                            'pilihan_b'       => 'Membangun konsistensi aturan dan kestabilan respons dalam keluarga',
                            'pilihan_c'       => 'Bergantian antara bersikap sangat keras dan sangat longgar setiap hari',
                            'pilihan_d'       => 'Membiarkan setiap pengasuh menerapkan aturan yang berbeda tanpa diskusi',
                            'kunci_jawaban'   => 'b',
                            'urutan'          => 1,
                        ],
                        [
                            'teks_pertanyaan' => 'Langkah praktis yang paling mendukung keberhasilan "Mengelola Emosi Sebelum Bereaksi" adalah...',
                            'pilihan_a'       => 'Mengambil keputusan secara impulsif sesuai suasana hati orang tua',
                            'pilihan_b'       => 'Menyembunyikan kesalahan orang tua dari anak tanpa pernah meminta maaf',
                            'pilihan_c'       => 'Menyepakati aturan inti dan saling berkoordinasi antara pasangan atau pengasuh',
                            'pilihan_d'       => 'Mengabaikan rutinitas harian agar anak lebih fleksibel',
                            'kunci_jawaban'   => 'c',
                            'urutan'          => 2,
                        ],
                    ],
                ],
            ],
            // MAT055 (Pola Asuh Campuran)
            [
                'judul'           => 'Membangun Kesepakatan Pengasuhan dalam Keluarga',
                'kategori_target' => 'pola_asuh_campuran',
                'tipe_konten'     => 'artikel',
                'url_video'       => null,
                'url_pdf'         => 'https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf',
                'ringkasan'       => 'Menyepakati peran, aturan, dan cara merespons perilaku anak di antara pengasuh.',
                'isi_artikel'     => 'TUJUAN MATERI
Menyepakati peran, aturan, dan cara merespons perilaku anak di antara pengasuh.

MENGAPA HAL INI PENTING
Respons yang berubah-ubah—kadang sangat keras, kadang membiarkan—dapat membuat anak sulit memperkirakan batasan. Konsistensi bukan berarti orang tua tidak pernah salah. Konsistensi berarti keluarga berusaha menerapkan aturan yang disepakati, memperbaiki kesalahan, dan kembali pada kesepakatan.

LANGKAH PRAKTIS
Pilih tiga aturan inti yang penting bagi keluarga. Bicarakan bersama pasangan atau pengasuh saat anak tidak berada di tengah diskusi. Untuk setiap aturan, sepakati kalimat pengingat, bantuan yang diberikan, dan konsekuensi yang masuk akal.

LATIHAN UNTUK ORANG TUA
Buat catatan singkat selama satu minggu: situasi, respons orang dewasa, apakah aturan diterapkan, dan apa yang perlu diselaraskan. Jika terlanjur bereaksi keras, tenangkan diri, akui kesalahan, minta maaf, lalu jelaskan cara yang akan dicoba berikutnya.

REFLEKSI
Apa satu hal yang sudah berjalan baik? Apa satu respons kecil yang ingin diperbaiki pada kesempatan berikutnya? Ingat, sesuaikan strategi dengan usia dan kebutuhan perkembangan anak. Materi ini bersifat edukatif dan bukan pengganti konsultasi profesional bila keluarga menghadapi masalah perkembangan atau perilaku yang menetap.',
                'referensi'       => 'Sumber utama: SCAN – Co-Parenting Resource | Bahan bacaan pendukung PDF: https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf | Sumber: https://www.scanva.org/wp-content/uploads/2021/04/CoParenting_English.pdf',
                'durasi_menit'    => 7,
                'quiz'            => [
                    'judul_quiz'        => 'Kuis: Membangun Kesepakatan Pengasuhan dalam Keluarga',
                    'deskripsi'         => 'Evaluasi pemahaman materi: Membangun Kesepakatan Pengasuhan dalam Keluarga.',
                    'batas_waktu_menit' => 10,
                    'min_skor_lulus'    => 70.00,
                    'pertanyaan'        => [
                        [
                            'teks_pertanyaan' => 'Fokus utama dari materi "Membangun Kesepakatan Pengasuhan dalam Keluarga" untuk mengatasi pola asuh yang berubah-ubah adalah...',
                            'pilihan_a'       => 'Menuntut kesempurnaan orang tua di setiap situasi',
                            'pilihan_b'       => 'Membangun konsistensi aturan dan kestabilan respons dalam keluarga',
                            'pilihan_c'       => 'Bergantian antara bersikap sangat keras dan sangat longgar setiap hari',
                            'pilihan_d'       => 'Membiarkan setiap pengasuh menerapkan aturan yang berbeda tanpa diskusi',
                            'kunci_jawaban'   => 'b',
                            'urutan'          => 1,
                        ],
                        [
                            'teks_pertanyaan' => 'Langkah praktis yang paling mendukung keberhasilan "Membangun Kesepakatan Pengasuhan dalam Keluarga" adalah...',
                            'pilihan_a'       => 'Mengambil keputusan secara impulsif sesuai suasana hati orang tua',
                            'pilihan_b'       => 'Menyembunyikan kesalahan orang tua dari anak tanpa pernah meminta maaf',
                            'pilihan_c'       => 'Menyepakati aturan inti dan saling berkoordinasi antara pasangan atau pengasuh',
                            'pilihan_d'       => 'Mengabaikan rutinitas harian agar anak lebih fleksibel',
                            'kunci_jawaban'   => 'c',
                            'urutan'          => 2,
                        ],
                    ],
                ],
            ],
            // MAT056 (Pola Asuh Campuran)
            [
                'judul'           => 'Membentuk Rutinitas yang Stabil bagi Anak',
                'kategori_target' => 'pola_asuh_campuran',
                'tipe_konten'     => 'artikel',
                'url_video'       => null,
                'url_pdf'         => 'https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf',
                'ringkasan'       => 'Membangun rutinitas harian yang konsisten dan dapat diprediksi.',
                'isi_artikel'     => 'TUJUAN MATERI
Membangun rutinitas harian yang konsisten dan dapat diprediksi.

MENGAPA HAL INI PENTING
Respons yang berubah-ubah—kadang sangat keras, kadang membiarkan—dapat membuat anak sulit memperkirakan batasan. Konsistensi bukan berarti orang tua tidak pernah salah. Konsistensi berarti keluarga berusaha menerapkan aturan yang disepakati, memperbaiki kesalahan, dan kembali pada kesepakatan.

LANGKAH PRAKTIS
Pilih tiga aturan inti yang penting bagi keluarga. Bicarakan bersama pasangan atau pengasuh saat anak tidak berada di tengah diskusi. Untuk setiap aturan, sepakati kalimat pengingat, bantuan yang diberikan, dan konsekuensi yang masuk akal.

LATIHAN UNTUK ORANG TUA
Buat catatan singkat selama satu minggu: situasi, respons orang dewasa, apakah aturan diterapkan, dan apa yang perlu diselaraskan. Jika terlanjur bereaksi keras, tenangkan diri, akui kesalahan, minta maaf, lalu jelaskan cara yang akan dicoba berikutnya.

REFLEKSI
Apa satu hal yang sudah berjalan baik? Apa satu respons kecil yang ingin diperbaiki pada kesempatan berikutnya? Ingat, sesuaikan strategi dengan usia dan kebutuhan perkembangan anak. Materi ini bersifat edukatif dan bukan pengganti konsultasi profesional bila keluarga menghadapi masalah perkembangan atau perilaku yang menetap.',
                'referensi'       => 'Sumber utama: UNICEF | Bahan bacaan pendukung PDF: https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf | Sumber: https://www.unicef.org/sop/positive-parenting',
                'durasi_menit'    => 6,
                'quiz'            => [
                    'judul_quiz'        => 'Kuis: Membentuk Rutinitas yang Stabil bagi Anak',
                    'deskripsi'         => 'Evaluasi pemahaman materi: Membentuk Rutinitas yang Stabil bagi Anak.',
                    'batas_waktu_menit' => 10,
                    'min_skor_lulus'    => 70.00,
                    'pertanyaan'        => [
                        [
                            'teks_pertanyaan' => 'Fokus utama dari materi "Membentuk Rutinitas yang Stabil bagi Anak" untuk mengatasi pola asuh yang berubah-ubah adalah...',
                            'pilihan_a'       => 'Menuntut kesempurnaan orang tua di setiap situasi',
                            'pilihan_b'       => 'Membangun konsistensi aturan dan kestabilan respons dalam keluarga',
                            'pilihan_c'       => 'Bergantian antara bersikap sangat keras dan sangat longgar setiap hari',
                            'pilihan_d'       => 'Membiarkan setiap pengasuh menerapkan aturan yang berbeda tanpa diskusi',
                            'kunci_jawaban'   => 'b',
                            'urutan'          => 1,
                        ],
                        [
                            'teks_pertanyaan' => 'Langkah praktis yang paling mendukung keberhasilan "Membentuk Rutinitas yang Stabil bagi Anak" adalah...',
                            'pilihan_a'       => 'Mengambil keputusan secara impulsif sesuai suasana hati orang tua',
                            'pilihan_b'       => 'Menyembunyikan kesalahan orang tua dari anak tanpa pernah meminta maaf',
                            'pilihan_c'       => 'Menyepakati aturan inti dan saling berkoordinasi antara pasangan atau pengasuh',
                            'pilihan_d'       => 'Mengabaikan rutinitas harian agar anak lebih fleksibel',
                            'kunci_jawaban'   => 'c',
                            'urutan'          => 2,
                        ],
                    ],
                ],
            ],
            // MAT057 (Pola Asuh Campuran)
            [
                'judul'           => 'Mengembangkan Komunikasi antara Orang Tua dan Pengasuh',
                'kategori_target' => 'pola_asuh_campuran',
                'tipe_konten'     => 'artikel',
                'url_video'       => null,
                'url_pdf'         => 'https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf',
                'ringkasan'       => 'Menyampaikan informasi dan menyelaraskan pendekatan pengasuhan di rumah.',
                'isi_artikel'     => 'TUJUAN MATERI
Menyampaikan informasi dan menyelaraskan pendekatan pengasuhan di rumah.

MENGAPA HAL INI PENTING
Respons yang berubah-ubah—kadang sangat keras, kadang membiarkan—dapat membuat anak sulit memperkirakan batasan. Konsistensi bukan berarti orang tua tidak pernah salah. Konsistensi berarti keluarga berusaha menerapkan aturan yang disepakati, memperbaiki kesalahan, dan kembali pada kesepakatan.

LANGKAH PRAKTIS
Pilih tiga aturan inti yang penting bagi keluarga. Bicarakan bersama pasangan atau pengasuh saat anak tidak berada di tengah diskusi. Untuk setiap aturan, sepakati kalimat pengingat, bantuan yang diberikan, dan konsekuensi yang masuk akal.

LATIHAN UNTUK ORANG TUA
Buat catatan singkat selama satu minggu: situasi, respons orang dewasa, apakah aturan diterapkan, dan apa yang perlu diselaraskan. Jika terlanjur bereaksi keras, tenangkan diri, akui kesalahan, minta maaf, lalu jelaskan cara yang akan dicoba berikutnya.

REFLEKSI
Apa satu hal yang sudah berjalan baik? Apa satu respons kecil yang ingin diperbaiki pada kesempatan berikutnya? Ingat, sesuaikan strategi dengan usia dan kebutuhan perkembangan anak. Materi ini bersifat edukatif dan bukan pengganti konsultasi profesional bila keluarga menghadapi masalah perkembangan atau perilaku yang menetap.',
                'referensi'       => 'Sumber utama: American Academy of Pediatrics – HealthyChildren | Bahan bacaan pendukung PDF: https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf | Sumber: https://www.healthychildren.org/English/family-life/family-dynamics/communication-discipline/Pages/improving-family-communications.aspx',
                'durasi_menit'    => 6,
                'quiz'            => [
                    'judul_quiz'        => 'Kuis: Mengembangkan Komunikasi antara Orang Tua dan Pengasuh',
                    'deskripsi'         => 'Evaluasi pemahaman materi: Mengembangkan Komunikasi antara Orang Tua dan Pengasuh.',
                    'batas_waktu_menit' => 10,
                    'min_skor_lulus'    => 70.00,
                    'pertanyaan'        => [
                        [
                            'teks_pertanyaan' => 'Fokus utama dari materi "Mengembangkan Komunikasi antara Orang Tua dan Pengasuh" untuk mengatasi pola asuh yang berubah-ubah adalah...',
                            'pilihan_a'       => 'Menuntut kesempurnaan orang tua di setiap situasi',
                            'pilihan_b'       => 'Membangun konsistensi aturan dan kestabilan respons dalam keluarga',
                            'pilihan_c'       => 'Bergantian antara bersikap sangat keras dan sangat longgar setiap hari',
                            'pilihan_d'       => 'Membiarkan setiap pengasuh menerapkan aturan yang berbeda tanpa diskusi',
                            'kunci_jawaban'   => 'b',
                            'urutan'          => 1,
                        ],
                        [
                            'teks_pertanyaan' => 'Langkah praktis yang paling mendukung keberhasilan "Mengembangkan Komunikasi antara Orang Tua dan Pengasuh" adalah...',
                            'pilihan_a'       => 'Mengambil keputusan secara impulsif sesuai suasana hati orang tua',
                            'pilihan_b'       => 'Menyembunyikan kesalahan orang tua dari anak tanpa pernah meminta maaf',
                            'pilihan_c'       => 'Menyepakati aturan inti dan saling berkoordinasi antara pasangan atau pengasuh',
                            'pilihan_d'       => 'Mengabaikan rutinitas harian agar anak lebih fleksibel',
                            'kunci_jawaban'   => 'c',
                            'urutan'          => 2,
                        ],
                    ],
                ],
            ],
            // MAT058 (Pola Asuh Campuran)
            [
                'judul'           => 'Memperbaiki Hubungan Setelah Konflik',
                'kategori_target' => 'pola_asuh_campuran',
                'tipe_konten'     => 'artikel',
                'url_video'       => null,
                'url_pdf'         => 'https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf',
                'ringkasan'       => 'Mengakui kesalahan, meminta maaf, dan membangun kembali interaksi yang positif.',
                'isi_artikel'     => 'TUJUAN MATERI
Mengakui kesalahan, meminta maaf, dan membangun kembali interaksi yang positif.

MENGAPA HAL INI PENTING
Respons yang berubah-ubah—kadang sangat keras, kadang membiarkan—dapat membuat anak sulit memperkirakan batasan. Konsistensi bukan berarti orang tua tidak pernah salah. Konsistensi berarti keluarga berusaha menerapkan aturan yang disepakati, memperbaiki kesalahan, dan kembali pada kesepakatan.

LANGKAH PRAKTIS
Pilih tiga aturan inti yang penting bagi keluarga. Bicarakan bersama pasangan atau pengasuh saat anak tidak berada di tengah diskusi. Untuk setiap aturan, sepakati kalimat pengingat, bantuan yang diberikan, dan konsekuensi yang masuk akal.

LATIHAN UNTUK ORANG TUA
Buat catatan singkat selama satu minggu: situasi, respons orang dewasa, apakah aturan diterapkan, dan apa yang perlu diselaraskan. Jika terlanjur bereaksi keras, tenangkan diri, akui kesalahan, minta maaf, lalu jelaskan cara yang akan dicoba berikutnya.

REFLEKSI
Apa satu hal yang sudah berjalan baik? Apa satu respons kecil yang ingin diperbaiki pada kesempatan berikutnya? Ingat, sesuaikan strategi dengan usia dan kebutuhan perkembangan anak. Materi ini bersifat edukatif dan bukan pengganti konsultasi profesional bila keluarga menghadapi masalah perkembangan atau perilaku yang menetap.',
                'referensi'       => 'Sumber utama: UNICEF | Bahan bacaan pendukung PDF: https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf | Sumber: https://www.unicef.org/asia-pacific/place-for-parents/positive-parenting',
                'durasi_menit'    => 6,
                'quiz'            => [
                    'judul_quiz'        => 'Kuis: Memperbaiki Hubungan Setelah Konflik',
                    'deskripsi'         => 'Evaluasi pemahaman materi: Memperbaiki Hubungan Setelah Konflik.',
                    'batas_waktu_menit' => 10,
                    'min_skor_lulus'    => 70.00,
                    'pertanyaan'        => [
                        [
                            'teks_pertanyaan' => 'Fokus utama dari materi "Memperbaiki Hubungan Setelah Konflik" untuk mengatasi pola asuh yang berubah-ubah adalah...',
                            'pilihan_a'       => 'Menuntut kesempurnaan orang tua di setiap situasi',
                            'pilihan_b'       => 'Membangun konsistensi aturan dan kestabilan respons dalam keluarga',
                            'pilihan_c'       => 'Bergantian antara bersikap sangat keras dan sangat longgar setiap hari',
                            'pilihan_d'       => 'Membiarkan setiap pengasuh menerapkan aturan yang berbeda tanpa diskusi',
                            'kunci_jawaban'   => 'b',
                            'urutan'          => 1,
                        ],
                        [
                            'teks_pertanyaan' => 'Langkah praktis yang paling mendukung keberhasilan "Memperbaiki Hubungan Setelah Konflik" adalah...',
                            'pilihan_a'       => 'Mengambil keputusan secara impulsif sesuai suasana hati orang tua',
                            'pilihan_b'       => 'Menyembunyikan kesalahan orang tua dari anak tanpa pernah meminta maaf',
                            'pilihan_c'       => 'Menyepakati aturan inti dan saling berkoordinasi antara pasangan atau pengasuh',
                            'pilihan_d'       => 'Mengabaikan rutinitas harian agar anak lebih fleksibel',
                            'kunci_jawaban'   => 'c',
                            'urutan'          => 2,
                        ],
                    ],
                ],
            ],
            // MAT059 (Pola Asuh Campuran)
            [
                'judul'           => 'Mengenali Pemicu Emosi dalam Pengasuhan',
                'kategori_target' => 'pola_asuh_campuran',
                'tipe_konten'     => 'video',
                'url_video'       => 'https://www.youtube.com/watch?v=KNrnZag17Ek',
                'url_pdf'         => 'https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf',
                'ringkasan'       => 'Mengenali kondisi pemicu stres dan membangun respons yang lebih terencana.',
                'isi_artikel'     => 'TUJUAN MATERI
Mengenali kondisi pemicu stres dan membangun respons yang lebih terencana.

MENGAPA HAL INI PENTING
Respons yang berubah-ubah—kadang sangat keras, kadang membiarkan—dapat membuat anak sulit memperkirakan batasan. Konsistensi bukan berarti orang tua tidak pernah salah. Konsistensi berarti keluarga berusaha menerapkan aturan yang disepakati, memperbaiki kesalahan, dan kembali pada kesepakatan.

LANGKAH PRAKTIS
Pilih tiga aturan inti yang penting bagi keluarga. Bicarakan bersama pasangan atau pengasuh saat anak tidak berada di tengah diskusi. Untuk setiap aturan, sepakati kalimat pengingat, bantuan yang diberikan, dan konsekuensi yang masuk akal.

LATIHAN UNTUK ORANG TUA
Buat catatan singkat selama satu minggu: situasi, respons orang dewasa, apakah aturan diterapkan, dan apa yang perlu diselaraskan. Jika terlanjur bereaksi keras, tenangkan diri, akui kesalahan, minta maaf, lalu jelaskan cara yang akan dicoba berikutnya.

REFLEKSI
Apa satu hal yang sudah berjalan baik? Apa satu respons kecil yang ingin diperbaiki pada kesempatan berikutnya? Ingat, sesuaikan strategi dengan usia dan kebutuhan perkembangan anak. Materi ini bersifat edukatif dan bukan pengganti konsultasi profesional bila keluarga menghadapi masalah perkembangan atau perilaku yang menetap.',
                'referensi'       => 'Sumber utama: Child Mind Institute | Bahan bacaan pendukung PDF: https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf | Sumber: https://childmind.org/positiveparenting/',
                'durasi_menit'    => 5,
                'quiz'            => [
                    'judul_quiz'        => 'Kuis: Mengenali Pemicu Emosi dalam Pengasuhan',
                    'deskripsi'         => 'Evaluasi pemahaman materi: Mengenali Pemicu Emosi dalam Pengasuhan.',
                    'batas_waktu_menit' => 10,
                    'min_skor_lulus'    => 70.00,
                    'pertanyaan'        => [
                        [
                            'teks_pertanyaan' => 'Fokus utama dari materi "Mengenali Pemicu Emosi dalam Pengasuhan" untuk mengatasi pola asuh yang berubah-ubah adalah...',
                            'pilihan_a'       => 'Menuntut kesempurnaan orang tua di setiap situasi',
                            'pilihan_b'       => 'Membangun konsistensi aturan dan kestabilan respons dalam keluarga',
                            'pilihan_c'       => 'Bergantian antara bersikap sangat keras dan sangat longgar setiap hari',
                            'pilihan_d'       => 'Membiarkan setiap pengasuh menerapkan aturan yang berbeda tanpa diskusi',
                            'kunci_jawaban'   => 'b',
                            'urutan'          => 1,
                        ],
                        [
                            'teks_pertanyaan' => 'Langkah praktis yang paling mendukung keberhasilan "Mengenali Pemicu Emosi dalam Pengasuhan" adalah...',
                            'pilihan_a'       => 'Mengambil keputusan secara impulsif sesuai suasana hati orang tua',
                            'pilihan_b'       => 'Menyembunyikan kesalahan orang tua dari anak tanpa pernah meminta maaf',
                            'pilihan_c'       => 'Menyepakati aturan inti dan saling berkoordinasi antara pasangan atau pengasuh',
                            'pilihan_d'       => 'Mengabaikan rutinitas harian agar anak lebih fleksibel',
                            'kunci_jawaban'   => 'c',
                            'urutan'          => 2,
                        ],
                    ],
                ],
            ],
            // MAT060 (Pola Asuh Campuran)
            [
                'judul'           => 'Menerapkan Disiplin Positif secara Konsisten',
                'kategori_target' => 'pola_asuh_campuran',
                'tipe_konten'     => 'artikel',
                'url_video'       => null,
                'url_pdf'         => 'https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf',
                'ringkasan'       => 'Menggabungkan komunikasi, batasan, dan konsekuensi yang menghormati anak.',
                'isi_artikel'     => 'TUJUAN MATERI
Menggabungkan komunikasi, batasan, dan konsekuensi yang menghormati anak.

MENGAPA HAL INI PENTING
Respons yang berubah-ubah—kadang sangat keras, kadang membiarkan—dapat membuat anak sulit memperkirakan batasan. Konsistensi bukan berarti orang tua tidak pernah salah. Konsistensi berarti keluarga berusaha menerapkan aturan yang disepakati, memperbaiki kesalahan, dan kembali pada kesepakatan.

LANGKAH PRAKTIS
Pilih tiga aturan inti yang penting bagi keluarga. Bicarakan bersama pasangan atau pengasuh saat anak tidak berada di tengah diskusi. Untuk setiap aturan, sepakati kalimat pengingat, bantuan yang diberikan, dan konsekuensi yang masuk akal.

LATIHAN UNTUK ORANG TUA
Buat catatan singkat selama satu minggu: situasi, respons orang dewasa, apakah aturan diterapkan, dan apa yang perlu diselaraskan. Jika terlanjur bereaksi keras, tenangkan diri, akui kesalahan, minta maaf, lalu jelaskan cara yang akan dicoba berikutnya.

REFLEKSI
Apa satu hal yang sudah berjalan baik? Apa satu respons kecil yang ingin diperbaiki pada kesempatan berikutnya? Ingat, sesuaikan strategi dengan usia dan kebutuhan perkembangan anak. Materi ini bersifat edukatif dan bukan pengganti konsultasi profesional bila keluarga menghadapi masalah perkembangan atau perilaku yang menetap.',
                'referensi'       => 'Sumber utama: World Health Organization | Bahan bacaan pendukung PDF: https://www.unicef.org/bhutan/media/2601/file/National%20Parenting%20Education%20Manual.pdf | Sumber: https://www.who.int/publications/b/58002',
                'durasi_menit'    => 8,
                'quiz'            => [
                    'judul_quiz'        => 'Kuis: Menerapkan Disiplin Positif secara Konsisten',
                    'deskripsi'         => 'Evaluasi pemahaman materi: Menerapkan Disiplin Positif secara Konsisten.',
                    'batas_waktu_menit' => 10,
                    'min_skor_lulus'    => 70.00,
                    'pertanyaan'        => [
                        [
                            'teks_pertanyaan' => 'Fokus utama dari materi "Menerapkan Disiplin Positif secara Konsisten" untuk mengatasi pola asuh yang berubah-ubah adalah...',
                            'pilihan_a'       => 'Menuntut kesempurnaan orang tua di setiap situasi',
                            'pilihan_b'       => 'Membangun konsistensi aturan dan kestabilan respons dalam keluarga',
                            'pilihan_c'       => 'Bergantian antara bersikap sangat keras dan sangat longgar setiap hari',
                            'pilihan_d'       => 'Membiarkan setiap pengasuh menerapkan aturan yang berbeda tanpa diskusi',
                            'kunci_jawaban'   => 'b',
                            'urutan'          => 1,
                        ],
                        [
                            'teks_pertanyaan' => 'Langkah praktis yang paling mendukung keberhasilan "Menerapkan Disiplin Positif secara Konsisten" adalah...',
                            'pilihan_a'       => 'Mengambil keputusan secara impulsif sesuai suasana hati orang tua',
                            'pilihan_b'       => 'Menyembunyikan kesalahan orang tua dari anak tanpa pernah meminta maaf',
                            'pilihan_c'       => 'Menyepakati aturan inti dan saling berkoordinasi antara pasangan atau pengasuh',
                            'pilihan_d'       => 'Mengabaikan rutinitas harian agar anak lebih fleksibel',
                            'kunci_jawaban'   => 'c',
                            'urutan'          => 2,
                        ],
                    ],
                ],
            ],
        ];

        foreach ($daftarMateri as $item) {
            $quizData = $item['quiz'] ?? null;
            unset($item['quiz']);

            $materi = Materi::updateOrCreate(
                ['judul' => $item['judul']],
                $item
            );

            if ($quizData) {
                $pertanyaan = $quizData['pertanyaan'] ?? [];
                unset($quizData['pertanyaan']);

                $quiz = Quiz::updateOrCreate(
                    ['id_materi' => $materi->id_materi],
                    $quizData
                );

                foreach ($pertanyaan as $soal) {
                    $quiz->pertanyaan()->updateOrCreate(
                        ['urutan' => $soal['urutan']],
                        $soal
                    );
                }
            }
        }
    }
}
