<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PasswordResetOtpNotification extends Notification
{
    public function __construct(public string $code) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Kode OTP Reset Password LP3H')
            ->greeting('Permintaan reset password')
            ->line('Kode OTP reset password Anda: '.$this->code)
            ->line('Kode berlaku selama 10 menit dan maksimal dapat dicoba 5 kali.')
            ->line('Jangan berikan kode ini kepada siapa pun. Jika Anda tidak meminta reset password, abaikan email ini.');
    }
}
