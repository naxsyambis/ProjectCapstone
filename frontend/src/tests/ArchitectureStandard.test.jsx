import fs from 'node:fs'
import path from 'node:path'
import { render, screen } from '@testing-library/react'
import { MemoryRouter } from 'react-router-dom'
import { describe, it, expect, vi } from 'vitest'
import App from '../App'
import { AuthContext } from '../context/AuthContext'
import { ROLES, ROUTES } from '../utils/constants'
import { getHomePath } from '../utils/navigation'

const SRC_DIR = path.resolve(__dirname, '..')

function getAllSourceFiles(dir) {
  let results = []
  for (const entry of fs.readdirSync(dir, { withFileTypes: true })) {
    const fullPath = path.join(dir, entry.name)
    if (entry.isDirectory()) {
      if (entry.name === 'tests') continue
      results = results.concat(getAllSourceFiles(fullPath))
    } else if (/\.(js|jsx)$/.test(entry.name)) {
      results.push(fullPath)
    }
  }
  return results
}

describe('Standar Penulisan Kode, Routing, & Arsitektur Frontend', () => {
  /**
   * 1. NO HARDCODED URL & RELATIVE/CONFIGURABLE ENDPOINT
   * Memastikan tidak ada URL localhost atau fetch('/api/...') yang hardcoded tanpa env config
   */
it('tidak menggunakan hardcoded http://localhost atau fetch("/api/...") tanpa konfigurasi environment', () => {
    const files = getAllSourceFiles(SRC_DIR)
    const violations = []

    for (const file of files) {
      const relPath = path.relative(SRC_DIR, file).replace(/\\/g, '/')
      const content = fs.readFileSync(file, 'utf-8')

      // Hanya gagal jika ada localhost TANPA fallback dari import.meta.env.VITE_API_BASE_URL
      if (/['"`]https?:\/\/localhost/i.test(content) && !content.includes('VITE_API_BASE_URL')) {
        violations.push(`${relPath}: mengandung hardcoded URL localhost tanpa VITE_API_BASE_URL`)
      }
      if (/fetch\(\s*['"`]\/api\//i.test(content)) {
        violations.push(`${relPath}: mengandung hardcoded absolute fetch("/api/...")`)
      }
    }

    expect(violations).toEqual([])
  })

  /**
   * 2. NO HARDCODED ROLE & CENTRALIZED CONSTANTS (DRY)
   * Memastikan role dan route terpusat di utils/constants.js
   */
  it('menyimpan definisi ROLES dan ROUTES secara terpusat di utils/constants.js', () => {
    expect(ROLES.ADMIN).toBe('admin')
    expect(ROLES.PARENT).toBe('orang_tua')
    expect(ROUTES.DASHBOARD).toBe('/dashboard')
    expect(ROUTES.ADMIN).toBe('/admin')

    // Pastikan helper navigasi memakai konstanta dan mengarahkan role dengan benar
    expect(getHomePath({ role: ROLES.ADMIN })).toBe(ROUTES.ADMIN)
    expect(getHomePath({ role: ROLES.PARENT, profil_lengkap: true })).toBe(ROUTES.DASHBOARD)
    expect(getHomePath({ role: ROLES.PARENT, profil_lengkap: false })).toBe(ROUTES.ONBOARDING)
  })

  /**
   * 3. SUBDIRECTORY DEPLOYMENT COMPATIBILITY
   * Memastikan routing SPA tetap berjalan normal saat di-host di dalam subdirectory (misal /vidyaparent)
   */
  it('aplikasi berjalan normal ketika dijalankan di dalam subdirectory (/vidyaparent)', () => {
    const authMock = {
      user: { nama_lengkap: 'Budi Santoso', role: ROLES.PARENT, profil_lengkap: true },
      hasAssessment: false,
      login: vi.fn(),
      register: vi.fn(),
      logout: vi.fn(),
    }

    render(
      <AuthContext.Provider value={authMock}>
        <MemoryRouter basename="/vidyaparent" initialEntries={['/vidyaparent/login']}>
          <App />
        </MemoryRouter>
      </AuthContext.Provider>
    )

    expect(screen.getByRole('heading', { name: /vidya parent/i })).toBeInTheDocument()
  })

  /**
   * 4. MODULARITY & SEPARATION OF CONCERNS
   * Memastikan pemisahan folder antara presentation (pages/components), API/data layer (api), dan utilities
   */
  it('memiliki struktur arsitektur modular yang memisahkan presentation, API, dan utilities', () => {
    const requiredLayers = ['pages', 'components', 'api', 'context', 'hooks', 'routes', 'utils']
    for (const folder of requiredLayers) {
      const fullPath = path.join(SRC_DIR, folder)
      expect(fs.existsSync(fullPath), `Folder layer '${folder}' harus tersedia`).toBe(true)
    }

    // Pastikan komponen UI dasar tidak melakukan pemanggilan network langsung (fetch/axios)
    const uiFiles = getAllSourceFiles(path.join(SRC_DIR, 'components', 'ui'))
    for (const file of uiFiles) {
      const content = fs.readFileSync(file, 'utf-8')
      expect(content).not.toMatch(/\b(axios|fetch)\b/)
    }
  })
})