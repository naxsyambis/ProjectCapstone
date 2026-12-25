<?php

namespace Database\Seeders;

use App\Models\PertanyaanAssessment;
use Illuminate\Database\Seeder;

class PertanyaanAssessmentSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['nomor_item' => 1,  'gaya_asuh' => 'autoritatif', 'dimensi' => 'support_afeksi',    'teks_pertanyaan' => 'Bapak/Ibu bertanggung jawab atas perasaan dan kebutuhan/keperluan anak Bapak/Ibu.'],
            ['nomor_item' => 2,  'gaya_asuh' => 'otoriter',    'dimensi' => 'koersi_fisik',      'teks_pertanyaan' => 'Bapak/Ibu menggunakan hukuman fisik sebagai cara untuk mendisiplinkan anak.'],
            ['nomor_item' => 3,  'gaya_asuh' => 'autoritatif', 'dimensi' => 'otonomi',           'teks_pertanyaan' => 'Bapak/Ibu terlebih dahulu mempertimbangkan keinginan anak sebelum memintanya melakukan sesuatu.'],
            ['nomor_item' => 4,  'gaya_asuh' => 'otoriter',    'dimensi' => 'hukuman',           'teks_pertanyaan' => 'Bila anak menanyakan mengapa dia harus melakukan sesuatu, Bapak/Ibu menjawab karena Bapak/Ibu yang menyuruh, atau Bapak/Ibu adalah orang tuanya dan hal itu yang Bapak/Ibu inginkan.'],
            ['nomor_item' => 5,  'gaya_asuh' => 'autoritatif', 'dimensi' => 'regulasi',          'teks_pertanyaan' => 'Bapak/Ibu menjelaskan pada anak bagaimana perasaan Bapak/Ibu tentang kelakuannya yang baik dan kelakuannya yang buruk.'],
            ['nomor_item' => 6,  'gaya_asuh' => 'otoriter',    'dimensi' => 'koersi_fisik',      'teks_pertanyaan' => 'Bapak/Ibu menampar anak ketika anak tidak mematuhi aturan.'],
            ['nomor_item' => 7,  'gaya_asuh' => 'autoritatif', 'dimensi' => 'support_afeksi',    'teks_pertanyaan' => 'Bapak/Ibu mendorong anak untuk berbicara mengenai perasaan dan masalah-masalahnya.'],
            ['nomor_item' => 8,  'gaya_asuh' => 'permisif',    'dimensi' => 'indulgensi',        'teks_pertanyaan' => 'Bapak/Ibu merasa kesusahan dalam mendisiplinkan anak.'],
            ['nomor_item' => 9,  'gaya_asuh' => 'autoritatif', 'dimensi' => 'otonomi',           'teks_pertanyaan' => 'Bapak/Ibu mendorong anak untuk menyatakan perasaannya dengan bebas, meskipun dia tidak setuju dengan Bapak/Ibu.'],
            ['nomor_item' => 10, 'gaya_asuh' => 'otoriter',    'dimensi' => 'hukuman',           'teks_pertanyaan' => 'Bapak/Ibu menghukum anak dengan menghilangkan hak kebebasannya, tetapi Bapak/Ibu memberikan sedikit penjelasan (misal menonton TV, bermain dengan teman, atau bermain game).'],
            ['nomor_item' => 11, 'gaya_asuh' => 'autoritatif', 'dimensi' => 'regulasi',          'teks_pertanyaan' => 'Bapak/Ibu memberikan alasan mengapa aturan harus ditaati pada anak.'],
            ['nomor_item' => 12, 'gaya_asuh' => 'autoritatif', 'dimensi' => 'support_afeksi',    'teks_pertanyaan' => 'Bapak/Ibu memberikan kenyamanan dan menunjukkan pengertian ketika anak marah.'],
            ['nomor_item' => 13, 'gaya_asuh' => 'otoriter',    'dimensi' => 'hostilitas_verbal', 'teks_pertanyaan' => 'Bapak/Ibu berteriak atau menghardik ketika anak berlaku tidak pantas atau nakal.'],
            ['nomor_item' => 14, 'gaya_asuh' => 'autoritatif', 'dimensi' => 'support_afeksi',    'teks_pertanyaan' => 'Bapak/Ibu memberikan pujian pada anak ketika melakukan kebaikan.'],
            ['nomor_item' => 15, 'gaya_asuh' => 'permisif',    'dimensi' => 'indulgensi',        'teks_pertanyaan' => 'Bapak/Ibu membiarkan anak melakukan sesuatu yang dapat mencelakai dirinya.'],
            ['nomor_item' => 16, 'gaya_asuh' => 'otoriter',    'dimensi' => 'hostilitas_verbal', 'teks_pertanyaan' => 'Bapak/Ibu bisa meledak dalam kemarahan dan melampiaskan terhadap anak.'],
            ['nomor_item' => 17, 'gaya_asuh' => 'permisif',    'dimensi' => 'indulgensi',        'teks_pertanyaan' => 'Bapak/Ibu lebih sering menggunakan ancaman sebagai bentuk hukuman.'],
            ['nomor_item' => 18, 'gaya_asuh' => 'autoritatif', 'dimensi' => 'otonomi',           'teks_pertanyaan' => 'Bapak/Ibu pertimbangkan pilihan anak dalam merencanakan sesuatu untuk keluarga (misal liburan bersama).'],
            ['nomor_item' => 19, 'gaya_asuh' => 'otoriter',    'dimensi' => 'koersi_fisik',      'teks_pertanyaan' => 'Bapak/Ibu menghukum anak dengan tidak emosi, tetapi memberikan kasih sayang seperti memeluk atau mencium.'],
            ['nomor_item' => 20, 'gaya_asuh' => 'permisif',    'dimensi' => 'indulgensi',        'teks_pertanyaan' => 'Bapak/Ibu menggunakan ancaman untuk menghukum anak dan tidak benar-benar melakukannya.'],
            ['nomor_item' => 21, 'gaya_asuh' => 'autoritatif', 'dimensi' => 'otonomi',           'teks_pertanyaan' => 'Bapak/Ibu menghargai pendapat anak dengan mendorongnya untuk mengemukakannya.'],
            ['nomor_item' => 22, 'gaya_asuh' => 'autoritatif', 'dimensi' => 'otonomi',           'teks_pertanyaan' => 'Bapak/Ibu mengizinkan anak untuk turut andil dalam membuat peraturan dalam keluarga.'],
            ['nomor_item' => 23, 'gaya_asuh' => 'otoriter',    'dimensi' => 'hostilitas_verbal', 'teks_pertanyaan' => 'Bapak/Ibu memarahi dan mengkritik anak supaya dia memperbaiki kelakuannya.'],
            ['nomor_item' => 24, 'gaya_asuh' => 'permisif',    'dimensi' => 'indulgensi',        'teks_pertanyaan' => 'Bapak/Ibu memanjakan anak (misal memakaikan kaos kaki dan sepatu, memakaikan baju, dll).'],
            ['nomor_item' => 25, 'gaya_asuh' => 'autoritatif', 'dimensi' => 'regulasi',          'teks_pertanyaan' => 'Bapak/Ibu memberikan alasan/penjelasan terdahulu pada anak mengapa peraturan harus ditaati.'],
            ['nomor_item' => 26, 'gaya_asuh' => 'otoriter',    'dimensi' => 'hukuman',           'teks_pertanyaan' => 'Bapak/Ibu menggunakan ancaman sebagai bentuk hukuman dengan sedikit atau tanpa pertimbangan.'],
            ['nomor_item' => 27, 'gaya_asuh' => 'autoritatif', 'dimensi' => 'support_afeksi',    'teks_pertanyaan' => 'Bapak/Ibu meluangkan waktu dengan suasana hangat dan akrab dengan anak.'],
            ['nomor_item' => 28, 'gaya_asuh' => 'otoriter',    'dimensi' => 'hukuman',           'teks_pertanyaan' => 'Bapak/Ibu menghukum anak dengan mengurung anak sendirian dengan tidak memberikan penjelasan/sedikit penjelasan.'],
            ['nomor_item' => 29, 'gaya_asuh' => 'autoritatif', 'dimensi' => 'regulasi',          'teks_pertanyaan' => 'Bapak/Ibu membantu anak untuk memahami dampak dan konsekuensi dari kelakuannya dengan cara mendorongnya untuk membicarakan tentang akibat-akibat dari tindakannya sendiri.'],
            ['nomor_item' => 30, 'gaya_asuh' => 'otoriter',    'dimensi' => 'hostilitas_verbal', 'teks_pertanyaan' => 'Secara terang-terangan Bapak/Ibu memarahi atau mengkritik bila kelakuan anak tidak sesuai dengan yang diharapkan.'],
            ['nomor_item' => 31, 'gaya_asuh' => 'autoritatif', 'dimensi' => 'regulasi',          'teks_pertanyaan' => 'Bapak/Ibu menjelaskan konsekuensi dari perilaku yang dilakukan anak.'],
            ['nomor_item' => 32, 'gaya_asuh' => 'otoriter',    'dimensi' => 'koersi_fisik',      'teks_pertanyaan' => 'Bapak/Ibu menampar anak ketika tidak suka dengan apa yang dilakukannya atau dikatakannya.'],
        ];

        foreach ($items as $item) {
            PertanyaanAssessment::updateOrCreate(
                ['nomor_item' => $item['nomor_item']],
                $item
            );
        }
    }
}
