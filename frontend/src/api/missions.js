import { api } from './client'
import { invalidateCache } from '../hooks/useRequest'

const HARI_LABEL = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab']

function buildMingguIni(completedDateStrings, rawMissions) {
  const today = new Date()
  const dayOfWeek = today.getDay() // 0 = Min .. 6 = Sab
  const mondayOffset = dayOfWeek === 0 ? -6 : 1 - dayOfWeek
  const monday = new Date(today.getFullYear(), today.getMonth(), today.getDate() + mondayOffset)

  const completedDates = new Set(
    Array.isArray(completedDateStrings) && completedDateStrings.length > 0
      ? completedDateStrings.map((d) => new Date(`${d}T00:00:00`).toDateString())
      : rawMissions
          .map((m) => (Array.isArray(m.progress) ? m.progress[0]?.tanggal_selesai : null))
          .filter(Boolean)
          .map((iso) => new Date(iso).toDateString()),
  )

  return Array.from({ length: 7 }, (_, i) => {
    const d = new Date(monday.getFullYear(), monday.getMonth(), monday.getDate() + i)
    return {
      label: HARI_LABEL[d.getDay()],
      hari_ini: d.toDateString() === today.toDateString(),
      selesai: completedDates.has(d.toDateString()),
    }
  })
}

/**
 * Ambil misi parenting untuk anak.
 * Route: GET /anak/{id_anak}/missions
 * Backend returns: { anak, status_screening, poin_total, total_misi, data: [...] }
 */
export async function getMissions(idBayi) {
  const { data } = await api.get(`/anak/${idBayi}/missions`)
  const anak = data.anak || {}
  const rawMissions = data.data || []

  const misiHariIni = rawMissions.map((m) => {
    const prog = Array.isArray(m.progress) ? m.progress[0] : null
    let status = 'belum_mulai'
    if (prog) {
      status = prog.tanggal_selesai ? 'selesai' : 'sedang_berjalan'
    }
    return {
      id_misi: m.id_misi,
      judul: m.judul_misi,
      deskripsi: m.deskripsi || '',
      ikon: m.sumber_aktivitas || 'default',
      poin: m.poin || 0,
      status,
      tanggal_mulai: prog?.tanggal_mulai ?? null,
      tanggal_selesai: prog?.tanggal_selesai ?? null,
    }
  })

  const poinTotal =
    typeof data.poin_total === 'number'
      ? data.poin_total
      : misiHariIni.filter((m) => m.status === 'selesai').reduce((acc, m) => acc + m.poin, 0)

  const lencana = Array.isArray(data.lencana)
    ? data.lencana
    : rawMissions
        .filter((m) => m.badge_reward)
        .map((m) => {
          const prog = Array.isArray(m.progress) ? m.progress[0] : null
          const terbuka = Boolean(prog?.tanggal_selesai)
          return {
            id: `badge-${m.id_misi}`,
            nama: m.badge_reward,
            ikon: 'trofi',
            status: terbuka ? 'diraih' : 'terkunci',
            info: terbuka ? 'Misi selesai' : m.judul_misi,
          }
        })

  return {
    bayi: { id_bayi: idBayi, nama: anak.nama || '' },
    status_screening: data.status_screening ?? 'belum_pernah',
    poin_total: poinTotal,
    total_misi: data.total_misi ?? rawMissions.length,
    selesai_total: data.selesai_total ?? 0,
    semua_selesai: Boolean(data.semua_selesai),
    minggu_ini: buildMingguIni(data.tanggal_selesai_minggu_ini, rawMissions),
    misi_hari_ini: misiHariIni,
    lencana,
  }
}

/**
 * Update status misi (mulai atau selesai).
 * Route: POST /anak/{id_anak}/missions/{id_misi}/start
 *        POST /anak/{id_anak}/missions/{id_misi}/complete
 */
export async function updateMission(idBayi, idMisi, aksi) {
  if (aksi === 'mulai') {
    await api.post(`/anak/${idBayi}/missions/${idMisi}/start`)
  } else if (aksi === 'selesai') {
    await api.post(`/anak/${idBayi}/missions/${idMisi}/complete`, { catatan: null })
  }

  invalidateCache()
  const fresh = await getMissions(idBayi)
  const misi = fresh.misi_hari_ini.find((m) => m.id_misi === idMisi)

  return {
    misi,
    minggu_ini: fresh.minggu_ini,
    poin_total: fresh.poin_total,
  }
}
