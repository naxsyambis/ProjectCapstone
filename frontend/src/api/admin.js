import { api } from './client'

export async function getAdminStats() {
  const { data } = await api.get('/admin/stats')
  return data
}

// ---------- Users ----------
export async function getAdminUsers() {
  const { data } = await api.get('/admin/users')
  return data
}
export async function createAdminUser(payload) {
  const { data } = await api.post('/admin/users', payload)
  return data
}
export async function updateAdminUser(id, payload) {
  const { data } = await api.put(`/admin/users/${id}`, payload)
  return data
}
export async function deleteAdminUser(id) {
  const { data } = await api.delete(`/admin/users/${id}`)
  return data
}

// ---------- Materi ----------
export async function getAdminMateri() {
  const { data } = await api.get('/materi')
  return data.data || []
}
export async function createAdminMateri(payload) {
  const { data } = await api.post('/admin/materi', payload)
  return data
}
export async function updateAdminMateri(id, payload) {
  const { data } = await api.put(`/admin/materi/${id}`, payload)
  return data
}
export async function deleteAdminMateri(id) {
  const { data } = await api.delete(`/admin/materi/${id}`)
  return data
}

// ---------- Soal Assessment ----------
export async function getAdminSoalAssessment() {
  const { data } = await api.get('/admin/pertanyaan-assessment')
  return data
}
export async function createAdminSoalAssessment(payload) {
  const { data } = await api.post('/admin/pertanyaan-assessment', payload)
  return data
}
export async function updateAdminSoalAssessment(id, payload) {
  const { data } = await api.put(`/admin/pertanyaan-assessment/${id}`, payload)
  return data
}
export async function deleteAdminSoalAssessment(id) {
  const { data } = await api.delete(`/admin/pertanyaan-assessment/${id}`)
  return data
}

// ---------- Soal Screening ----------
export async function getAdminSoalScreening() {
  const { data } = await api.get('/admin/pertanyaan-screening')
  return data
}
export async function createAdminSoalScreening(payload) {
  const { data } = await api.post('/admin/pertanyaan-screening', payload)
  return data
}
export async function updateAdminSoalScreening(id, payload) {
  const { data } = await api.put(`/admin/pertanyaan-screening/${id}`, payload)
  return data
}
export async function deleteAdminSoalScreening(id) {
  const { data } = await api.delete(`/admin/pertanyaan-screening/${id}`)
  return data
}

// ---------- Hasil (read-only) ----------
export async function getAdminHasilAssessment() {
  const { data } = await api.get('/admin/hasil-assessment')
  return data
}
export async function getAdminHasilScreening() {
  const { data } = await api.get('/admin/hasil-screening')
  return data
}

// ---------- Quiz ----------
export async function getAdminQuiz() {
  const { data } = await api.get('/admin/quiz')
  return data
}
export async function createAdminQuiz(payload) {
  const { data } = await api.post('/admin/quiz', payload)
  return data
}
export async function updateAdminQuiz(id, payload) {
  const { data } = await api.put(`/admin/quiz/${id}`, payload)
  return data
}
export async function deleteAdminQuiz(id) {
  const { data } = await api.delete(`/admin/quiz/${id}`)
  return data
}

// ---------- Misi ----------
export async function getAdminMissions() {
  const { data } = await api.get('/admin/missions')
  return data
}
export async function createAdminMission(payload) {
  const { data } = await api.post('/admin/missions', payload)
  return data
}
export async function updateAdminMission(id, payload) {
  const { data } = await api.put(`/admin/missions/${id}`, payload)
  return data
}
export async function deleteAdminMission(id) {
  const { data } = await api.delete(`/admin/missions/${id}`)
  return data
}