export function isPushSupported() {
  return (
    typeof window !== 'undefined' &&
    'serviceWorker' in navigator &&
    'PushManager' in window &&
    'Notification' in window
  )
}

function urlBase64ToUint8Array(base64String) {
  const padding = '='.repeat((4 - (base64String.length % 4)) % 4)
  const base64 = (base64String + padding).replace(/-/g, '+').replace(/_/g, '/')
  const rawData = window.atob(base64)
  const outputArray = new Uint8Array(rawData.length)

  for (let i = 0; i < rawData.length; i += 1) {
    outputArray[i] = rawData.charCodeAt(i)
  }
  return outputArray
}

export async function subscribePush() {
  if (!isPushSupported()) {
    throw new Error('Browser ini tidak mendukung notifikasi HP.')
  }

  const vapidKey = import.meta.env.VITE_VAPID_PUBLIC_KEY
  if (!vapidKey) {
    throw new Error('VAPID public key (VITE_VAPID_PUBLIC_KEY) belum dikonfigurasi.')
  }

  const permission = await Notification.requestPermission()
  if (permission !== 'granted') {
    throw new Error('Izin notifikasi ditolak. Aktifkan izin notifikasi di pengaturan browser.')
  }

  await navigator.serviceWorker.register('/sw.js')
  const reg = await navigator.serviceWorker.ready

  let sub = await reg.pushManager.getSubscription()
  if (!sub) {
    sub = await reg.pushManager.subscribe({
      userVisibleOnly: true,
      applicationServerKey: urlBase64ToUint8Array(vapidKey),
    })
  }

  const json = sub.toJSON()
  return {
    endpoint: json.endpoint,
    keys: {
      p256dh: json.keys?.p256dh || '',
      auth: json.keys?.auth || '',
    },
    content_encoding: (PushManager.supportedContentEncodings || ['aesgcm'])[0],
  }
}

export async function unsubscribePush() {
  if (!isPushSupported()) return null

  const reg = await navigator.serviceWorker.getRegistration('/sw.js')
  const sub = await reg?.pushManager?.getSubscription()
  if (!sub) return null

  const { endpoint } = sub
  await sub.unsubscribe()
  return endpoint
}
