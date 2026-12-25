<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ResetPasswordNotification extends Notification
{
    public function __construct(public string $token) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $nama = $notifiable->nama_panggilan ?: $notifiable->nama_lengkap;
        $frontendUrl = rtrim((string) config('frontend.url'), '/');
        $query = http_build_query([
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ]);
        $url = "{$frontendUrl}/atur-ulang-sandi?{$query}";
        $menit = (int) config('auth.passwords.users.expire', 60);

        return (new MailMessage)
            ->subject('Atur Ulang Kata Sandi - Vidya Parent')
            ->greeting("Halo, {$nama}!")
            ->line('Kami menerima permintaan untuk mengatur ulang kata sandi akun Vidya Parent Anda.')
            ->action('Atur Ulang Kata Sandi', $url)
            ->line("Tautan ini berlaku selama {$menit} menit dan hanya dapat dipakai sekali.")
            ->line('Jika Anda tidak meminta pengaturan ulang kata sandi, abaikan email ini. Kata sandi Anda tidak akan berubah.')
            ->salutation("Salam hangat,\nTim Vidya Parent");
    }
}