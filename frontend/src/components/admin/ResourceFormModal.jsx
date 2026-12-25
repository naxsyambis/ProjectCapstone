import { useEffect, useState } from 'react'

const normalisasi = (o) => (typeof o === 'object' ? o : { value: o, label: o })

const kelasInput =
  'mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-slate-900 focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-600/20'

export default function ResourceFormModal({ title, fields, initial, saving, error, onSubmit, onCancel }) {
  const [values, setValues] = useState(initial || {})
  const [opsiAsync, setOpsiAsync] = useState({})

  // Muat opsi select dinamis (mis. daftar materi)
  useEffect(() => {
    let aktif = true
    fields
      .filter((f) => f.loadOptions)
      .forEach(async (f) => {
        try {
          const opsi = await f.loadOptions()
          if (aktif) setOpsiAsync((s) => ({ ...s, [f.name]: opsi }))
        } catch {
          if (aktif) setOpsiAsync((s) => ({ ...s, [f.name]: [] }))
        }
      })
    return () => {
      aktif = false
    }
  }, [fields])

  const set = (name, v) => setValues((s) => ({ ...s, [name]: v }))

  return (
    <div className="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4">
      <div className="max-h-[90vh] w-full max-w-lg overflow-y-auto rounded-2xl bg-white p-6 shadow-xl">
        <h3 className="text-lg font-semibold text-slate-900">{title}</h3>

        <div className="mt-4 space-y-3">
          {fields.map((f) => {
            const nilai = values[f.name] ?? ''
            const label = (
              <>
                {f.label}
                {f.required && <span className="text-red-500"> *</span>}
              </>
            )

            if (f.type === 'select') {
              const opsi = (f.loadOptions ? opsiAsync[f.name] || [] : f.options || []).map(normalisasi)
              return (
                <label key={f.name} className="block text-sm font-medium text-slate-700">
                  {label}
                  <select className={kelasInput} value={nilai} onChange={(e) => set(f.name, e.target.value)}>
                    <option value="">Pilih...</option>
                    {opsi.map((o) => (
                      <option key={o.value} value={o.value}>
                        {o.label}
                      </option>
                    ))}
                  </select>
                  {f.hint && <span className="mt-1 block text-xs font-normal text-slate-500">{f.hint}</span>}
                </label>
              )
            }

            if (f.type === 'textarea') {
              return (
                <label key={f.name} className="block text-sm font-medium text-slate-700">
                  {label}
                  <textarea
                    rows={f.rows || 4}
                    className={kelasInput}
                    value={nilai}
                    onChange={(e) => set(f.name, e.target.value)}
                  />
                </label>
              )
            }

            return (
              <label key={f.name} className="block text-sm font-medium text-slate-700">
                {label}
                <input
                  type={f.type || 'text'}
                  className={kelasInput}
                  value={nilai}
                  onChange={(e) => set(f.name, e.target.value)}
                  autoComplete={f.type === 'password' ? 'new-password' : 'off'}
                />
                {f.hint && <span className="mt-1 block text-xs font-normal text-slate-500">{f.hint}</span>}
              </label>
            )
          })}
        </div>

        {error && <p className="mt-4 rounded-lg bg-red-50 px-3 py-2 text-sm text-red-700">{error}</p>}

        <div className="mt-6 flex justify-end gap-2">
          <button type="button" onClick={onCancel} className="rounded-lg px-4 py-2 text-slate-600 hover:bg-slate-100">
            Batal
          </button>
          <button
            type="button"
            onClick={() => onSubmit(values)}
            disabled={saving}
            className="rounded-lg bg-brand-600 px-4 py-2 font-semibold text-white disabled:opacity-60"
          >
            {saving ? 'Menyimpan...' : 'Simpan'}
          </button>
        </div>
      </div>
    </div>
  )
}