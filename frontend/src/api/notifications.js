import { api } from './client'

export async function getNotifSettings() {
  const { data } = await api.get('/notifikasi/pengaturan')
  return data
}

export async function saveNotifSettings(payload) {
  const { data } = await api.put('/notifikasi/pengaturan', payload)
  return data
}

export async function getNotifications() {
  const { data } = await api.get('/notifikasi')
  return data
}

export async function markRead(id) {
  await api.post(`/notifikasi/${id}/baca`)
}

export async function markAllRead() {
  await api.post('/notifikasi/baca-semua')
}

export async function savePushSubscription(subscription) {
  await api.post('/notifikasi/push-subscribe', subscription)
}

export async function deletePushSubscription(endpoint) {
  await api.post('/notifikasi/push-unsubscribe', { endpoint })
}