import { useState, useCallback } from 'react'
import { useParams } from 'react-router-dom'
import { Search, Plus } from 'lucide-react'
import AdminLayout from '../../layouts/AdminLayout'
import AdminTable from '../../components/admin/AdminTable'
import Pagination from '../../components/admin/Pagination'
import ResourceFormModal from '../../components/admin/ResourceFormModal'
import Input from '../../components/ui/Input'
import ConfirmDialog from '../../components/ui/ConfirmDialog'
import Loading from '../../components/feedback/Loading'
import ErrorState from '../../components/feedback/ErrorState'
import NotFoundPage from '../NotFoundPage'
import { useRequest } from '../../hooks/useRequest'
import {
  getAdminUsers,
  createAdminUser,
  updateAdminUser,
  deleteAdminUser,
  getAdminMateri,
  createAdminMateri,
  updateAdminMateri,
  deleteAdminMateri,
  getAdminSoalAssessment,
  createAdminSoalAssessment,
  updateAdminSoalAssessment,
  deleteAdminSoalAssessment,
  getAdminSoalScreening,
  createAdminSoalScreening,
  updateAdminSoalScreening,
  deleteAdminSoalScreening,
  getAdminHasilAssessment,
  getAdminHasilScreening,
  getAdminQuiz,
  createAdminQuiz,
  updateAdminQuiz,
  deleteAdminQuiz,
  getAdminMissions,
  createAdminMission,
  updateAdminMission,
  deleteAdminMission,
} from '../../api/admin'

const UKURAN_HALAMAN = 8

// Opsi dropdown materi untuk form kuis & misi
const muatOpsiMateri = async () => {
  const data = await getAdminMateri()
  return (data || []).map((m) => ({ value: m.id_materi, label: m.judul }))
}

