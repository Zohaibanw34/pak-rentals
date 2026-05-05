<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ResetPasswordOTP extends Notification
{
    use Queueable;

    protected $otp;

    /**
     * Create a new notification instance.
     */
    public function __construct($otp)
    {
        $this->otp = $otp;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Reset Your Password — Pak Rentals')
            ->greeting('Hello!')
            ->line('We received a password reset request for your Pak Rentals account. Use the code below to reset your password.')
            ->line(new \Illuminate\Support\HtmlString('
<table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="margin:24px 0;">
  <tr>
    <td align="center">
      <div style="display:inline-block;background:linear-gradient(135deg,#0f172a,#1e293b);border:1px solid #334155;border-radius:16px;padding:24px 40px;text-align:center;">
        <div style="font-size:11px;font-weight:700;letter-spacing:0.2em;text-transform:uppercase;color:#64748b;margin-bottom:12px;">Reset Code</div>
        <div style="font-size:40px;font-weight:900;letter-spacing:14px;color:#8b5cf6;font-family:monospace;text-shadow:0 0 20px rgba(139,92,246,0.4);">' . $this->otp . '</div>
        <div style="font-size:11px;color:#64748b;margin-top:12px;">Expires in 10 minutes</div>
      </div>
    </td>
  </tr>
</table>
'))
            ->action('Reset Password', url('/verify-otp'))
            ->line('If you did not request a password reset, no further action is required.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
