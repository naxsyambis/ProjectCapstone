import { useCallback, useEffect, useState } from 'react'
import { Link } from 'react-router-dom'
import { Menu, User } from 'lucide-react'
import NavDrawer from './NavDrawer'
import Sidebar from './Sidebar'
import Avatar from '../ui/Avatar'
import { useAuth } from '../../hooks/useAuth'
import { ROUTES } from '../../utils/constants'
import NotificationBell from './NotificationBell'

export default function Navbar() {
  const [open, setOpen] = useState(false)
  const { user } = useAuth()
  const closeDrawer = useCallback(() => setOpen(false), [])

  // Tutup drawer otomatis kalau layar membesar ke ukuran desktop
  useEffect(() => {
    const mq = window.matchMedia('(min-width: 1024px)')
    const onChange = (e) => e.matches && setOpen(false)
    mq.addEventListener('change', onChange)
    return () => mq.removeEventListener('change', onChange)
  }, [])

  return (
    <>
      {/* Desktop (lg ke atas): sidebar tetap di kiri */}
      <Sidebar />

      {/* Headbar tampil di semua ukuran layar */}
      <header className="sticky top-0 z-30 border-b border-slate-100 bg-white/90 backdrop-blur">
        <nav className="mx-auto grid h-16 max-w-5xl grid-cols-[3rem_1fr_auto] items-center px-4 lg:max-w-none lg:grid-cols-[1fr_auto] lg:px-8">
          {/* Hamburger hanya di mobile & tablet */}
          <button
            type="button"
            aria-label="Buka menu"
            aria-expanded={open}
            onClick={() => setOpen(true)}
            className="flex size-11 items-center justify-center rounded-xl text-slate-700 hover:bg-slate-100 lg:hidden"
          >
            <Menu size={24} />
          </button>

          <Link
            to={ROUTES.HOME}
            className="text-center text-lg font-semibold text-brand-600 lg:text-left"
          >
            Vidya Parent
          </Link>

{user ? (
  <div className="flex items-center gap-1 justify-self-end">
    <NotificationBell />
    <Link to={ROUTES.PROFILE} aria-label="Profil">
      <Avatar name={user.nama_panggilan || user.nama_lengkap} src={user.foto_url} />
    </Link>
  </div>
) : (
  <Link
    to={ROUTES.LOGIN}
    aria-label="Masuk"
    className="flex size-10 items-center justify-center justify-self-end rounded-full bg-slate-200 text-slate-500"
  >
    <User size={20} />
  </Link>
)}
        </nav>
      </header>

      {/* Di LUAR <header>: backdrop-blur membuat elemen fixed di dalamnya terpotong */}
      <div className="lg:hidden">
        <NavDrawer open={open} onClose={closeDrawer} />
      </div>
    </>
  )
}