// Konfigurasi tiap resource: kolom tabel, field form, fetcher, dan aksi CRUD.
// Resource tanpa creator/updater/deleter otomatis menjadi read-only.
const RESOURCE_MAP = {
  pengguna: {
    judul: 'Pengguna',
    deskripsi: 'Kelola akun orang tua dan administrator riil dari database.',
    kolom: [
      { key: 'nama', label: 'Nama' },
      { key: 'email', label: 'Email' },
      { key: 'peran', label: 'Peran', tipe: 'badge' },
      { key: 'telepon', label: 'Nomor HP' },
      { key: 'terdaftar', label: 'Terdaftar' },
    ],
    fields: [
      { name: 'nama_lengkap', label: 'Nama Lengkap', required: true },
      { name: 'email', label: 'Email', type: 'email', required: true },
      { name: 'role', label: 'Peran', type: 'select', options: ['orang_tua', 'admin'], required: true },
      { name: 'nomor_hp', label: 'Nomor HP' },
      {
        name: 'password',
        label: 'Password',
        type: 'password',
        hint: 'Wajib saat tambah. Kosongkan saat edit jika tidak diganti (min. 8 karakter).',
      },
    ],
    fetcher: async () => {
      const data = await getAdminUsers()
      return (data || []).map((u) => ({
        id: u.id_user,
        nama: u.nama_lengkap,
        email: u.email,
        peran: u.role,
        telepon: u.nomor_hp || '-',
        terdaftar: u.tanggal_daftar ? new Date(u.tanggal_daftar).toLocaleDateString('id-ID') : '-',
        raw: u,
      }))
    },
    creator: createAdminUser,
    updater: updateAdminUser,
    deleter: deleteAdminUser,
  },

  materi: {
    judul: 'Materi Pembelajaran',
    deskripsi: 'Kelola modul materi edukasi (video, artikel, durasi) di sistem.',
    kolom: [
      { key: 'judul', label: 'Judul', wrap: true },
      { key: 'tipe', label: 'Tipe', tipe: 'badge' },
      { key: 'kategori', label: 'Kategori Sasaran' },
      { key: 'durasi', label: 'Durasi' },
    ],
    fields: [
      { name: 'judul', label: 'Judul', required: true },
      {
        name: 'kategori_target',
        label: 'Kategori Sasaran',
        required: true,
        hint: 'Contoh: otoriter_ke_demokratis, permisif_ke_demokratis, penguatan_demokratis, umum',
      },
      {
        name: 'tipe_konten',
        label: 'Tipe Konten',
        type: 'select',
        options: ['artikel', 'video', 'pdf', 'referensi'],
        required: true,
      },
      { name: 'durasi_menit', label: 'Durasi (menit)', type: 'number' },
      { name: 'url_video', label: 'URL Video (embed YouTube)' },
      { name: 'ringkasan', label: 'Ringkasan', type: 'textarea', rows: 3 },
      { name: 'isi_artikel', label: 'Isi Artikel (Markdown)', type: 'textarea', rows: 8 },
    ],
    fetcher: async () => {
      const data = await getAdminMateri()
      return (data || []).map((m) => ({
        id: m.id_materi,
        judul: m.judul,
        tipe: m.tipe_konten,
        kategori: m.kategori_target,
        durasi: `${m.durasi_menit || 5} menit`,
        raw: m,
      }))
    },
    creator: createAdminMateri,
    updater: updateAdminMateri,
    deleter: deleteAdminMateri,
  },

  kuis: {
    judul: 'Kuis Evaluasi',
    deskripsi: 'Kelola kuis pemahaman dan kelulusan untuk setiap materi edukasi.',
    kolom: [
      { key: 'judul', label: 'Judul Kuis', wrap: true },
      { key: 'materi', label: 'Materi Pembelajaran', wrap: true },
      { key: 'jumlah_soal', label: 'Jumlah Soal' },
      { key: 'min_skor', label: 'Batas Lulus' },
    ],
    fields: [
      {
        name: 'id_materi',
        label: 'Materi Pembelajaran',
        type: 'select',
        loadOptions: muatOpsiMateri,
        required: true,
        hint: 'Satu materi hanya boleh punya satu kuis.',
      },
      { name: 'judul_quiz', label: 'Judul Kuis', required: true },
      { name: 'deskripsi', label: 'Deskripsi', type: 'textarea', rows: 3 },
      { name: 'batas_waktu_menit', label: 'Batas Waktu (menit)', type: 'number' },
      { name: 'min_skor_lulus', label: 'Skor Minimal Lulus (0-100)', type: 'number', required: true },
    ],
    fetcher: async () => {
      const data = await getAdminQuiz()
      return (data || []).map((q) => ({
        id: q.id_quiz,
        judul: q.judul_quiz,
        materi: q.materi?.judul || `Materi #${q.id_materi}`,
        jumlah_soal: `${q.pertanyaan_count ?? (q.pertanyaan ? q.pertanyaan.length : 0)} Soal`,
        min_skor: `${q.min_skor_lulus || 70}%`,
        raw: q,
      }))
    },
    creator: createAdminQuiz,
    updater: updateAdminQuiz,
    deleter: deleteAdminQuiz,
  },

  misi: {
    judul: 'Misi Parenting (ASQ:SE-2)',
    deskripsi: 'Daftar misi harian orang tua berdasarkan rentang usia perkembangan anak.',
    kolom: [
      { key: 'judul', label: 'Judul Misi', wrap: true },
      { key: 'materi', label: 'Terkait Materi', wrap: true },
      { key: 'usia', label: 'Rentang Usia' },
      { key: 'poin', label: 'Reward' },
      { key: 'badge', label: 'Lencana' },
    ],
    fields: [
      { name: 'id_materi', label: 'Terkait Materi', type: 'select', loadOptions: muatOpsiMateri, required: true },
      { name: 'judul_misi', label: 'Judul Misi', required: true },
      { name: 'deskripsi', label: 'Deskripsi', type: 'textarea', rows: 4 },
      { name: 'poin', label: 'Poin', type: 'number', required: true },
      { name: 'tenggat_hari', label: 'Tenggat (hari)', type: 'number' },
      { name: 'badge_reward', label: 'Lencana Reward' },
      { name: 'usia_min_bulan', label: 'Usia Minimum (bulan)', type: 'number', required: true },
      { name: 'usia_maks_bulan', label: 'Usia Maksimum (bulan)', type: 'number', required: true },
      { name: 'sumber_aktivitas', label: 'Sumber Aktivitas' },
    ],
    fetcher: async () => {
      const data = await getAdminMissions()
      return (data || []).map((m) => ({
        id: m.id_misi,
        judul: m.judul_misi,
        materi: m.materi?.judul || `Materi #${m.id_materi}`,
        usia: `${m.usia_min_bulan} - ${m.usia_maks_bulan} bulan`,
        poin: `${m.poin} Poin`,
        badge: m.badge_reward || '-',
        raw: m,
      }))
    },
    creator: createAdminMission,
    updater: updateAdminMission,
    deleter: deleteAdminMission,
  },

  'soal-assessment': {
    judul: 'Soal Assessment Pola Asuh (PSDQ-SF)',
    deskripsi: 'Daftar 32 butir instrumen PSDQ-SF yang aktif di sistem.',
    kolom: [
      { key: 'nomor', label: 'No' },
      { key: 'pernyataan', label: 'Pernyataan', wrap: true },
      { key: 'gaya', label: 'Gaya Pengasuhan', tipe: 'badge' },
      { key: 'dimensi', label: 'Dimensi' },
    ],
    fields: [
      { name: 'nomor_item', label: 'Nomor Item', type: 'number', required: true },
      { name: 'teks_pertanyaan', label: 'Pernyataan', type: 'textarea', rows: 3, required: true },
      {
        name: 'gaya_asuh',
        label: 'Gaya Pengasuhan',
        type: 'select',
        options: ['autoritatif', 'otoriter', 'permisif'],
        required: true,
      },
      {
        name: 'dimensi',
        label: 'Dimensi',
        type: 'select',
        options: ['support_afeksi', 'regulasi', 'otonomi', 'koersi_fisik', 'hostilitas_verbal', 'hukuman', 'indulgensi'],
        required: true,
      },
    ],
    fetcher: async () => {
      const data = await getAdminSoalAssessment()
      return (data || []).map((s) => ({
        id: s.id_pertanyaan_assessment,
        nomor: s.nomor_item,
        pernyataan: s.teks_pertanyaan,
        gaya: s.gaya_asuh,
        dimensi: s.dimensi,
        raw: s,
      }))
    },
    creator: createAdminSoalAssessment,
    updater: updateAdminSoalAssessment,
    deleter: deleteAdminSoalAssessment,
  },

  'soal-screening': {
    judul: 'Soal Skrining Sosial-Emosional',
    deskripsi: 'Butir instrumen skrining BPSC (<18 bulan) dan PPSC (18–65 bulan).',
    kolom: [
      { key: 'instrumen', label: 'Instrumen', tipe: 'badge' },
      { key: 'nomor', label: 'No' },
      { key: 'pernyataan', label: 'Pernyataan', wrap: true },
      { key: 'subskala', label: 'Subskala' },
    ],
    fields: [
      { name: 'instrumen', label: 'Instrumen', type: 'select', options: ['BPSC', 'PPSC'], required: true },
      { name: 'nomor_item', label: 'Nomor Item', type: 'number', required: true },
      {
        name: 'subscale',
        label: 'Subskala',
        required: true,
        hint: 'BPSC: irritability, difficulty_routines, inflexibility. PPSC: externalizing, attention, internalizing, parenting_challenges',
      },
      { name: 'teks_pertanyaan', label: 'Pernyataan', type: 'textarea', rows: 3, required: true },
    ],
    fetcher: async () => {
      const data = await getAdminSoalScreening()
      return (data || []).map((s) => ({
        id: s.id_pertanyaan_screening,
        instrumen: s.instrumen,
        nomor: s.nomor_item,
        pernyataan: s.teks_pertanyaan,
        subskala: s.subscale,
        raw: s,
      }))
    },
    creator: createAdminSoalScreening,
    updater: updateAdminSoalScreening,
    deleter: deleteAdminSoalScreening,
  },

  // Hasil = data milik pengguna, sengaja read-only
  'hasil-assessment': {
    judul: 'Riwayat Hasil Assessment',
    deskripsi: 'Data hasil asesmen pola asuh orang tua dari database.',
    kolom: [
      { key: 'pengguna', label: 'Pengguna' },
      { key: 'gaya', label: 'Gaya Dominan', tipe: 'badge' },
      { key: 'autoritatif', label: 'Skor Autoritatif' },
      { key: 'otoriter', label: 'Skor Otoriter' },
      { key: 'permisif', label: 'Skor Permisif' },
      { key: 'tanggal', label: 'Tanggal' },
    ],
    fetcher: async () => {
      const data = await getAdminHasilAssessment()
      return (data || []).map((h) => ({
        id: h.id_assessment,
        pengguna: h.user?.nama_lengkap || `User #${h.id_user}`,
        gaya: h.gaya_dominan,
        autoritatif: h.skor_autoritatif,
        otoriter: h.skor_otoriter,
        permisif: h.skor_permisif,
        tanggal: h.tanggal_assessment ? new Date(h.tanggal_assessment).toLocaleDateString('id-ID') : '-',
      }))
    },
  },

  'hasil-screening': {
    judul: 'Riwayat Hasil Screening',
    deskripsi: 'Data hasil skrining sosial-emosional anak dari database.',
    kolom: [
      { key: 'anak', label: 'Nama Anak' },
      { key: 'instrumen', label: 'Instrumen', tipe: 'badge' },
      { key: 'usia', label: 'Usia Saat Skrining' },
      { key: 'status', label: 'Status Risiko', tipe: 'badge' },
      { key: 'rekomendasi', label: 'Rekomendasi' },
      { key: 'tanggal', label: 'Tanggal' },
    ],
    fetcher: async () => {
      const data = await getAdminHasilScreening()
      return (data || []).map((s) => ({
        id: s.id_screening,
        anak: s.anak?.nama || `Anak #${s.id_anak}`,
        instrumen: s.instrumen_digunakan,
        usia: `${s.usia_anak_saat_screening} bulan`,
        status: s.status_risiko,
        rekomendasi: s.rekomendasi === 'rujuk_psikolog' ? 'Rujuk Psikolog' : 'Aktivitas Harian',
        tanggal: s.tanggal_screening ? new Date(s.tanggal_screening).toLocaleDateString('id-ID') : '-',
      }))
    },
  },
}

