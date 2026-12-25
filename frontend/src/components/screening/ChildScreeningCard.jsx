import { Link } from 'react-router-dom'
import Avatar from '../ui/Avatar'
import Button from '../ui/Button'
import { formatUsia } from '../../utils/age'
import { formatTanggal } from '../../utils/format'
import { dalamRentang, instrumenUntukUsia, pesanDiLuarRentang } from '../../utils/screening'
import { hasilScreeningPath, screeningPath } from '../../utils/paths'

function StatusChip({ berisiko }) {
  return berisiko ? (
    <span className="shrink-0 rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-700">Perlu perhatian</span>
  ) : (
    <span className="shrink-0 rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">Aman</span>
  )
}

export default function ChildScreeningCard({ anak }) {
  const { id_bayi: id, nama, usia_bulan: usia, screening } = anak
  const pernah = !!screening && screening.status !== 'belum_pernah'
  const bisaScreening = dalamRentang(usia)
  const bolehUlang = bisaScreening && (screening?.bisa_ulang ?? screening?.status === 'jatuh_tempo')
  const instrumen = instrumenUntukUsia(usia) // 'BPSC' | 'PPSC' | null

  return (
    <li className="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200/70">
      <div className="flex items-center gap-4">
        <Avatar name={nama} size={48} />
        <div className="min-w-0 flex-1">
          <h2 className="truncate text-lg font-semibold text-slate-900">{nama}</h2>
          <p className="flex flex-wrap items-center gap-2 text-sm text-slate-500">
            {formatUsia(usia)}
            {instrumen && (
              <span className="rounded-full bg-slate-100 px-2 py-0.5 text-xs font-semibold text-slate-700">
                {instrumen}
              </span>
            )}
          </p>
        </div>
        {pernah && <StatusChip berisiko={screening.status_risiko === 'at_risk'} />}
      </div>

      {!bisaScreening && (
        <p className="mt-4 rounded-xl bg-slate-100 px-4 py-3 text-sm text-slate-600">
          {pesanDiLuarRentang(usia)}
        </p>
      )}

      {bisaScreening && !pernah && (
        <Button as={Link} to={screeningPath(id)} className="mt-4 w-full">
          Mulai Screening {instrumen}
        </Button>
      )}

      {pernah && (
        <>
          <p className="mt-4 text-sm text-slate-600">
            Terakhir: {formatTanggal(screening.terakhir)}
            {bisaScreening && screening.jadwal_berikutnya && ` • disarankan ulang ${formatTanggal(screening.jadwal_berikutnya)}`}
          </p>

          {bisaScreening && screening.status === 'jatuh_tempo' && (
            <p className="mt-2 rounded-xl bg-amber-50 px-4 py-2 text-sm font-medium text-amber-800">
              Sudah waktunya screening ulang.
            </p>
          )}

          <div className={`mt-4 grid gap-3 ${bolehUlang ? 'grid-cols-2' : 'grid-cols-1'}`}>
            <Button as={Link} to={hasilScreeningPath(id)} size="sm">
              Lihat Hasil
            </Button>
            {bolehUlang && (
              <Button as={Link} to={screeningPath(id)} variant="secondary" size="sm">
                Ulangi
              </Button>
            )}
          </div>
          {bisaScreening && !bolehUlang && screening.jadwal_berikutnya && (
            <p className="mt-2 text-xs text-slate-500">
              Screening berikutnya dapat dilakukan pada {formatTanggal(screening.jadwal_berikutnya)}.
            </p>
          )}
        </>
      )}
    </li>
  )
}