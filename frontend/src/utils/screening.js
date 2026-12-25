// Rentang usia (bulan penuh) sesuai dokumen BPSC & PPSC
export const BPSC = { min: 1, maks: 17 }
export const PPSC = { min: 18, maks: 65 }
export const RENTANG_USIA = { min: BPSC.min, maks: PPSC.maks }

export const dalamRentang = (usiaBulan) =>
  usiaBulan != null && usiaBulan >= RENTANG_USIA.min && usiaBulan <= RENTANG_USIA.maks

// 10 -> 'BPSC' | 30 -> 'PPSC' | 0 atau 70 -> null
export function instrumenUntukUsia(usiaBulan) {
  if (!dalamRentang(usiaBulan)) return null
  return usiaBulan <= BPSC.maks ? 'BPSC' : 'PPSC'
}

export function pesanDiLuarRentang(usiaBulan) {
  if (usiaBulan == null) return 'Tanggal lahir anak belum diisi.'
  if (usiaBulan < RENTANG_USIA.min) return 'Screening bisa dimulai saat anak berusia 1 bulan.'
  if (usiaBulan > RENTANG_USIA.maks) return 'Screening BPSC/PPSC hanya untuk anak sampai usia 65 bulan.'
  return ''
}