// Ambil pesan error dari response Laravel (validasi 422 dan lainnya)
function pesanError(err, fallback) {
  const data = err?.response?.data
  if (data?.errors) return Object.values(data.errors).flat().join(' ')
  return data?.message || err?.message || fallback
}

function RealResourceView({ resourceKey, config }) {
  const [query, setQuery] = useState('')
  const [page, setPage] = useState(1)
  const [hapusItem, setHapusItem] = useState(null)
  const [deleting, setDeleting] = useState(false)
  const [formState, setFormState] = useState(null) // null | { mode: 'create' | 'edit', row? }
  const [saving, setSaving] = useState(false)
  const [formError, setFormError] = useState('')

  const request = useCallback(() => config.fetcher(), [config])
  const { data: baris = [], loading, error, retry } = useRequest(request, `admin-res-${resourceKey}`)

  // Pencarian: abaikan key 'raw' dan 'id'
  const q = query.trim().toLowerCase()
  const cocok = q
    ? (baris || []).filter((row) =>
        Object.entries(row).some(([k, v]) => k !== 'raw' && k !== 'id' && String(v).toLowerCase().includes(q)),
      )
    : baris || []

  const lastPage = Math.max(1, Math.ceil(cocok.length / UKURAN_HALAMAN))
  const halaman = Math.min(page, lastPage)
  const tampil = cocok.slice((halaman - 1) * UKURAN_HALAMAN, halaman * UKURAN_HALAMAN)

  const konfirmasiHapus = async () => {
    if (!config.deleter || !hapusItem) return
    setDeleting(true)
    try {
      await config.deleter(hapusItem.id)
      setHapusItem(null)
      retry()
    } catch (err) {
      alert(pesanError(err, 'Gagal menghapus data.'))
    } finally {
      setDeleting(false)
    }
  }

  const bukaForm = (state) => {
    setFormError('')
    setFormState(state)
  }

  const simpan = async (values) => {
    setSaving(true)
    setFormError('')
    try {
      if (formState.mode === 'create') {
        // Buang field kosong supaya tidak mengirim string kosong
        const payload = {}
        Object.keys(values).forEach((k) => {
          if (values[k] !== '' && values[k] !== null && values[k] !== undefined) payload[k] = values[k]
        })
        await config.creator(payload)
      } else {
        // Edit: kirim hanya field yang berubah
        const raw = formState.row.raw || {}
        const payload = {}
        config.fields.forEach(({ name }) => {
          if (String(values[name] ?? '') !== String(raw[name] ?? '')) payload[name] = values[name]
        })
        if (Object.keys(payload).length === 0) {
          setFormState(null)
          return
        }
        await config.updater(formState.row.id, payload)
      }
      setFormState(null)
      retry()
    } catch (err) {
      setFormError(pesanError(err, 'Gagal menyimpan data.'))
    } finally {
      setSaving(false)
    }
  }

  // Nama aksi harus sesuai AdminTable: 'ubah' dan 'hapus'
  const aksi = [config.updater && 'ubah', config.deleter && 'hapus'].filter(Boolean)

  return (
    <AdminLayout title={config.judul}>
      <div className="mx-auto max-w-6xl">
        <p className="text-slate-600">{config.deskripsi}</p>

        {loading && <Loading text="Memuat data dari database..." />}
        {error && (
          <div className="mt-6">
            <ErrorState message={error} onRetry={retry} />
          </div>
        )}

        {!loading && !error && (
          <>
            <div className="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
              <div className="w-full sm:max-w-xs">
                <Input
                  icon={Search}
                  placeholder={`Cari ${config.judul.toLowerCase()}...`}
                  value={query}
                  onChange={(e) => {
                    setQuery(e.target.value)
                    setPage(1)
                  }}
                  aria-label={`Cari di ${config.judul}`}
                />
              </div>

              {config.creator && (
                <button
                  type="button"
                  onClick={() => bukaForm({ mode: 'create' })}
                  className="inline-flex items-center justify-center gap-2 rounded-lg bg-brand-600 px-4 py-2 font-semibold text-white hover:opacity-90"
                >
                  <Plus size={18} aria-hidden="true" />
                  Tambah
                </button>
              )}
            </div>

            <div className="mt-4">
              <AdminTable
                kolom={config.kolom}
                baris={tampil}
                aksi={aksi}
                onEdit={(row) => bukaForm({ mode: 'edit', row })}
                onDelete={(row) => setHapusItem(row)}
              />
            </div>

            {lastPage > 1 && (
              <div className="mt-4">
                <Pagination page={halaman} lastPage={lastPage} total={cocok.length} onPageChange={setPage} />
              </div>
            )}
          </>
        )}

        {formState && (
          <ResourceFormModal
            key={formState.row?.id ?? 'baru'}
            title={formState.mode === 'edit' ? `Ubah ${config.judul}` : `Tambah ${config.judul}`}
            fields={config.fields}
            initial={formState.mode === 'edit' ? { ...formState.row.raw, password: '' } : {}}
            saving={saving}
            error={formError}
            onSubmit={simpan}
            onCancel={() => setFormState(null)}
          />
        )}

        <ConfirmDialog
          open={Boolean(hapusItem)}
          loading={deleting}
          title="Hapus Data"
          description={`Apakah Anda yakin ingin menghapus data "${hapusItem?.nama || hapusItem?.judul || 'item ini'}"? Tindakan ini tidak dapat dibatalkan.`}
          confirmLabel="Hapus"
          onConfirm={konfirmasiHapus}
          onCancel={() => setHapusItem(null)}
        />
      </div>
    </AdminLayout>
  )
}

export default function AdminResourcePage() {
  const { resource } = useParams()
  const config = RESOURCE_MAP[resource]

  if (!config) return <NotFoundPage />
  return <RealResourceView key={resource} resourceKey={resource} config={config} />
}