import { api } from './client'
import { getLatestResult } from './assessment'
import { getChildren } from './children'
import { getMissions } from './missions'

function buildScreeningSummary(children) {
  if (!children.length) {
    return { status: 'belum_pernah', judul: null, sisa_hari: null }
  }

  const jatuhTempo = children.find((c) => c.screening?.status === 'jatuh_tempo')
  if (jatuhTempo) {
    return {
      status: 'jatuh_tempo',
      judul: `Screening ${jatuhTempo.nama}`,
      sisa_hari: 0,
    }
  }

  const sudah = children
    .filter((c) => c.screening?.status === 'selesai')
    .sort((a, b) => (a.screening?.sisa_hari ?? 999) - (b.screening?.sisa_hari ?? 999))

  if (sudah.length > 0) {
    const anak = sudah[0]
    const labelRisiko = anak.screening.status_risiko === 'at_risk' ? 'Perlu perhatian' : 'Aman'
    return {
      status: 'selesai',
      judul: `${anak.nama} • ${labelRisiko}`,
      sisa_hari: anak.screening.sisa_hari,
    }
  }

  return { status: 'belum_pernah', judul: null, sisa_hari: null }
}

/**
 * Ambil data dashboard user.
 * Tidak ada endpoint /dashboard di backend, jadi kita compose dari beberapa endpoint.
 * getDashboard({ hasAssessment }) — parameter hasAssessment dari AuthProvider.
 */
export async function getDashboard({ hasAssessment } = {}) {
  try {
    if (!hasAssessment) {
      return {
        gaya_dominan: null,
        progres_belajar: null,
        screening: { status: 'belum_pernah', judul: null, sisa_hari: null },
        misi_mingguan: { selesai: 0, total: 0 },
        misi_mendatang: [],
        aktivitas_terbaru: [],
      }
    }

    const [assessmentResult, materiRes, children] = await Promise.all([
      getLatestResult().catch(() => null),
      api.get('/materi').catch(() => ({ data: { data: [] } })),
      getChildren().catch(() => []),
    ])

    const missionBoards = await Promise.all(
      children.map((c) => getMissions(c.id_bayi).catch(() => null)),
    )

    const materiList = materiRes.data?.data || []
    const totalMateri = materiList.length
    const selesaiMateri = materiList.filter((m) => {
      const prog = Array.isArray(m.progress) ? m.progress[0] : null
      return (prog?.persentase ?? 0) >= 100
    }).length
    const persenBelajar =
      totalMateri > 0 ? Math.round((selesaiMateri / totalMateri) * 100) : 0

    const materiTerakhir = materiList.find((m) => {
      const prog = Array.isArray(m.progress) ? m.progress[0] : null
      return prog && (prog.persentase ?? 0) > 0 && (prog.persentase ?? 0) < 100
    })

    const boardsAman = missionBoards.filter((b) => b && b.status_screening === 'aman')
    const semuaMisi = boardsAman.flatMap((b) =>
      (b.misi_hari_ini || []).map((m) => ({
        ...m,
        id_bayi: b.bayi.id_bayi,
        nama_anak: b.bayi.nama,
      })),
    )

    const misiSelesai = semuaMisi.filter((m) => m.status === 'selesai').length
    const misiMendatang = semuaMisi
      .filter((m) => m.status !== 'selesai')
      .slice(0, 5)
      .map((m) => ({
        id: `${m.id_bayi}-${m.id_misi}`,
        id_bayi: m.id_bayi,
        judul: children.length > 1 ? `${m.judul} (${m.nama_anak})` : m.judul,
        deskripsi: m.deskripsi,
        ikon: m.ikon,
      }))

    const aktivitas = []

    for (const m of semuaMisi) {
      const waktu = m.tanggal_selesai || m.tanggal_mulai
      if (waktu) {
        aktivitas.push({
          id: `misi-${m.id_bayi}-${m.id_misi}`,
          tipe: 'jurnal',
          judul:
            m.status === 'selesai'
              ? `Menyelesaikan misi "${m.judul}" (${m.nama_anak})`
              : `Memulai misi "${m.judul}" (${m.nama_anak})`,
          waktu,
        })
      }
    }

    for (const c of children) {
      if (c.screening?.terakhir) {
        const label = c.screening.status_risiko === 'at_risk' ? 'Perlu perhatian' : 'Aman'
        aktivitas.push({
          id: `screening-${c.id_bayi}`,
          tipe: 'modul',
          judul: `Screening ${c.nama} selesai (${label})`,
          waktu: c.screening.terakhir,
        })
      }
    }

    for (const m of materiList) {
      const prog = Array.isArray(m.progress) ? m.progress[0] : null
      const waktu = prog?.updated_at || prog?.created_at
      if (prog && waktu) {
        aktivitas.push({
          id: `materi-${m.id_materi}`,
          tipe: 'modul',
          judul:
            (prog.persentase ?? 0) >= 100
              ? `Menyelesaikan materi "${m.judul}"`
              : `Membaca materi "${m.judul}"`,
          waktu,
        })
      }
    }

    aktivitas.sort((a, b) => new Date(b.waktu) - new Date(a.waktu))

    return {
      gaya_dominan: assessmentResult?.gaya_dominan ?? null,
      progres_belajar:
        totalMateri > 0
          ? {
              persen: persenBelajar,
              modul_terakhir: materiTerakhir?.judul ?? null,
            }
          : null,
      screening: buildScreeningSummary(children),
      misi_mingguan: {
        selesai: misiSelesai,
        total: semuaMisi.length,
      },
      misi_mendatang: misiMendatang,
      aktivitas_terbaru: aktivitas.slice(0, 5),
    }
  } catch {
    return {
      gaya_dominan: null,
      progres_belajar: null,
      screening: { status: 'belum_pernah', judul: null, sisa_hari: null },
      misi_mingguan: { selesai: 0, total: 0 },
      misi_mendatang: [],
      aktivitas_terbaru: [],
    }
  }
}
