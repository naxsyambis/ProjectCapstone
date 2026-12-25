<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use NotificationChannels\WebPush\WebPushChannel;
use NotificationChannels\WebPush\WebPushMessage;

class PengingatNotification extends Notification
{
    public function __construct(
        public string $topik,
        public string $judul,
        public string $pesan,
        public string $path = '/dashboard',
    ) {}

    public function via(object $notifiable): array
    {
        $prefs = $notifiable->notifPrefs();

        if (!($prefs['topics'][$this->topik] ?? false)) {
            return [];
        }

        $via = [];
        if ($prefs['channels']['app'] ?? false) {
            $via[] = 'database';
        }
        if ($prefs['channels']['email'] ?? false) {
            $via[] = 'mail';
        }
        if ($prefs['channels']['push'] ?? false) {
            $via[] = WebPushChannel::class;
        }

        return $via;
    }

    public function toMail(object $notifiable): MailMessage
    {
        $nama = $notifiable->nama_panggilan ?: $notifiable->nama_lengkap;
        $frontendUrl = rtrim((string) config('frontend.url'), '/');
        $targetUrl = $frontendUrl . '/' . ltrim($this->path, '/');

        return (new MailMessage)
            ->subject($this->judul . ' - Vidya Parent')
            ->greeting("Halo, {$nama}!")
            ->line($this->pesan)
            ->action('Buka Vidya Parent', $targetUrl)
            ->line('Anda dapat mengubah preferensi notifikasi kapan saja di menu Profil.')
            ->salutation("Salam hangat,\nTim Vidya Parent");
    }

    public function toWebPush(object $notifiable, object $notification): WebPushMessage
    {
        return (new WebPushMessage)
            ->title($this->judul)
            ->icon('/favicon.svg')
            ->body($this->pesan)
            ->data(['path' => $this->path]);
    }

    public function toArray(object $notifiable): array
    {
        return [
            'topik' => $this->topik,
            'judul' => $this->judul,
            'pesan' => $this->pesan,
            'path' => $this->path,
        ];
    }
}