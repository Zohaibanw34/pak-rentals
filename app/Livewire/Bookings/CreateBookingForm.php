<?php

namespace App\Livewire\Bookings;

use App\Models\Booking;
use App\Models\Listing;
use App\Models\ListingAvailability;
use App\Notifications\BookingRequestReceived;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class CreateBookingForm extends Component
{
    public Listing $listing;

    public string $startDate = '';

    public string $endDate = '';

    public float $deliveryFee = 0;

    public function mount(Listing $listing): void
    {
        $this->listing = $listing;
    }

    public function getCommissionPercentProperty(): float
    {
        return (float) config('rentals.commission_rate', 0.12) * 100;
    }

    public function getNightsProperty(): int
    {
        if (! $this->startDate || ! $this->endDate) {
            return 0;
        }

        $start = Carbon::parse($this->startDate);
        $end = Carbon::parse($this->endDate);

        return max(1, $start->diffInDays($end));
    }

    public function getListingAmountProperty(): float
    {
        return $this->nights * (float) $this->listing->price_per_day;
    }

    public function getCommissionAmountProperty(): float
    {
        return ($this->listingAmount * $this->commissionPercent) / 100;
    }

    public function getTotalAmountProperty(): float
    {
        return $this->listingAmount + $this->commissionAmount + $this->deliveryFee;
    }

    public function submit(): void
    {
        $this->validate([
            'startDate'   => ['required', 'date', 'after_or_equal:today'],
            'endDate'     => ['required', 'date', 'after:startDate'],
            'deliveryFee' => ['nullable', 'numeric', 'min:0'],
        ]);

        $startDate   = $this->startDate;
        $endDate     = $this->endDate;
        $listing     = $this->listing;
        $deliveryFee = $this->deliveryFee;

        $blockedByAvailability = ListingAvailability::query()
            ->where('listing_id', $listing->id)
            ->where('is_available', false)
            ->whereBetween('date', [$startDate, Carbon::parse($endDate)->subDay()->toDateString()])
            ->exists();

        if ($blockedByAvailability) {
            $this->addError('startDate', 'Selected dates are not available. Please choose another date range.');

            return;
        }

        try {
            $booking = DB::transaction(function () use ($listing, $startDate, $endDate, $deliveryFee) {
                $hasConflictingBooking = Booking::query()
                    ->where('listing_id', $listing->id)
                    ->whereIn('status', ['pending', 'approved', 'active'])
                    ->whereDate('start_date', '<', $endDate)
                    ->whereDate('end_date', '>', $startDate)
                    ->lockForUpdate()
                    ->exists();

                if ($hasConflictingBooking) {
                    return null;
                }

                $start           = Carbon::parse($startDate);
                $end             = Carbon::parse($endDate);
                $nights          = max(1, $start->diffInDays($end));
                $listingAmount   = $nights * (float) $listing->price_per_day;
                $commissionRate  = config('rentals.commission_rate', 0.12);
                $commissionAmount = round($listingAmount * $commissionRate, 2);

                return Booking::query()->create([
                    'listing_id'       => $listing->id,
                    'renter_id'        => Auth::id(),
                    'host_id'          => $listing->user_id,
                    'start_date'       => $startDate,
                    'end_date'         => $endDate,
                    'listing_amount'   => $listingAmount,
                    'commission_amount' => $commissionAmount,
                    'delivery_fee'     => $deliveryFee,
                    'total_amount'     => $listingAmount + $commissionAmount + $deliveryFee,
                    'status'           => 'pending',
                    'payment_status'   => 'pending',
                ]);
            });
        } catch (\Throwable $e) {
            $this->addError('startDate', 'Could not create booking. Please try again.');

            return;
        }

        if (! $booking) {
            $this->addError('startDate', 'Selected dates are not available. Please choose another date range.');

            return;
        }

        // Notify the host about the new booking request
        $booking->load(['listing', 'renter']);
        $booking->host->notify(new BookingRequestReceived($booking));

        session()->flash('success', 'Booking request submitted successfully.');
        $this->redirect(route('dashboard'));
    }

    public function render()
    {
        return view('livewire.bookings.create-booking-form');
    }
}
