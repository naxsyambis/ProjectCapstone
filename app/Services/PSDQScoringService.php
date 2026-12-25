<?php

namespace App\Services;

use App\Models\AssessmentPolaAsuh;
use Illuminate\Support\Facades\DB;

class PSDQScoringService
{
    

    public function calculate(int $assessmentId): AssessmentPolaAsuh
    {
        $assessment = AssessmentPolaAsuh::with('jawaban.pertanyaan')->findOrFail($assessmentId);

        
        $scores = DB::table('jawaban_assessment as ja')
            ->join('pertanyaan_assessment as pa', 'ja.id_pertanyaan_assessment', '=', 'pa.id_pertanyaan_assessment')
            ->where('ja.id_assessment', $assessmentId)
            ->select('pa.gaya_asuh', DB::raw('AVG(ja.skor_item) as rata_skor'))
            ->groupBy('pa.gaya_asuh')
            ->pluck('rata_skor', 'gaya_asuh')
            ->toArray();

        $skorAutoritatif = isset($scores['autoritatif']) ? round((float) $scores['autoritatif'], 2) : 0.00;
        $skorOtoriter    = isset($scores['otoriter']) ? round((float) $scores['otoriter'], 2) : 0.00;
        $skorPermisif    = isset($scores['permisif']) ? round((float) $scores['permisif'], 2) : 0.00;

        $totalSkor = $skorAutoritatif + $skorOtoriter + $skorPermisif;
        if ($totalSkor <= 0) {
            $totalSkor = 1.0;
        }

        
        $bobotA = (int) round(($skorAutoritatif / $totalSkor) * 10);
        $bobotO = (int) round(($skorOtoriter / $totalSkor) * 10);
        $bobotP = 10 - ($bobotA + $bobotO);

        if ($bobotP < 0) {
            $bobotP = 0;
            $bobotA = 10 - $bobotO;
        }

        $kodeKombinasi = "{$bobotA}-{$bobotO}-{$bobotP}";

        
        $evaluasi = $this->evaluateCombination($bobotA, $bobotO, $bobotP, $skorAutoritatif, $skorOtoriter, $skorPermisif);

        $keteranganFormat = sprintf(
            "Kombinasi Profil: %s (%s). %s",
            $kodeKombinasi,
            $evaluasi['judul_profil'],
            $evaluasi['deskripsi']
        );

        $assessment->update([
            'skor_autoritatif' => $skorAutoritatif,
            'skor_otoriter'    => $skorOtoriter,
            'skor_permisif'    => $skorPermisif,
            'gaya_dominan'     => $evaluasi['gaya_dominan'],
            'keterangan'       => $keteranganFormat,
        ]);

        return $assessment->fresh();
    }

    

    public function evaluateCombination(int $a, int $o, int $p, float $rawA, float $rawO, float $rawP): array
    {
        
        
        
        if ($a >= 5) {
            
            if ($a >= 7 && $o <= 2 && $p <= 2) {
                return [
                    'gaya_dominan'    => 'autoritatif',
                    'kategori_target' => 'penguatan_demokratis',
                    'judul_profil'    => 'Autoritatif Unggul (Role Model)',
                    'deskripsi'       => 'Pola asuh Anda sangat ideal dengan komunikasi terbuka, kehangatan emosional, dan batasan yang terstruktur dengan baik.',
                ];
            }

            
            if ($o > $p) {
                return [
                    'gaya_dominan'    => 'autoritatif',
                    'kategori_target' => 'demokratis_tendensi_kontrol',
                    'judul_profil'    => 'Autoritatif dengan Tendensi Kontrol',
                    'deskripsi'       => 'Pola asuh Anda dominan demokratis dan hangat, namun saat berada di bawah tekanan Anda memiliki kecenderungan refleks kontrol keras (otoriter).',
                ];
            }

            
            return [
                'gaya_dominan'    => 'autoritatif',
                'kategori_target' => 'demokratis_tendensi_longgar',
                'judul_profil'    => 'Autoritatf dengan Tendensi Longgar',
                'deskripsi'       => 'Pola asuh Anda penuh kehangatan dan dialogis, namun terkadang kurang tegas dalam menegakkan konsekuensi saat anak menolak.',
            ];
        }

        
        
        

        
        if ($o > $p && $o >= 5) {
            return [
                'gaya_dominan'    => 'otoriter',
                'kategori_target' => 'otoriter_ke_demokratis',
                'judul_profil'    => 'Otoriter Dominan (Kontrol Ketat)',
                'deskripsi'       => 'Pola asuh cenderung menuntut kepatuhan mutlak satu arah dengan minim dialog, serta rentan menggunakan hukuman.',
            ];
        }

        
        if ($p > $o && $p >= 5) {
            return [
                'gaya_dominan'    => 'permisif',
                'kategori_target' => 'permisif_ke_demokratis',
                'judul_profil'    => 'Permisif Dominan (Kelewat Bebas)',
                'deskripsi'       => 'Pola asuh sangat penyayang namun minim aturan dan batasan, sehingga anak rentan kesulitan meregulasi disiplin diri.',
            ];
        }

        
        return [
            'gaya_dominan'    => $o >= $p ? 'otoriter' : 'permisif',
            'kategori_target' => 'pola_asuh_campuran',
            'judul_profil'    => 'Pengasuhan Campuran / Fluktuatif',
            'deskripsi'       => 'Pola asuh cenderung berubah-ubah antara marah keras dan membiarkan, sehingga anak membutuhkan konsistensi batasan yang lebih stabil.',
        ];
    }

    

    public function getTargetCategoryFromAssessment(AssessmentPolaAsuh $assessment): string
    {
        $a = $assessment->skor_autoritatif ?? 0;
        $o = $assessment->skor_otoriter ?? 0;
        $p = $assessment->skor_permisif ?? 0;
        $total = $a + $o + $p;
        if ($total <= 0) return 'penguatan_demokratis';

        $bobotA = (int) round(($a / $total) * 10);
        $bobotO = (int) round(($o / $total) * 10);
        $bobotP = 10 - ($bobotA + $bobotO);

        $eval = $this->evaluateCombination($bobotA, $bobotO, $bobotP, $a, $o, $p);
        return $eval['kategori_target'];
    }

    

    public function getTargetCategory(string $gayaDominan): string
    {
        return match ($gayaDominan) {
            'otoriter'    => 'otoriter_ke_demokratis',
            'permisif'    => 'permisif_ke_demokratis',
            'autoritatif' => 'penguatan_demokratis',
            default       => 'umum',
        };
    }
}
