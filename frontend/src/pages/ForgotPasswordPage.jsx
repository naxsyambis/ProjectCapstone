import { useState } from 'react'
import { Link } from 'react-router-dom'
import { useForm } from 'react-hook-form'
import { zodResolver } from '@hookform/resolvers/zod'
import { ArrowRight, KeyRound, Mail, MailCheck } from 'lucide-react'
import AuthLayout from '../layouts/AuthLayout'
import AuthCard from '../components/ui/AuthCard'
import Input from '../components/ui/Input'
import Button from '../components/ui/Button'
import { useCountdown } from '../hooks/useCountdown'
import { forgotPasswordSchema } from '../utils/schemas'
import { ROUTES } from '../utils/constants'
import { forgotPassword } from '../api/auth'

const JEDA_KIRIM_ULANG = 60 // detik

export default function ForgotPasswordPage() {
  const [sentTo, setSentTo] = useState('')
  const [mengirimUlang, setMengirimUlang] = useState(false)
  const [errorKirimUlang, setErrorKirimUlang] = useState('')
  const [sisaDetik, mulaiJeda] = useCountdown(JEDA_KIRIM_ULANG)

  const {
    register,
    handleSubmit,
    setError,
    formState: { errors, isSubmitting },
  } = useForm({ resolver: zodResolver(forgotPasswordSchema), defaultValues: { email: '' } })

  const onSubmit = async (values) => {
    try {
      // Server selalu membalas sama, entah emailnya terdaftar atau tidak.
      await forgotPassword(values.email)
      setSentTo(values.email)
      mulaiJeda()
    } catch (err) {
      setError('email', { message: err.message })
    }
  }

  const kirimUlang = async () => {
    setErrorKirimUlang('')
    setMengirimUlang(true)
    try {
      await forgotPassword(sentTo)
      mulaiJeda()
    } catch (err) {
      setErrorKirimUlang(err.message)
    } finally {
      setMengirimUlang(false)
    }
  }

  if (sentTo) {
    return (
      <AuthLayout backTo={ROUTES.LOGIN}>
        <AuthCard
          icon={MailCheck}
          tone="success"
          title="Periksa email Anda"
          subtitle={`Jika ${sentTo} terdaftar, kami telah mengirim tautan untuk mengatur ulang kata sandi.`}
        >
          <p className="text-center text-sm leading-relaxed text-slate-500">
            Belum menerima? Periksa folder spam atau promosi. Tautan hanya berlaku untuk waktu terbatas.
          </p>
          {errorKirimUlang && (
            <p role="alert" className="mt-4 text-center text-sm text-red-600">
              {errorKirimUlang}
            </p>
          )}
          <Button
            variant="secondary"
            onClick={kirimUlang}
            loading={mengirimUlang}
            disabled={sisaDetik > 0}
            className="mt-5 w-full"
          >
            {sisaDetik > 0 ? `Kirim ulang dalam ${sisaDetik} detik` : 'Kirim ulang tautan'}
          </Button>
          <button
            type="button"
            onClick={() => {
              setSentTo('')
              setErrorKirimUlang('')
            }}
            className="mt-4 block w-full text-center text-sm font-semibold text-brand-600 hover:underline"
          >
            Gunakan email lain
          </button>
        </AuthCard>
      </AuthLayout>
    )
  }

  return (
    <AuthLayout backTo={ROUTES.LOGIN}>
      <AuthCard
        icon={KeyRound}
        title="Lupa Kata Sandi?"
        subtitle="Masukkan email akun Anda. Kami akan mengirim tautan untuk mengatur ulang kata sandi."
      >
        <form onSubmit={handleSubmit(onSubmit)} noValidate className="space-y-5">
          <Input
            label="Alamat Email"
            type="email"
            icon={Mail}
            placeholder="Masukkan email Anda"
            autoComplete="email"
            inputMode="email"
            error={errors.email?.message}
            {...register('email')}
          />
          <Button type="submit" loading={isSubmitting} icon={ArrowRight} className="w-full">
            Kirim Tautan
          </Button>
        </form>

        <p className="mt-6 text-center text-sm text-slate-600">
          Ingat kata sandi Anda?{' '}
          <Link to={ROUTES.LOGIN} className="font-semibold text-brand-600 hover:underline">
            Masuk
          </Link>
        </p>
      </AuthCard>
    </AuthLayout>
  )
}