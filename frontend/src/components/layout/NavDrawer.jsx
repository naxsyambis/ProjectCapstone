import Drawer from './Drawer'
import NavContent from './NavContent'

export default function NavDrawer({ open, onClose }) {
  return (
    <Drawer open={open} onClose={onClose} label="Menu utama">
      <NavContent onNavigate={onClose} withCloseSpace />
    </Drawer>
  )
}