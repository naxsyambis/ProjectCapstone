<?php

namespace App\Services;

use App\Models\ScreeningAnak;

class ScreeningScoringService
{
    // Rentang usia (bulan penuh) sesuai dokumen BPSC & PPSC
    public const USIA_MIN_BPSC  = 1;   // 1 bulan 0 hari
    public const USIA_MAKS_BPSC = 17;  // 17 bulan 31 hari
    public const USIA_MAKS_PPSC = 65;  // 65 bulan 31 hari

    public const CUTOFF_BPSC_SUBSKALA = 3;
    public const CUTOFF_PPSC_TOTAL    = 9;
    public const COOLDOWN_HARI        = 30;

    public const SUBSKALA_BPSC = ['irritability', 'inflexibility', 'difficulty_routines'];

    /**
     * Tentukan instrumen dari usia anak (bulan penuh).
     * Mengembalikan null jika di luar rentang (< 1 bulan atau > 65 bulan).
     */
    public static function instrumenUntukUsia(int $usiaBulan): ?string
    {
        if ($usiaBulan < self::USIA_MIN_BPSC || $usiaBulan > self::USIA_MAKS_PPSC) {
            return null;
        }

        return $usiaBulan <= self::USIA_MAKS_BPSC ? 'BPSC' : 'PPSC';
    }

    /**
     * Samakan penulisan subskala BPSC, mis. "Irritability", "difficulty with routines"
     * menjadi irritability / inflexibility / difficulty_routines.
     */
    public static function normalisasiSubskala(?string $subscale): string
    {
        $s = trim(preg_replace('/[^a-z]+/', '_', strtolower((string) $subscale)), '_');

        return match (true) {
            str_contains($s, 'irrit')   => 'irritability',
            str_contains($s, 'inflex')  => 'inflexibility',
            str_contains($s, 'routine') => 'difficulty_routines',
            default                     => $s,
        };
    }

    public function calculate(int $screeningId): ScreeningAnak
    {
        $screening = ScreeningAnak::with('jawaban.pertanyaan')->findOrFail($screeningId);

        return $screening->instrumen_digunakan === 'BPSC'
            ? $this->calculateBPSC($screening)
            : $this->calculatePPSC($screening);
    }

    /**
     * BPSC: 12 item, 3 subskala x 4 item. Jawaban 0/1/2 dijumlah per subskala.
     * Berisiko jika salah satu subskala >= 3.
     */
    private function calculateBPSC(ScreeningAnak $screening): ScreeningAnak
    {
        $skor = array_fill_keys(self::SUBSKALA_BPSC, 0);

        foreach ($screening->jawaban as $jawaban) {
            $subskala = self::normalisasiSubskala($jawaban->pertanyaan?->subscale);
            if (array_key_exists($subskala, $skor)) {
                $skor[$subskala] += (int) $jawaban->skor_item;
            }
        }

        $isAtRisk = max($skor) >= self::CUTOFF_BPSC_SUBSKALA;

        $catatan = $isAtRisk
            ? "Skrining BPSC menunjukkan indikasi risiko pada minimal satu subskala (skor >= 3). "
              . "Iritabilitas: {$skor['irritability']}, Inflexibilitas: {$skor['inflexibility']}, "
              . "Kesulitan rutinitas: {$skor['difficulty_routines']}. "
              . "Disarankan berkonsultasi dengan tenaga profesional/psikolog anak."
            : "Perkembangan sosial-emosional bayi dalam batas aman sesuai BPSC "
              . "(semua subskala < 3). Lanjutkan stimulasi dengan aktivitas parenting yang sesuai.";

        $screening->update([
            'skor_bpsc_irritability'        => $skor['irritability'],
            'skor_bpsc_difficulty_routines' => $skor['difficulty_routines'],
            'skor_bpsc_inflexibility'       => $skor['inflexibility'],
            'skor_ppsc_total'               => null,
            'status_risiko'                 => $isAtRisk ? 'at_risk' : 'aman',
            'rekomendasi'                   => $isAtRisk ? 'rujuk_psikolog' : 'aktivitas_parenting',
            'catatan_klinis'                => $catatan,
        ]);

        return $screening->fresh();
    }

    /**
     * PPSC: 18 item, total 0-36. Berisiko jika total >= 9.
     */
    private function calculatePPSC(ScreeningAnak $screening): ScreeningAnak
    {
        $total = (int) $screening->jawaban->sum('skor_item');
        $isAtRisk = $total >= self::CUTOFF_PPSC_TOTAL;

        $catatan = $isAtRisk
            ? "Skrining PPSC menunjukkan total skor {$total} (>= 9). Disarankan berkonsultasi dengan psikolog klinis anak atau fasilitas tumbuh kembang."
            : "Perkembangan sosial-emosional anak dalam batas aman (total skor {$total} < 9). Terus dampingi dengan misi pengasuhan positif.";

        $screening->update([
            'skor_bpsc_irritability'        => null,
            'skor_bpsc_difficulty_routines' => null,
            'skor_bpsc_inflexibility'       => null,
            'skor_ppsc_total'               => $total,
            'status_risiko'                 => $isAtRisk ? 'at_risk' : 'aman',
            'rekomendasi'                   => $isAtRisk ? 'rujuk_psikolog' : 'aktivitas_parenting',
            'catatan_klinis'                => $catatan,
        ]);

        return $screening->fresh();
    }
}