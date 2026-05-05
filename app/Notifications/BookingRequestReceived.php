<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BookingRequestReceived extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public readonly Booking $booking) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $booking = $this->booking;
        $listing = $booking->listing;

        $detailsTable = '
<table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="margin:20px 0;border-radius:12px;overflow:hidden;border:1px solid #e2e8f0;">
  <tr style="background:#f8fafc;">
    <td style="padding:10px 16px;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.1em;color:#94a3b8;border-bottom:1px solid #e2e8f0;" colspan="2">Booking Request</td>
  </tr>
  <tr><td style="padding:10px 16px;font-size:13px;color:#64748b;border-bottom:1px solid #f1f5f9;width:40%;">Listing</td><td style="padding:10px 16px;font-size:13px;font-weight:600;color:#0f172a;border-bottom:1px solid #f1f5f9;">'.$listing->title.'</td></tr>
  <tr><td style="padding:10px 16px;font-size:13px;color:#64748b;border-bottom:1px solid #f1f5f9;">Renter</td><td style="padding:10px 16px;font-size:13px;font-weight:600;color:#0f172a;border-bottom:1px solid #f1f5f9;">'.$booking->renter->name.'</td></tr>
  <tr><td style="padding:10px 16px;font-size:13px;color:#64748b;border-bottom:1px solid #f1f5f9;">Dates</td><td style="padding:10px 16px;font-size:13px;font-weight:600;color:#0f172a;border-bottom:1px solid #f1f5f9;">'.$booking->start_date->format('d M Y').' → '.$booking->end_date->format('d M Y').'</td></tr>
  <tr><td style="padding:10px 16px;font-size:13px;color:#64748b;">Total Amount</td><td style="padding:10px 16px;font-size:15px;font-weight:800;color:#8b5cf6;">Rs '.number_format($booking->total_amount).'</td></tr>
</table>';

        return (new MailMessage)
            ->subject('📬 New Booking Request — '.$listing->title)
            ->greeting('Hello '.$notifiable->name.'!')
            ->line('You have received a new booking request for your listing.')
            ->line(new \Illuminate\Support\HtmlString($detailsTable))
            ->action('Review & Approve', url('/dashboard'))
            ->line('Please approve or decline this request from your dashboard.');
    }
}
