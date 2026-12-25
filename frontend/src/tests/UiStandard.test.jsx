import { render, screen } from '@testing-library/react'
import userEvent from '@testing-library/user-event'
import { MemoryRouter } from 'react-router-dom'
import { axe } from 'vitest-axe'
import { describe, it, expect, vi } from 'vitest'
import { AuthContext } from '../context/AuthContext'
import LoginPage from '../pages/LoginPage'
import RegisterPage from '../pages/RegisterPage'
import Navbar from '../components/layout/Navbar'
import Button from '../components/ui/Button'

const mockAuthValue = {
  user: null,
  hasAssessment: false,
  login: vi.fn(),
  register: vi.fn(),
  logout: vi.fn(),
}

function renderWithProviders(ui) {
  return render(
    <AuthContext.Provider value={mockAuthValue}>
      <MemoryRouter>{ui}</MemoryRouter>
    </AuthContext.Provider>
  )
}

describe('Standar User Interface (UI) - Vidya Parent', () => {
  /**
   * 1. STANDAR WCAG 2.1 (Accessibility Audit Otomatis)
   * Memastikan tidak ada pelanggaran label form, struktur heading, tombol tanpa nama, & atribut ARIA
   */
it('halaman Login memenuhi standar aksesibilitas WCAG (zero violations)', async () => {
    const { container } = renderWithProviders(<LoginPage />)
    const results = await axe(container)
    expect(results).toHaveNoViolations()
  })

  it('halaman Register memenuhi standar aksesibilitas WCAG (zero violations)', async () => {
    const { container } = renderWithProviders(<RegisterPage />)
    const results = await axe(container)
    expect(results).toHaveNoViolations()
  })

  /**
   * 2. STANDAR ISO 9241-110 (Error Tolerance & Clear Validation Feedback)
   * Memastikan form menolak input kosong/tidak valid dan menampilkan pesan error dengan role="alert"
   */
  it('menampilkan pesan error validasi yang jelas dan terhubung dengan aria-invalid saat form kosong', async () => {
    const user = userEvent.setup()
    renderWithProviders(<LoginPage />)

    const submitBtn = screen.getByRole('button', { name: /masuk/i })
    await user.click(submitBtn)

    const emailInput = screen.getByLabelText(/alamat email/i)
    const passwordInput = screen.getByLabelText(/kata sandi/i, { selector: 'input' })

    expect(emailInput).toHaveAttribute('aria-invalid', 'true')
    expect(passwordInput).toHaveAttribute('aria-invalid', 'true')
    expect(await screen.findAllByRole('alert')).not.toHaveLength(0)
  })

  /**
   * 3. STANDAR NIELSEN HEURISTICS (Visibility of System Status & Operability)
   * Memastikan tombol menampilkan status loading dan fitur toggle visibility password bekerja
   */
  it('menampilkan status loading pada Button dan toggle tampil/sembunyi kata sandi berfungsi', async () => {
    const user = userEvent.setup()

    // Cek state loading tombol
    const { rerender } = render(<Button loading>Simpan</Button>)
    const btn = screen.getByRole('button')
    expect(btn).toBeDisabled()
    expect(btn).toHaveTextContent(/memproses/i)

    // Cek interaksi toggle mata (lihat/sembunyikan kata sandi) di LoginPage
    rerender(
      <AuthContext.Provider value={mockAuthValue}>
        <MemoryRouter>
          <LoginPage />
        </MemoryRouter>
      </AuthContext.Provider>
    )

    const passInput = screen.getByLabelText(/kata sandi/i, { selector: 'input' })
    expect(passInput).toHaveAttribute('type', 'password')

    const toggleBtn = screen.getByRole('button', { name: /tampilkan kata sandi/i })
    await user.click(toggleBtn)
    expect(passInput).toHaveAttribute('type', 'text')
  })

  /**
   * 4. STANDAR RESPONSIVE & TOUCH TARGET (Mobile Navigation & Minimum Size Classes)
   * Memastikan tombol menu mobile memiliki aria-expanded dan ukuran sentuh minimal (size-11 = 44px)
   */
  it('navigasi mobile pada Navbar memiliki atribut aksesibilitas dan ukuran touch target >= 44px', async () => {
    const user = userEvent.setup()
    renderWithProviders(<Navbar />)

    const menuButton = screen.getByRole('button', { name: /buka menu/i })
    expect(menuButton).toHaveAttribute('aria-expanded', 'false')
    // size-11 di Tailwind = 2.75rem = 44px (memenuhi standar minimum touch target 44x44px)
    expect(menuButton.className).toContain('size-11')

    await user.click(menuButton)
    expect(menuButton).toHaveAttribute('aria-expanded', 'true')
  })
})