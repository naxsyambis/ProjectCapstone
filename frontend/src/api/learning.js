import { api } from './client'

const JALUR_LABELS = {
  penguatan_demokratis: 'Penguatan Pola Asuh Autoritatif',
  demokratis_tendensi_kontrol: 'Autoritatif dengan Pengendalian Refleks Kontrol',
  demokratis_tendensi_longgar: 'Autoritatif dengan Penguatan Batasan & Konsekuensi',
  otoriter_ke_demokratis: 'Transisi dari Otoriter menuju Autoritatif',
  permisif_ke_demokratis: 'Transisi dari Permisif menuju Autoritatif',
  pola_asuh_campuran: 'Menstabilkan Pola Asuh Campuran menuju Autoritatif',
  umum: 'Fondasi Parenting Umum',
}

/**
 * Ambil jalur belajar (daftar materi) user sesuai hasil assessment.
 * Route: GET /materi?recommended_only=true
 */
export async function getLearningPath() {
  const { data } = await api.get('/materi', {
    params: { recommended_only: true },
  })
  const list = data.data || []
  const kategori = data.rekomendasi_aktif || 'umum'

  const minggu = list.map((m, i) => {
    const prog = Array.isArray(m.progress) ? m.progress[0] : null
    const persen = prog?.persentase ?? 0
    const status =
      persen >= 100
        ? 'selesai'
        : persen > 0
          ? 'berjalan'
          : i === 0
            ? 'berjalan'
            : 'terkunci'

    return {
      id_materi: m.id_materi,
      urutan: i + 1,
      judul: m.judul,
      subjudul: m.ringkasan || m.deskripsi || '',
      status,
    }
  })

  const selesai = minggu.filter((m) => m.status === 'selesai').length
  const total = minggu.length

  return {
    jalur: {
      kategori_target: kategori,
      judul: JALUR_LABELS[kategori] || JALUR_LABELS.umum,
      gaya_dominan: kategori,
    },
    progres: {
      selesai,
      total,
      persen: total > 0 ? Math.round((selesai / total) * 100) : 0,
    },
    minggu,
  }
}

/**
 * Ambil detail materi tertentu.
 * Route: GET /materi/{id}
 */
export async function getMateri(id) {
  const { data } = await api.get(`/materi/${id}`)
  const prog = Array.isArray(data.progress) ? data.progress[0] : null
  const persen = prog?.persentase ?? 0

  return {
    id_materi: data.id_materi,
    minggu: data.urutan ?? 1,
    judul: data.judul,
    subjudul: data.deskripsi || '',
    kategori_label: data.kategori_target || '',
    penulis: { nama: data.penulis || '', peran: '' },
    gambar_url: data.gambar_url || null,
    durasi_menit: data.durasi_menit || 0,
    diverifikasi_oleh: data.diverifikasi_oleh || null,
    url_video: data.url_video || null,
    ringkasan: data.ringkasan || '',
    poin_penting: data.poin_penting || [],
    pdf: data.url_pdf
      ? { nama: data.judul, ukuran_byte: null, url: data.url_pdf }
      : null,
    isi_artikel: data.isi_artikel || null,
    referensi: data.referensi ? [data.referensi] : [],
    status_progress: persen >= 100 ? 'selesai' : persen > 0 ? 'sedang_belajar' : 'belum_mulai',
    quiz: {
      jumlah_soal: data.quiz?.pertanyaan?.length ?? 5,
      lulus: null,
    },
  }
}

/**
 * Tandai materi sebagai selesai (progress 100%).
 * Route: POST /materi/{id}/progress
 */
export async function markMateriDone(id) {
  await api.post(`/materi/${id}/progress`, { persentase: 100 })
}
