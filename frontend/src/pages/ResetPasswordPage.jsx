import { useState } from 'react'
import { Link, useSearchParams } from 'react-router-dom'
import { useForm } from 'react-hook-form'
import { zodResolver } from '@hookform/resolvers/zod'
import { CircleCheck, LinkIcon, ShieldCheck } from 'lucide-react'
import AuthLayout from '../layouts/AuthLayout'
import AuthCard from '../components/ui/AuthCard'
import PasswordInput from '../components/ui/PasswordInput'
import PasswordChecklist from '../components/ui/PasswordChecklist'
import Button from '../components/ui/Button'
import { resetPasswordSchema } from '../utils/schemas'
import { ROUTES } from '../utils/constants'
import { resetPassword } from '../api/auth'

function ResetForm({ token, email }) {
  const [done, setDone] = useState(false)
  const [serverError, setServerError] = useState('')

  const {
    register,
    handleSubmit,
    watch,
    setError,
    formState: { errors, isSubmitting },
  } = useForm({
    resolver: zodResolver(resetPasswordSchema),
    defaultValues: { password: '', konfirmasi_password: '' },
  })

  const onSubmit = async (values) => {
    setServerError('')
    try {
      await resetPassword({
        token,
        email,
        password: values.password,
        password_confirmation: values.konfirmasi_password,
      })
      setDone(true)
    } catch (err) {
      const pesanPassword = err.fieldErrors?.password?.[0]
      if (pesanPassword) {
        setError('password', { message: pesanPassword })
      } else {
        // Mis. tautan kedaluwarsa atau sudah dipakai
        setServerError(err.message)
      }
    }
  }

  if (done) {
    return (
      <AuthCard
        icon={CircleCheck}
        tone="success"
        title="Kata sandi berhasil diubah"
        subtitle="Silakan masuk dengan kata sandi baru Anda."
      >
        <Button as={Link} to={ROUTES.LOGIN} className="w-full">
          Masuk
        </Button>
      </AuthCard>
    )
  }

  return (
    <AuthCard icon={ShieldCheck} title="Atur Ulang Kata Sandi" subtitle="Buat kata sandi baru untuk akun Anda.">
      <form onSubmit={handleSubmit(onSubmit)} noValidate className="space-y-5">
        <div>
          <PasswordInput
            label="Kata Sandi Baru"
            placeholder="Buat kata sandi baru"
            autoComplete="new-password"
            error={errors.password?.message}
            {...register('password')}
          />
          <PasswordChecklist value={watch('password')} />
        </div>
        <PasswordInput
          label="Konfirmasi Kata Sandi"
          placeholder="Ulangi kata sandi baru"
          autoComplete="new-password"
          error={errors.konfirmasi_password?.message}
          {...register('konfirmasi_password')}
        />

        {serverError && (
          <div role="alert" className="rounded-lg bg-red-50 px-3 py-2 text-sm text-red-600">
            {serverError}{' '}
            <Link to={ROUTES.FORGOT_PASSWORD} className="font-semibold underline">
              Minta tautan baru
            </Link>
          </div>
        )}

        <Button type="submit" loading={isSubmitting} className="w-full">
          Simpan Kata Sandi
        </Button>
      </form>
    </AuthCard>
  )
}

function InvalidLink() {
  return (
    <AuthCard
      icon={LinkIcon}
      tone="warning"
      title="Tautan tidak valid"
      subtitle="Tautan atur ulang kata sandi tidak lengkap, sudah dipakai, atau sudah kedaluwarsa."
    >
      <Button as={Link} to={ROUTES.FORGOT_PASSWORD} className="w-full">
        Minta Tautan Baru
      </Button>
    </AuthCard>
  )
}

export default function ResetPasswordPage() {
  const [params] = useSearchParams()
  const token = params.get('token')
  const email = params.get('email')
  // Keabsahan token dinilai server. Di sini cukup memastikan token dan email ada.
  const linkLengkap = Boolean(token && email)

  return (
    <AuthLayout backTo={ROUTES.LOGIN}>
      {linkLengkap ? <ResetForm token={token} email={email} /> : <InvalidLink />}
    </AuthLayout>
  )
}