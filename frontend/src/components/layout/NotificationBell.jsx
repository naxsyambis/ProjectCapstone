import { useCallback, useEffect, useRef, useState } from 'react'
import { Link } from 'react-router-dom'
import { Bell } from 'lucide-react'
import { getNotifications, markAllRead, markRead } from '../../api/notifications'

export default function NotificationBell() {
  const [open, setOpen] = useState(false)
  const [data, setData] = useState({ unread: 0, items: [] })
  const ref = useRef(null)

  const load = useCallback(() => {
    getNotifications()
      .then((result) => setData(result))
      .catch(() => {
        /* abaikan */
      })
  }, [])

  useEffect(() => {
    load()
    const t = setInterval(load, 60000)
    return () => clearInterval(t)
  }, [load])

  useEffect(() => {
    if (!open) return
    const onDown = (e) => {
      if (ref.current && !ref.current.contains(e.target)) setOpen(false)
    }
    document.addEventListener('mousedown', onDown)
    return () => document.removeEventListener('mousedown', onDown)
  }, [open])

  const toggle = () => {
    setOpen((o) => !o)
    if (!open) load()
  }

  const handleItem = async (item) => {
    setOpen(false)
    if (!item.read) {
      await markRead(item.id).catch(() => {})
      load()
    }
  }

  const handleAll = async () => {
    await markAllRead().catch(() => {})
    load()
  }

  return (
    <div ref={ref} className="relative">
      <button
        type="button"
        onClick={toggle}
        aria-label="Notifikasi"
        aria-expanded={open}
        className="relative flex size-10 items-center justify-center rounded-full text-slate-700 hover:bg-slate-100"
      >
        <Bell size={22} />
        {data.unread > 0 && (
          <span className="absolute right-1 top-1 flex min-w-4 items-center justify-center rounded-full bg-red-600 px-1 text-[10px] font-semibold leading-4 text-white">
            {data.unread > 9 ? '9+' : data.unread}
          </span>
        )}
      </button>

      {open && (
        <div className="absolute right-0 top-12 z-50 w-80 max-w-[calc(100vw-2rem)] overflow-hidden rounded-2xl bg-white shadow-xl ring-1 ring-slate-200">
          <div className="flex items-center justify-between border-b border-slate-100 px-4 py-3">
            <p className="font-semibold text-slate-900">Notifikasi</p>
            {data.unread > 0 && (
              <button type="button" onClick={handleAll} className="text-sm font-medium text-brand-600 hover:underline">
                Tandai dibaca
              </button>
            )}
          </div>

          {data.items.length === 0 ? (
            <p className="px-4 py-8 text-center text-sm text-slate-500">Belum ada notifikasi.</p>
          ) : (
            <ul className="max-h-96 divide-y divide-slate-100 overflow-y-auto">
              {data.items.map((item) => (
                <li key={item.id}>
                  <Link
                    to={item.path}
                    onClick={() => handleItem(item)}
                    className={`block px-4 py-3 hover:bg-slate-50 ${item.read ? '' : 'bg-brand-100/40'}`}
                  >
                    <p className="text-sm font-semibold text-slate-900">{item.judul}</p>
                    <p className="mt-0.5 text-sm text-slate-600">{item.pesan}</p>
                    <p className="mt-1 text-xs text-slate-400">
                      {new Date(item.created_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'short' })}
                    </p>
                  </Link>
                </li>
              ))}
            </ul>
          )}
        </div>
      )}
    </div>
  )
}