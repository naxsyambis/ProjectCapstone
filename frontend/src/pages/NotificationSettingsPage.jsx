import { useEffect, useState } from 'react'
import { Link } from 'react-router-dom'
import { ArrowLeft, Mail, Bell, Smartphone, Flag, BookOpen, Smile, TrendingUp, Megaphone, Check } from 'lucide-react'
import { ROUTES } from '../utils/constants'
import {
  deletePushSubscription,
  getNotifSettings,
  saveNotifSettings,
  savePushSubscription,
} from '../api/notifications'
import { isPushSupported, subscribePush, unsubscribePush } from '../utils/push'

const DEFAULTS = {
  channels: { email: true, app: true, push: false },
  topics: { misi: true, belajar: true, screening: true, laporan: true, pengumuman: false },
}

const CHANNELS = [
  { key: 'app', label: 'Notifikasi di aplikasi', desc: 'Tampil saat Anda membuka Vidya Parent.', icon: Bell },
  { key: 'push', label: 'Notifikasi HP', desc: 'Muncul di layar HP atau browser meski aplikasi ditutup.', icon: Smartphone },
  { key: 'email', label: 'Email', desc: 'Dikirim ke alamat email akun Anda.', icon: Mail },
]

const TOPICS = [
  { key: 'misi', label: 'Pengingat Parenting Mission', desc: 'Ingatkan misi mingguan yang belum selesai.', icon: Flag },
  { key: 'belajar', label: 'Pengingat Belajar', desc: 'Lanjutkan materi dan learning path Anda.', icon: BookOpen },
  { key: 'screening', label: 'Jadwal Screening Anak', desc: 'Pengingat untuk screening perkembangan anak.', icon: Smile },
  { key: 'laporan', label: 'Laporan Perkembangan', desc: 'Ringkasan perkembangan berkala.', icon: TrendingUp },
  { key: 'pengumuman', label: 'Pengumuman & Pembaruan', desc: 'Fitur baru dan informasi dari Vidya Parent.', icon: Megaphone },
]

function Switch({ checked, onChange, label, disabled = false }) {
  return (
    <button
      type="button"
      role="switch"
      aria-checked={checked}
      aria-label={label}
      disabled={disabled}
      onClick={() => onChange(!checked)}
      className={`relative inline-flex h-7 w-12 shrink-0 items-center rounded-full transition-colors disabled:cursor-not-allowed disabled:opacity-50 ${
        checked ? 'bg-brand-600' : 'bg-slate-300'
      }`}
    >
      <span
        className={`inline-block size-5 rounded-full bg-white shadow transition-transform ${
          checked ? 'translate-x-6' : 'translate-x-1'
        }`}
      />
    </button>
  )
}

function Row({ icon: Icon, label, desc, checked, onChange, disabled = false }) {
  return (
    <li className="flex items-center gap-4 py-4">
      <span className="flex size-10 shrink-0 items-center justify-center rounded-xl bg-brand-100 text-brand-600">
        <Icon size={20} aria-hidden="true" />
      </span>
      <div className="min-w-0 flex-1">
        <p className="font-medium text-slate-900">{label}</p>
        <p className="text-sm text-slate-500">{desc}</p>
      </div>
      <Switch checked={checked} onChange={onChange} label={label} disabled={disabled} />
    </li>
  )
}

