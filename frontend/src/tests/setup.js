import '@testing-library/jest-dom'
import * as matchers from 'vitest-axe/matchers'
import { expect, vi } from 'vitest'

expect.extend(matchers)

// Mock matchMedia untuk menguji komponen responsif seperti Navbar (mobile drawer vs desktop sidebar)
Object.defineProperty(window, 'matchMedia', {
  writable: true,
  value: vi.fn().mockImplementation((query) => ({
    matches: false,
    media: query,
    onchange: null,
    addEventListener: vi.fn(),
    removeEventListener: vi.fn(),
    addListener: vi.fn(),
    removeListener: vi.fn(),
    dispatchEvent: vi.fn(),
  })),
})