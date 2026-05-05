<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class VerifyEmailOTP extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    protected $otp;

    public function __construct()
    {
        // OTP is generated when needed in the toMail method or externally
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
        $this->otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // Store OTP in database
        \DB::table('email_verification_otps')->updateOrInsert(
            ['email' => $notifiable->email],
            [
                'otp' => $this->otp,
                'expires_at' => now()->addMinutes(10),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        return (new MailMessage)
            ->subject('Verify Your Email — Pak Rentals')
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line('Thank you for joining Pak Rentals. Enter the 6-digit code below to verify your email address.')
            ->line(new \Illuminate\Support\HtmlString('
<table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="margin:24px 0;">
  <tr>
    <td align="center">
      <div style="display:inline-block;background:linear-gradient(135deg,#0f172a,#1e293b);border:1px solid #334155;border-radius:16px;padding:24px 40px;text-align:center;">
        <div style="font-size:11px;font-weight:700;letter-spacing:0.2em;text-transform:uppercase;color:#64748b;margin-bottom:12px;">Verification Code</div>
        <div style="font-size:40px;font-weight:900;letter-spacing:14px;color:#0ea5e9;font-family:monospace;text-shadow:0 0 20px rgba(14,165,233,0.4);">' . $this->otp . '</div>
        <div style="font-size:11px;color:#64748b;margin-top:12px;">Expires in 10 minutes</div>
      </div>
    </td>
  </tr>
</table>
'))
            ->action('Go to Pak Rentals', url('/'))
            ->line('If you did not create an account, you can safely ignore this email.');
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