export default function NotificationSettingsPage() {
  const [prefs, setPrefs] = useState(DEFAULTS)
  const [saved, setSaved] = useState(true)
  const [loading, setLoading] = useState(true)
  const [saving, setSaving] = useState(false)
  const [pushBusy, setPushBusy] = useState(false)
  const [error, setError] = useState('')
  const pushSupported = isPushSupported()
  const pushDenied = pushSupported && Notification.permission === 'denied'

  useEffect(() => {
    getNotifSettings()
      .then((data) =>
        setPrefs({
          channels: { ...DEFAULTS.channels, ...data.channels },
          topics: { ...DEFAULTS.topics, ...data.topics },
        }),
      )
      .catch((e) => setError(e.message))
      .finally(() => setLoading(false))
  }, [])

  const toggle = (group, key) => async (value) => {
    if (group === 'channels' && key === 'push') {
      setError('')
      setPushBusy(true)
      try {
        if (value) {
          const sub = await subscribePush()
          await savePushSubscription(sub)
        } else {
          const endpoint = await unsubscribePush()
          if (endpoint) {
            await deletePushSubscription(endpoint).catch(() => {})
          }
        }
        setPrefs((p) => ({ ...p, channels: { ...p.channels, push: value } }))
        setSaved(false)
      } catch (e) {
        setError(e.message || 'Gagal mengatur notifikasi HP.')
      } finally {
        setPushBusy(false)
      }
      return
    }

    setPrefs((p) => ({ ...p, [group]: { ...p[group], [key]: value } }))
    setSaved(false)
  }

  const handleSave = async () => {
    setSaving(true)
    setError('')
    try {
      await saveNotifSettings(prefs)
      setSaved(true)
    } catch (e) {
      setError(e.message)
    } finally {
      setSaving(false)
    }
  }

  const handleReset = () => {
    setPrefs(DEFAULTS)
    setSaved(false)
  }

  return (
    <main className="mx-auto w-full max-w-2xl px-4 py-8">
      <Link
        to={ROUTES.PROFILE}
        className="mb-6 inline-flex items-center gap-2 text-sm font-medium text-slate-600 hover:text-brand-600"
      >
        <ArrowLeft size={18} aria-hidden="true" />
        Kembali ke Profil
      </Link>

      <h1 className="text-2xl font-bold text-slate-900">Pengaturan Notifikasi</h1>
      <p className="mt-1 text-slate-600">Atur kapan dan lewat mana Anda ingin diingatkan.</p>

      {error && (
        <p role="alert" className="mt-4 rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700">
          {error}
        </p>
      )}

      {loading ? (
        <p className="mt-8 text-slate-500">Memuat pengaturan...</p>
      ) : (
        <>
          <section className="mt-6 rounded-2xl border border-slate-100 bg-white px-5 shadow-sm">
            <h2 className="pt-5 text-sm font-semibold uppercase tracking-wide text-slate-500">
              Saluran Notifikasi
            </h2>
            <ul className="divide-y divide-slate-100">
              {CHANNELS.map(({ key, desc, ...item }) => {
                const isPush = key === 'push'
                const pushDesc = !pushSupported
                  ? 'Browser ini tidak mendukung notifikasi HP.'
                  : pushDenied
                    ? 'Izin notifikasi diblokir. Aktifkan melalui pengaturan browser.'
                    : desc

                return (
                  <Row
                    key={key}
                    {...item}
                    desc={isPush ? pushDesc : desc}
                    checked={prefs.channels[key]}
                    disabled={isPush && (pushBusy || !pushSupported)}
                    onChange={toggle('channels', key)}
                  />
                )
              })}
            </ul>
          </section>

          <section className="mt-6 rounded-2xl border border-slate-100 bg-white px-5 shadow-sm">
            <h2 className="pt-5 text-sm font-semibold uppercase tracking-wide text-slate-500">
              Jenis Notifikasi
            </h2>
            <ul className="divide-y divide-slate-100">
              {TOPICS.map(({ key, ...item }) => (
                <Row key={key} {...item} checked={prefs.topics[key]} onChange={toggle('topics', key)} />
              ))}
            </ul>
          </section>

          <div className="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-end">
            <button
              type="button"
              onClick={handleReset}
              className="rounded-xl px-5 py-3 text-sm font-medium text-slate-600 hover:bg-slate-100"
            >
              Kembalikan Default
            </button>
            <button
              type="button"
              onClick={handleSave}
              disabled={saved || saving}
              className="inline-flex items-center justify-center gap-2 rounded-xl bg-brand-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-brand-700 disabled:cursor-default disabled:bg-slate-200 disabled:text-slate-500"
            >
              {saving ? (
                'Menyimpan...'
              ) : saved ? (
                <>
                  <Check size={18} aria-hidden="true" />
                  Tersimpan
                </>
              ) : (
                'Simpan Perubahan'
              )}
            </button>
          </div>
        </>
      )}
    </main>
  )
}