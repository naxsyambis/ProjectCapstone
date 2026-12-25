<?php

namespace Database\Seeders;

use App\Models\Materi;
use App\Models\ParentingMission;
use Illuminate\Database\Seeder;

class AsqSeContentSeeder extends Seeder
{
    /**
     * Seed Misi Parenting usia 0-72 bulan berdasarkan ASQ:SE Intervention Activity Sheets.
     * 9 kelompok usia x 16 aktivitas = 144 misi.
     */
    public function run(): void
    {
        $materiInduk = Materi::firstOrCreate(
            ['judul' => 'Panduan Aktivitas Sosial-Emosional Anak (ASQ:SE)'],
            [
                'kategori_target' => 'umum',
                'tipe_konten'     => 'artikel',
                'ringkasan'       => 'Kumpulan aktivitas harian untuk menstimulasi perkembangan sosial-emosional anak usia 0 hingga 6 tahun.',
                'isi_artikel'     => "## Aktivitas Sosial-Emosional Berbasis Usia\n\nSetiap rentang usia memiliki kebutuhan stimulasi sosial-emosional yang berbeda. Jalankan misi harian secara konsisten bersama anak untuk membangun rasa aman, kemandirian, dan regulasi emosi.",
                'durasi_menit'    => 5,
                'referensi'       => 'ASQ:SE User’s Guide (Squires, Bricker, & Twombly)',
            ]
        );

        foreach ($this->daftarKelompok() as $kelompok) {
            foreach ($kelompok['misi'] as [$judul, $deskripsi, $badge]) {
                ParentingMission::firstOrCreate(
                    ['judul_misi' => $judul],
                    [
                        'id_materi'        => $materiInduk->id_materi,
                        'deskripsi'        => $deskripsi,
                        'poin'             => $kelompok['poin'],
                        'tenggat_hari'     => 1,
                        'badge_reward'     => $badge,
                        'usia_min_bulan'   => $kelompok['usia_min'],
                        'usia_maks_bulan'  => $kelompok['usia_maks'],
                        'sumber_aktivitas' => $kelompok['sumber'],
                    ]
                );
            }
        }
    }

