import { useEffect } from 'react'
import NavContent from './NavContent'

export default function Sidebar() {
  // Beri tanda ke <body> supaya konten utama bergeser di desktop (lihat index.css)
  useEffect(() => {
    document.body.classList.add('has-sidebar')
    return () => document.body.classList.remove('has-sidebar')
  }, [])

  return (
    <aside
      aria-label="Menu utama"
      className="fixed inset-y-0 left-0 z-40 hidden w-72 flex-col border-r border-slate-100 bg-surface lg:flex"
    >
      <NavContent />
    </aside>
  )
}