    /**
     * Setiap misi: [judul_misi, deskripsi, badge]
     */
    private function daftarKelompok(): array
    {
        return [
            // 1. Lahir - 6 bulan
            [
                'usia_min' => 0, 'usia_maks' => 5, 'poin' => 10, 'sumber' => 'ASQ:SE 0-6 Bulan',
                'misi' => [
                    ['Menyanyikan Lagu Pengantar Tidur dengan Suara Lembut', 'Nyanyikan lagu nina bobo atau bacakan sajak anak dengan suara pelan dan lembut saat berbicara dengan bayi.', 'Suara Penenang'],
                    ['Menunjukkan Gambar Hitam-Putih pada Bayi', 'Tunjukkan gambar hitam-putih dengan jarak sekitar 8-10 inci (20-25 cm) dari wajah bayi agar ia bisa melihatnya.', 'Mata Pertama'],
                    ['Memperdengarkan Suara-Suara Baru yang Lembut', 'Perdengarkan mainan musik yang tidak terlalu keras atau lonceng lembut agar bayi mengenal suara baru.', 'Telinga Kecil'],
                    ['Kontak Mata, Senyuman, dan Sentuhan Hangat', 'Gendong bayi, tatap matanya, tersenyum, usap lembut, lalu katakan betapa Anda menyayanginya.', 'Ikatan Hangat'],
                    ['Menanggapi Tangisan Bayi dengan Pelukan', 'Saat bayi menangis, angkat dan peluk dia, katakan bahwa Anda mencintainya. Mungkin ia lapar atau tidak nyaman.', 'Pelukan Penenang'],
                    ['Mengajak Bayi Berbicara Saat Rutinitas Harian', 'Ceritakan apa yang dilihat, didengar, dan dirasakan bayi dengan suara lembut saat menyusui, mandi, atau mengganti popok.', 'Teman Bicara Pertama'],
                    ['Membicarakan Hal yang Disukai dan Tidak Disukai Bayi', 'Bicaralah tentang hal yang tampaknya disukai atau tidak disukai bayi, misalnya "Kamu tidak suka suara keras itu, kan?"', 'Pendengar Setia'],
                    ['Berbaring di Lantai, Melihat Dunia dari Sudut Pandang Bayi', 'Baringkan bayi di atas selimut di lantai, lalu ikut berbaring bersamanya dan lihat dunia dari sudut pandangnya.', 'Sejajar dengan Bayi'],
                    ['Mengenalkan Suara dan Tempat Baru dalam Pelukan', 'Perkenalkan suara dan tempat baru kepada bayi dari dalam pelukan Anda yang aman agar harinya menarik.', 'Penjelajah Mungil'],
                    ['Memuji Bayi Sesering Mungkin', 'Katakan pada bayi betapa kuat dan manisnya dia, serta betapa Anda mencintainya.', 'Si Hebat Kecil'],
                    ['Bermain Peekaboo Pertama', 'Mulai permainan sederhana seperti Peekaboo dengan menutupi kepala Anda dengan kain lalu mengintip keluar.', 'Cilukba Ceria'],
                    ['Mengenalkan Benda Aman untuk Dijelajahi', 'Berikan benda sederhana yang aman seperti gelas plastik atau sendok kayu besar agar bayi menjelajahinya. Pastikan keamanannya.', 'Penjelajah Benda'],
                    ['Memasang Gambar Menarik Dekat Tempat Tidur Bayi', 'Letakkan gambar sederhana dari majalah di dekat tempat tidur atau di garis pandang bayi.', 'Galeri Mungil'],
                    ['Membaca Buku Bergambar Sederhana Bersama Bayi', 'Peluk bayi sambil melihat buku bergambar sederhana, lalu bicarakan gambar yang ia lihat.', 'Pembaca Dini'],
                    ['Mempelajari Bahasa Khusus Bayi', 'Kenali cara bayi "berbicara" lewat suara dan gerakan untuk menandakan ia senang, tidak nyaman, atau lapar.', 'Penerjemah Bayi'],
                    ['Mengayun dan Menari Lembut Mengikuti Musik', 'Goyangkan bayi dengan lembut dan menarilah bersamanya mengikuti irama musik.', 'Penari Mungil'],
                ],
            ],

            // 2. 6 - 11 bulan
            [
                'usia_min' => 6, 'usia_maks' => 11, 'poin' => 10, 'sumber' => 'ASQ:SE 6 Bulan',
                'misi' => [
                    ['Membangun Rutinitas Makan, Tidur, dan Mandi Konsisten', 'Terapkan rutinitas makan, tidur, dan ganti popok yang konsisten, serta ceritakan setiap langkahnya agar bayi merasa aman.', 'Penjaga Rutinitas'],
                    ['Mendengarkan Suara-Suara Baru Bersama Bayi', 'Perdengarkan bunyi lonceng, peluit, atau gonggongan anjing, lalu bicarakan apa yang bayi dengar.', 'Pendengar Cermat'],
                    ['Bermain di Lantai Sejajar dengan Bayi', 'Duduk di lantai bersama bayi, mainkan mainan atau buku bersama sambil tertawa dan menikmati waktu berdua.', 'Sahabat Bermain'],
                    ['Menanggapi Tangisan dengan Bisikan dan Pelukan', 'Tanggapi tangisan bayi, bisikkan sesuatu di telinganya, peluk erat, dan buat suara lembut agar ia tahu Anda selalu ada.', 'Selalu Ada'],
                    ['Bermain Peekaboo dan Pat-a-Cake', 'Mainkan Peekaboo dan Pat-a-Cake dengan ceria; bayi akan merespons dengan senyuman dan tawa.', 'Tawa Pertama'],
                    ['Membacakan Buku untuk Bayi', 'Berpelukan sambil menunjukkan gambar dan membicarakan apa yang terlihat. Bayi akan mulai memilih buku favorit.', 'Pecinta Buku Kecil'],
                    ['Mengajak Bayi ke Tempat-Tempat Baru', 'Ajak bayi ke taman atau berbelanja untuk melihat hal-hal baru sambil Anda menjaganya tetap aman.', 'Petualang Cilik'],
                    ['Menempatkan Bayi di Posisi Baru Saat Anda Bekerja', 'Letakkan bayi di area atau posisi baru saat Anda bekerja di rumah agar ia melihat dunia dari sudut pandang berbeda.', 'Sudut Pandang Baru'],
                    ['Belajar Makan Sendiri dengan Potongan Makanan', 'Biarkan bayi menyuapi diri dengan potongan makanan dan bantu ia belajar menggunakan sendok dan cangkir.', 'Si Mandiri Kecil'],
                    ['Menyebut Nama Bayi Saat Beraktivitas', 'Sebut nama bayi saat memakaikan baju atau mengganti popok, misalnya "Ini kaki Dina."', 'Kenal Namaku'],
                    ['Menyediakan Benda Baru untuk Dieksplorasi', 'Sediakan cangkir plastik, sendok kayu besar, atau kain lap basah yang aman untuk dieksplorasi bayi.', 'Penjelajah Benda'],
                    ['Menirukan Ocehan Bayi Secara Bergantian', 'Saat bayi mengeluarkan suara, tirukan suaranya dan lanjutkan percakapan bolak-balik selama mungkin.', 'Dialog Pertama'],
                    ['Menciptakan Lagu dengan Nama Bayi', 'Nyanyikan lagu dan sajak, serta ciptakan lagu dengan nama bayi agar ia merasa istimewa dan dicintai.', 'Lagu Untukku'],
                    ['Bermain Air Saat Mandi dengan Aman', 'Jadikan waktu mandi saat menyenangkan dengan spons, gelas plastik, dan kain lap sebagai mainan. Pastikan keamanannya.', 'Bayi Gembira Mandi'],
                    ['Menari dan Berputar Lembut Bersama Musik', 'Angkat bayi, goyangkan lembut, dan putar di pelukan Anda sambil mencoba berbagai jenis musik.', 'Penari Cilik'],
                    ['Berkunjung ke Teman yang Memiliki Bayi', 'Kunjungi teman yang memiliki bayi atau anak kecil. Tetap dekat dan beri tahu bayi bahwa orang baru ini aman.', 'Teman Baru'],
                ],
            ],

            // 3. 12 - 17 bulan
            [
                'usia_min' => 12, 'usia_maks' => 17, 'poin' => 15, 'sumber' => 'ASQ:SE 12 Bulan',
                'misi' => [
                    ['Menjaga Rutinitas Harian di Rumah', 'Pertahankan rutinitas makan, tidur, ganti popok, dan bermain. Ceritakan apa yang akan dilakukan selanjutnya.', 'Rasa Aman'],
                    ['Menunjukkan Cinta Saat Bangun dan Tidur', 'Tunjukkan betapa Anda mencintainya setiap hari, saat ia bangun pagi dan saat ia tidur malam.', 'Dicintai Setiap Hari'],
                    ['Bermain di Lantai Bersama Anak Setiap Hari', 'Merangkak bersama atau duduk di lantai dan bermain pada ketinggian yang sama dengannya.', 'Waktu Istimewa'],
                    ['Bermain Pat-a-Cake, Peekaboo, dan Petak Umpet', 'Mainkan permainan sederhana atau saling mengejar sambil tertawa dan bersenang-senang bersama.', 'Raja Tawa'],
                    ['Membantu di Dapur dengan Alat Aman', 'Sediakan laci berisi gelas ukur atau sendok besar yang aman agar anak bisa ikut "membantu" saat Anda memasak.', 'Asisten Kecil'],
                    ['Permainan Gelitik yang Lembut', 'Mainkan gelitik lembut dan berhenti segera saat anak menunjukkan ia sudah cukup. Perhatikan sinyalnya.', 'Paham Batas'],
                    ['Menari Mengikuti Irama Musik', 'Menarilah bersama anak, pegang tangannya saat ia membungkuk, lalu tepuk tangan dan puji saat ia menari sendiri.', 'Penari Mungil'],
                    ['Permainan Menebak Nama "Di Mana Rita?"', 'Mainkan permainan menebak nama, misalnya "Di mana Rita?", agar anak mengenal namanya sendiri.', 'Kenal Namaku'],
                    ['Berjalan-jalan ke Taman atau Tempat Bermain', 'Ajak anak ke taman, biarkan ia mengamati anak lain dan bergabung sebentar jika sudah siap.', 'Pengamat Ramah'],
                    ['Permainan Cermin dan Ekspresi Wajah', 'Ajak anak bermain dengan cermin aman, buat ekspresi lucu, dan bicarakan apa yang ia lihat di pantulan.', 'Cermin Ceria'],
                    ['Berputar dan Bergelut Ringan', 'Putar anak dan mainkan permainan bergelut ringan, tetapi berhenti saat ia sudah merasa cukup.', 'Energi Ceria'],
                    ['Membaca Bersama Sebelum Tidur', 'Baca bersama sebelum tidur siang dan tidur malam. Biarkan anak memilih bukunya dan berpelukan.', 'Pelukan Buku'],
                    ['Memberi Pilihan Sederhana pada Anak', 'Berikan pilihan makanan, pakaian, mainan, dan kegiatan sebanyak mungkin agar anak senang membuat pilihan.', 'Pemilih Mandiri'],
                    ['Mengundang Teman Bermain Bayi', 'Undang teman yang memiliki anak kecil dan siapkan mainan cukup banyak, karena konsep berbagi belum dipahami.', 'Tuan Rumah Cilik'],
                    ['Menggelindingkan Bola Bergantian di Lantai', 'Duduk berhadapan dan gelindingkan bola bolak-balik. Tepuk tangan saat anak mendorong atau menangkap bola.', 'Main Bergantian'],
                    ['Mengenal Bagian Tubuh Saat Berpakaian', 'Saat memakaikan baju atau mengganti popok, sebut bagian tubuhnya dan bagian tubuh Anda: "Ini hidung Mama."', 'Kenal Tubuhku'],
                ],
            ],

            // 4. 18 - 23 bulan
            [
                'usia_min' => 18, 'usia_maks' => 23, 'poin' => 15, 'sumber' => 'ASQ:SE 18 Bulan',
                'misi' => [
                    ['Menerapkan Rutinitas Harian yang Konsisten', 'Ceritakan apa yang sedang dan akan dilakukan, serta beri waktu untuk beraktivitas dan waktu untuk bersantai.', 'Penjaga Jadwal'],
                    ['Pelukan dan Ciuman Berkali-kali', 'Berikan pelukan erat, pelukan ringan, ciuman keras, dan ciuman lembut sambil mengatakan Anda sangat mencintainya.', 'Si Penyayang'],
                    ['Permainan Bercanda dan Menggelitik Lembut', 'Mainkan permainan bercanda yang lembut, pastikan anak bisa memberi tanda saat sudah cukup, lalu berpelukan tenang.', 'Tawa Lembut'],
                    ['Pesta Ulang Tahun Pura-Pura Bersama Boneka', 'Adakan pesta pura-pura bersama boneka, buat kue mainan, dan nyanyikan lagu ulang tahun.', 'Imajinasi Hangat'],
                    ['Bergerak dan Berolahraga di Taman', 'Ajak anak berjalan-jalan, ke taman bermain, atau pusat perbelanjaan agar ia banyak bergerak. Pastikan keamanannya.', 'Si Aktif'],
                    ['Tugas Harian Sederhana', 'Beri tugas ringan seperti mengelap meja atau membantu menyapu, lalu puji dengan antusias.', 'Anak Hebat'],
                    ['Bermain Petak Umpet atau Kejar-Kejaran Ringan', 'Mainkan petak umpet atau kejar-kejaran pelan di rumah untuk melatih tawa dan kedekatan.', 'Energi Ceria'],
                    ['Membuat Alat Musik Sederhana dan Menari', 'Buat gendang dari wadah plastik bekas atau alat goyang dari wadah berisi kacang atau beras, lalu menarilah bersama.', 'Musisi Cilik'],
                    ['Mengenal Emosi di Depan Cermin', 'Buat ekspresi wajah senang, sedih, marah, dan konyol di depan cermin sambil menyebutkan nama emosinya.', 'Detektif Emosi'],
                    ['Membantu Menyiapkan Meja Makan', 'Biarkan anak membantu saat waktu makan dengan membawa beberapa barang ke meja atau menyiapkan tempat duduk.', 'Pelayan Cilik'],
                    ['Membuat Tenda atau Tempat Persembunyian', 'Gunakan selimut atau seprai untuk membuat tenda atau tempat rahasia untuk bermain.', 'Penghuni Tenda'],
                    ['Merapikan Mainan Bersama', 'Ajak anak memasukkan mainan ke bak atau kotak besar, lalu tepuk tangan dan puji bantuannya.', 'Pembereskan Cilik'],
                    ['Membuat Perabot Mainan dari Kotak', 'Buat "kompor" dari kotak terbalik, gunakan wadah plastik sebagai panci aman dan sendok kayu untuk mengaduk sup.', 'Arsitek Rumah Mainan'],
                    ['Mengatur Waktu Bermain dengan Anak Lain', 'Atur waktu bermain bersama anak lain, siapkan banyak mainan, dan dampingi anak belajar bermain dengan teman.', 'Teman Bermain'],
                    ['Belajar Makan dengan Sendok dan Cangkir', 'Biarkan anak berlatih makan dengan sendok dan minum dari cangkir anti tumpah. Siap menghadapi tumpahan!', 'Makan Mandiri'],
                    ['Waktu Mendongeng Sebelum Tidur', 'Biarkan anak memilih buku, membantu membalik halaman, dan menyebutkan nama benda yang dilihatnya.', 'Pendongeng Cilik'],
                ],
            ],

            // 5. 24 - 29 bulan
            [
                'usia_min' => 24, 'usia_maks' => 29, 'poin' => 15, 'sumber' => 'ASQ:SE 24 Bulan',
                'misi' => [
                    ['Rutinitas Jelas dan Pemberitahuan Langkah Berikutnya', 'Beri tahu anak apa yang terjadi selanjutnya, misalnya "Setelah menyisir rambut, kita berpakaian."', 'Tahu Urutan'],
                    ['Membuat Aturan Singkat, Sederhana, dan Konsisten', 'Buat aturan yang singkat dan konsisten, dan siap memberikan banyak pengingat karena anak sedang belajar aturan.', 'Pemula Aturan'],
                    ['Waktu Khusus Membaca Setiap Hari', 'Luangkan waktu membaca bersama setiap hari, terutama sebelum tidur siang atau tidur malam, sambil berpelukan.', 'Kutu Buku Cilik'],
                    ['Memuji Hal Baru yang Dipelajari Anak', 'Pujilah dengan kalimat seperti "Kamu sangat membantu" atau "Wah, kamu melakukannya sendiri!"', 'Bangga Diri'],
                    ['Mendampingi Anak Belajar Bergiliran dengan Teman', 'Tetap dekat saat anak bermain dengan teman dan kenalkan konsep bergiliran dengan lembut dan sabar.', 'Belajar Giliran'],
                    ['Memberi Dua Pilihan Sederhana', 'Biarkan anak memilih kaus merah atau biru, atau susu atau jus saat makan siang.', 'Pemilih Cilik'],
                    ['Waktu Bermain dengan Anak Lain dan Istirahat Cukup', 'Sediakan banyak waktu bermain dengan anak lain, tetapi pahami ritme anak dan beri waktu istirahat.', 'Ikut Alur'],
                    ['Melatih Kemandirian di Wastafel dan Saat Berpakaian', 'Letakkan bangku kecil di dekat wastafel agar anak bisa cuci tangan dan sikat gigi, serta biarkan ia memilih dan membantu berpakaian.', 'Mandiri Kecil'],
                    ['Mengikuti Ide Bermain Anak di Lantai', 'Duduk di lantai dan ikuti alur permainan yang dipilih anak tanpa mengarahkan secara kaku.', 'Pemimpin Kecil'],
                    ['Bermain Masak-Masakan Pura-Pura', 'Gunakan gelas, wadah plastik, dan sendok untuk membuat "sup", lalu puji hasil masakan anak.', 'Koki Cilik'],
                    ['Mengagumi Hal-Hal Kecil di Sekitar', 'Luangkan waktu melihat hal kecil bersama anak, seperti rumput di jalan setapak atau burung mematuk biji.', 'Mata Takjub'],
                    ['Menamai Perasaan Anak Saat Emosi Muncul', 'Bantu anak mengenali perasaannya dengan kalimat seperti "Kamu tampak marah" atau "Kamu senang sekali."', 'Paham Perasaan'],
                    ['Permainan Parade atau Ikuti Pemimpin', 'Mainkan Parade atau Ikuti Pemimpin; anak senang meniru Anda dan menjadi pemimpin.', 'Pemimpin Parade'],
                    ['Menghadapi Tantrum dengan Tenang', 'Saat anak mengamuk, tetap tenang dan bicara lembut. Jika memungkinkan, biarkan ia tenang sendiri.', 'Tenang Bersama'],
                    ['Mengungkapkan Cinta Lewat Pelukan dan Sentuhan', 'Katakan betapa Anda mencintainya dengan pelukan, ciuman, dan sentuhan lembut.', 'Penuh Cinta'],
                    ['Mengajarkan Lagu Jari Sederhana', 'Ajarkan lagu sederhana yang dinyanyikan sambil menggerakkan jari, seperti lagu laba-laba kecil.', 'Jari Bernyanyi'],
                ],
            ],

            // 6. 30 - 35 bulan
            [
                'usia_min' => 30, 'usia_maks' => 35, 'poin' => 20, 'sumber' => 'ASQ:SE 30 Bulan',
                'misi' => [
                    ['Membuat Buku "Tentang Aku" dengan Foto Keluarga', 'Tempelkan foto anak, keluarga, dan hewan peliharaan di kertas menjadi buku sederhana.', 'Kenal Keluarga'],
                    ['Menceritakan Kisah Lucu Saat Anak Masih Bayi', 'Ceritakan hal lucu yang dulu dilakukan anak, lalu lihat apakah ia bisa menebak kelanjutan ceritanya.', 'Kisah Masa Kecil'],
                    ['Mengenalkan Foto Keluarga', 'Perlihatkan foto keluarga, bicarakan siapa mereka, dan lihat apakah anak bisa menyebutkan nama orang-orang di foto.', 'Hafal Keluarga'],
                    ['Membahas Perasaan Tokoh dalam Cerita atau Sajak', 'Ceritakan dongeng atau sajak favorit, lalu tanyakan bagaimana perasaan tokoh di dalamnya.', 'Empati Cerita'],
                    ['Memberi Instruksi Dua Langkah Sederhana', 'Beri arahan dua langkah seperti "Masukkan semua balok ke kotak, lalu simpan kotak itu di lemari."', 'Mandiri Dua Langkah'],
                    ['Membantu Memasak dan Membersihkan', 'Libatkan anak mengaduk, menuang tepung ke cangkir, atau menyimpan sendok ke laci. Awasi dengan aman.', 'Koki Pembantu'],
                    ['Menirukan Kata Baru dan Suara Binatang', 'Cobakan kata baru dan suara binatang, lalu lihat apakah anak bisa menirunya.', 'Peniru Ulung'],
                    ['Bermain Kreatif: Krayon, Cat, dan Adonan', 'Dorong menggambar, melukis, bermain adonan mainan, atau menggambar dengan kapur di trotoar.', 'Seniman Cilik'],
                    ['Melatih Kemandirian di Wastafel', 'Letakkan bangku kecil dekat wastafel agar anak bisa cuci tangan dan sikat gigi sendiri.', 'Bersih Mandiri'],
                    ['Membuat Kartu Ekspresi Perasaan Bersama', 'Gambar dan gunting wajah dengan ekspresi marah, frustrasi, dan bahagia, lalu ajak anak menunjuk kartu sesuai perasaannya.', 'Ekspresif'],
                    ['Mengatakan Cinta Setiap Hari', 'Katakan setiap hari bahwa Anda mencintainya, dengan pelukan besar dan kecil serta ciuman besar dan kecil.', 'Hati Penuh'],
                    ['Waktu Khusus Membaca Setiap Hari', 'Baca bersama sebelum tidur malam dan tidur siang sambil berpelukan dan dekat.', 'Waktu Cerita'],
                    ['Mengajarkan Berbagi dengan Contoh', 'Tunjukkan cara berbagi dan puji saat anak berbagi dengan Anda. Jangan berharap terlalu banyak pada usia ini.', 'Belajar Berbagi'],
                    ['Melatih Anak Menyebutkan Nama dan Usia', 'Buat sajak atau lagu tentang namanya, lalu coba lihat apakah ia bisa menyebut nama teman dan gurunya.', 'Aku Tahu Namaku'],
                    ['Bernyanyi dan Menari dengan Alat Musik Buatan', 'Putar berbagai musik dan buat alat musik dari kotak, kaleng sereal, atau wadah yogurt.', 'Band Mini'],
                    ['Bermain di Taman Dekat Anak Lain', 'Ajak anak bermain di taman dekat anak lain. Ia mungkin mengamati dulu sebelum bergabung.', 'Pengamat Berani'],
                ],
            ],

            // 7. 36 - 47 bulan
            [
                'usia_min' => 36, 'usia_maks' => 47, 'poin' => 20, 'sumber' => 'ASQ:SE 36 Bulan',
                'misi' => [
                    ['Menceritakan Kisah Lucu tentang Diri Anak', 'Ceritakan kisah lucu yang pernah dilakukan anak, lalu lihat apakah ia bisa menceritakan kisah lain tentang dirinya.', 'Pencerita Cilik'],
                    ['Mengenali dan Menyebut Emosi Diri dan Orang Lain', 'Dorong anak mengenali dan menyebut emosinya serta emosi anak atau orang dewasa lain.', 'Pengenal Emosi'],
                    ['Bermain dengan Anak Lain di Lingkungan atau Taman', 'Beri kesempatan anak bermain dengan anak lain di sekitar rumah atau taman. Dampingi dengan aman.', 'Teman Sepermainan'],
                    ['Menghargai Teman Khayalan', 'Biarkan anak berbicara dan bermain dengan teman khayalannya, karena ini umum pada usia ini.', 'Imajinatif'],
                    ['Memberi Pilihan di Antara Dua Hal', 'Biarkan anak memilih di antara dua kemeja atau dua camilan.', 'Pemilih Mandiri'],
                    ['Memberi Petunjuk Dua Langkah Saat Beraktivitas', 'Saat memasak atau membersihkan, beri petunjuk seperti "Letakkan panci di wastafel, lalu ambil sendok merah."', 'Pengikut Petunjuk'],
                    ['Menulis Surat atau Pesan untuk Kakek-Nenek', 'Ajak anak mendiktekan hal tentang dirinya untuk ditulis menjadi surat kepada kakek-nenek atau teman.', 'Penulis Surat Cilik'],
                    ['Permainan Bergiliran: Ikuti Pemimpin dan Engklek', 'Mainkan permainan yang melibatkan giliran seperti Ikuti Pemimpin dan Engklek.', 'Giliran Sabar'],
                    ['Bermain Peran Menyelesaikan Konflik dengan Boneka', 'Buat konflik ringan dengan boneka, lalu diskusikan perasaan tokoh dan cara menyelesaikannya.', 'Penyelesai Masalah'],
                    ['Membaca Cerita Lebih Panjang Sebelum Tidur', 'Perpanjang durasi cerita secara bertahap agar anak bisa duduk dan mendengarkan lebih lama.', 'Fokus Tenang'],
                    ['Menyampaikan Cinta dan Pujian Setiap Hari', 'Beri high five, senyuman lebar, tepukan punggung, atau pelukan, dan katakan betapa hebatnya dia.', 'Anak Hebat'],
                    ['Membahas Perasaan Hewan dalam Dongeng', 'Ceritakan Tiga Babi Kecil atau Goldilocks, lalu tanyakan bagaimana perasaan hewan dalam cerita.', 'Empati Dongeng'],
                    ['Boneka Tusuk Es Krim Ekspresi Wajah', 'Gambar dan gunting ekspresi wajah, tempel pada tusuk es krim, lalu biarkan anak memerankan berbagai perasaan.', 'Dalang Perasaan'],
                    ['Mengikuti Ide Bermain Anak', 'Duduk di lantai dan bermain dengan mainan yang anak inginkan serta ikuti ide-idenya.', 'Pemimpin Kecil'],
                    ['Permainan Lampu Merah Lampu Hijau', 'Mainkan permainan seperti Lampu Merah Lampu Hijau untuk melatih mengikuti petunjuk sederhana dan kontrol diri.', 'Patuh Aturan'],
                    ['Bercanda dan Teka-Teki Konyol Bersama', 'Ceritakan lelucon konyol dan teka-teki sederhana, lalu nikmati tawa bersama.', 'Raja Tawa'],
                ],
            ],

            // 8. 48 - 59 bulan
            [
                'usia_min' => 48, 'usia_maks' => 59, 'poin' => 25, 'sumber' => 'ASQ:SE 48 Bulan',
                'misi' => [
                    ['Mengenalkan Satu Kata Emosi Baru Setiap Hari', 'Gunakan gambar, gerakan, dan kata-kata untuk memperkaya kosakata perasaan anak.', 'Kaya Emosi'],
                    ['Kegiatan yang Melibatkan Berbagi', 'Dorong bermain balok, krayon, adonan mainan, atau memerankan cerita bersama anak lain.', 'Si Dermawan'],
                    ['Berkreasi dengan Barang Bekas', 'Sediakan wadah kosong, lem, koran, karet gelang, dan majalah untuk membuat kreasi baru.', 'Kreator Cilik'],
                    ['Menjelajahi Toko, Restoran, atau Perpustakaan', 'Ajak anak ke tempat baru dan bicarakan persamaan dan perbedaan di antara orang-orang.', 'Penjelajah Kota'],
                    ['Membantu Pekerjaan Rumah Tangga', 'Biarkan anak melakukan sebagian kecil tugas, seperti mengosongkan keranjang sampah atau membersihkan remah di meja.', 'Asisten Rumah'],
                    ['Mengenal Aturan Keselamatan di Rumah dan Luar Rumah', 'Diskusikan dengan tenang tentang bahaya stopkontak dan kompor, serta cara menyeberang jalan dan berbicara dengan orang asing.', 'Siaga Aman'],
                    ['Melatih Kemandirian Menyiapkan Kebutuhan Sendiri', 'Biarkan anak membuat roti lapis sederhana atau memilih pakaian untuk esok hari.', 'Mandiri Hebat'],
                    ['Konflik Boneka dan Cara Menyelesaikannya', 'Ciptakan pertengkaran antar boneka, bicarakan perasaan masing-masing, lalu diskusikan solusinya.', 'Juru Damai'],
                    ['Membedakan Khayalan dan Kenyataan', 'Ceritakan dongeng atau lagu anak favorit, lalu bicarakan mana yang khayalan dan mana yang nyata.', 'Detektif Nyata'],
                    ['Pesta Boneka dan Bermain Kelompok', 'Gunakan boneka atau figur mainan untuk pesta, perankan karakter, dan bicarakan perasaan serta tindakan mereka.', 'Sutradara Cilik'],
                    ['Berdiskusi Tentang Cara Mengelola Rasa Marah', 'Bacakan cerita bertema marah dan diskusikan cara positif tokohnya menyelesaikan perbedaan.', 'Kendali Marah'],
                    ['Sesi Mendengarkan Cerita di Perpustakaan', 'Ajak anak ke sesi cerita di perpustakaan agar belajar duduk dalam kelompok dan mendengarkan.', 'Pendengar Kelompok'],
                    ['Membicarakan Aturan Keluarga', 'Bicarakan aturan keluarga, buat singkat, sederhana, dan konsisten, dan siap memberi pengingat.', 'Paham Aturan'],
                    ['Menyediakan Alat Peraga untuk Bermain Peran', 'Sediakan pakaian bekas, kotak, dan peralatan plastik untuk bermain toko, pemadam kebakaran, atau sekolah.', 'Pemain Peran'],
                    ['Pelukan dan Pujian atas Keterampilan Baru', 'Setidaknya sekali sehari, peluk dan puji anak atas kemandirian, kreativitas, mengekspresikan emosi, dan berbagi.', 'Bintang Sehari-hari'],
                    ['Rutinitas Jelas, Waktu Baca, dan Waktu Tenang', 'Buat rutinitas jelas dan beri tahu langkah berikutnya, serta sediakan waktu membaca dan waktu tenang setiap hari.', 'Hari Teratur'],
                ],
            ],

            // 9. 60 - 72 bulan
            [
                'usia_min' => 60, 'usia_maks' => 72, 'poin' => 25, 'sumber' => 'ASQ:SE 60 Bulan',
                'misi' => [
                    ['Lelucon dan Teka-Teki Sederhana', 'Ceritakan lelucon dan teka-teki sederhana, dan tertawalah pada lelucon anak. Semakin konyol semakin baik.', 'Pelawak Cilik'],
                    ['Mengumpulkan Kostum untuk Bermain Peran', 'Kumpulkan kaus, rok, topi bekas, lalu dorong anak memerankan cerita, lagu, dan adegan sekitar.', 'Aktor Cilik'],
                    ['Memberi Kesempatan Memilih Sesering Mungkin', 'Biarkan anak memilih di antara dua atau tiga kemeja, atau pilihan makanan untuk makan siang.', 'Penentu Pilihan'],
                    ['Melakukan Pekerjaan Kecil di Rumah', 'Beri pekerjaan kecil di rumah, lalu puji dan katakan betapa ia sangat membantu.', 'Tangan Terampil'],
                    ['Membantu Menyelesaikan Konflik dengan Kata-Kata', 'Ajarkan anak menggunakan kata-katanya saat berselisih dengan teman, dan boleh meminta bantuan Anda.', 'Juru Bicara Damai'],
                    ['Memberi Waktu Istirahat dan Waktu Sendiri', 'Pastikan anak cukup istirahat, serta punya waktu tenang dan waktu sendiri saat membutuhkannya.', 'Tenang Diri'],
                    ['Permainan Kerja Sama dengan Teman', 'Dorong anak dan temannya membangun tenda dari selimut bekas atau bermain bola bersama.', 'Kolaborator Hebat'],
                    ['Berdiskusi Soal Pilihan "Benar" dan "Salah" dari Cerita', 'Bacakan dongeng tentang benar dan salah, lalu diskusikan pilihan yang dibuat para tokohnya.', 'Bijak Memilih'],
                    ['Memberi Kasih Sayang dan Pujian Setiap Hari', 'Katakan betapa istimewanya anak dengan kasih sayang, pujian, dan pelukan setiap hari.', 'Anak Istimewa'],
                    ['Mengenal Keberagaman Budaya', 'Tunjukkan gambar orang dari berbagai budaya, lalu bicarakan persamaan dan perbedaan dengan keluarga Anda.', 'Sahabat Dunia'],
                    ['Latihan Mengingat Identitas dan Keselamatan Diri', 'Latih anak menyebut tanggal lahir, nomor telepon, nama depan dan belakang, serta apa yang dilakukan jika terpisah di toko.', 'Anak Tangguh'],
                    ['Bermain Board Game atau Kartu dengan Aturan', 'Mainkan permainan papan atau kartu dengan tiga aturan atau lebih untuk melatih kesabaran, giliran, dan sportivitas.', 'Pemain Sportif'],
                    ['Membaca Bersama Sebelum Tidur', 'Luangkan waktu membaca setiap hari sambil berpelukan, terutama sebelum tidur.', 'Pelukan Cerita'],
                    ['Membicarakan Bahaya Nyata dan Bahaya Khayalan', 'Gunakan gambar untuk membicarakan bahaya nyata (api, mobil) dan bahaya khayalan (monster di bawah tempat tidur).', 'Berani Cerdas'],
                    ['Proyek Kardus: Toko, Rumah, atau Panggung Wayang', 'Buat toko, rumah, panggung wayang, atau truk pemadam kebakaran dari kardus bekas bersama anak dan temannya.', 'Arsitek Kardus'],
                    ['Membicarakan Aturan di Rumah dan di Sekolah', 'Ajak anak membicarakan perbedaan aturan di rumah dan sekolah, serta mengapa kita memiliki aturan.', 'Paham Alasan'],
                ],
            ],
        ];
    }
}