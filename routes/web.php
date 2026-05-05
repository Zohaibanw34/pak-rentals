<?php

use App\Models\AdminLog;
use App\Models\Booking;
use App\Models\Listing;
use App\Models\ListingAvailability;
use App\Models\Message;
use App\Models\Payment;
use App\Models\Report;
use App\Models\Review;
use App\Models\User;
use App\Notifications\BookingApproved;
use App\Services\RevenueStatsService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\PasswordOTPController;
use App\Http\Controllers\HomeController;

// --- Custom OTP Password Reset Routes ---
Route::get('/forgot-password', [PasswordOTPController::class, 'showForgotForm'])->name('password.request');
Route::post('/forgot-password', [PasswordOTPController::class, 'sendOTP'])->name('password.email');
Route::get('/verify-otp', [PasswordOTPController::class, 'showVerifyForm'])->name('password.otp.verify.form');
Route::post('/verify-otp', [PasswordOTPController::class, 'verifyOTP'])->name('password.otp.verify');
Route::get('/reset-password/{token}', [PasswordOTPController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [PasswordOTPController::class, 'resetPassword'])->name('password.update');

// --- Custom OTP Email Verification Routes ---
Route::post('/email/verification-otp', [\App\Http\Controllers\Auth\EmailVerificationOTPController::class, 'verify'])
    ->middleware(['auth', 'throttle:6,1'])
    ->name('verification.otp.verify');
Route::post('/email/verification-notification', [\App\Http\Controllers\Auth\EmailVerificationOTPController::class, 'resend'])
    ->middleware(['auth', 'throttle:6,1'])
    ->name('verification.send');

// Identity Verification Routes
Route::get('/identity-verification', [\App\Http\Controllers\IdentityVerificationController::class, 'show'])
    ->middleware(['auth', 'verified'])
    ->name('identity.verification');
Route::post('/identity-verification', [\App\Http\Controllers\IdentityVerificationController::class, 'store'])
    ->middleware(['auth', 'verified'])
    ->name('identity.store');

Route::get('/', HomeController::class)->name('home');

Route::get('/browse', fn () => view('browse'))->name('browse');
Route::get('/search', fn () => redirect()->route('browse', request()->query()))->name('search');
Route::get('/showcase', fn () => view('showcase'))->name('showcase');
Route::view('/terms-of-service', 'terms')->name('terms.show');
Route::view('/privacy-policy', 'policy')->name('policy.show');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        $user = auth()->user();

        $myListings = $user->listings()->latest()->limit(6)->get();
        $myBookings = Booking::query()
            ->with('listing')
            ->where('renter_id', $user->id)
            ->latest()
            ->limit(6)
            ->get();
        $hostBookingRequests = Booking::query()
            ->with(['listing', 'renter'])
            ->where('host_id', $user->id)
            ->whereIn('status', ['pending', 'approved', 'active'])
            ->latest()
            ->limit(8)
            ->get();
        $unreadMessagesCount = Message::query()
            ->where('receiver_id', $user->id)
            ->whereNull('read_at')
            ->count();
        $openReportsCount = Report::query()
            ->where('reporter_id', $user->id)
            ->whereIn('status', ['open', 'under_review'])
            ->count();
        $pendingPaymentsCount = Booking::query()
            ->where('renter_id', $user->id)
            ->where('status', 'approved')
            ->where('payment_status', 'pending')
            ->count();

        // Spending trend — last 6 months (as renter)
        $spendingTrend = collect(range(5, 0))->map(function ($monthsAgo) use ($user) {
            $start = now()->subMonths($monthsAgo)->startOfMonth();
            $end   = now()->subMonths($monthsAgo)->endOfMonth();
            return [
                'label'  => $start->format('M'),
                'amount' => (float) Booking::where('renter_id', $user->id)
                    ->where('payment_status', 'paid')
                    ->whereBetween('created_at', [$start, $end])
                    ->sum('total_amount'),
            ];
        });

        // Earnings trend — last 6 months (as host)
        $earningsTrend = collect(range(5, 0))->map(function ($monthsAgo) use ($user) {
            $start = now()->subMonths($monthsAgo)->startOfMonth();
            $end   = now()->subMonths($monthsAgo)->endOfMonth();
            return [
                'label'  => $start->format('M'),
                'amount' => (float) Booking::where('host_id', $user->id)
                    ->where('payment_status', 'paid')
                    ->whereBetween('created_at', [$start, $end])
                    ->sum('listing_amount'),
            ];
        });

        return view('dashboard', compact(
            'myListings',
            'myBookings',
            'hostBookingRequests',
            'unreadMessagesCount',
            'openReportsCount',
            'pendingPaymentsCount',
            'spendingTrend',
            'earningsTrend'
        ));
    })->name('dashboard');

    Route::get('/listings/create', fn () => view('listings.create'))->name('listings.create');
    Route::get('/saved', function () {
        $savedListings = auth()->user()
            ->savedListings()
            ->with(['category', 'host'])
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->latest('saved_listings.created_at')
            ->get();

        return view('saved.index', compact('savedListings'));
    })->name('saved.index');

    Route::get('/profile', function () {
        $user = auth()->user()->loadCount(['listings', 'bookingsAsRenter']);
        $stats = [
            'saved'           => $user->savedListings()->count(),
            'messages'        => Message::query()->where('receiver_id', $user->id)->count(),
            'unread_messages' => Message::query()->where('receiver_id', $user->id)->whereNull('read_at')->count(),
            'reviews'         => Review::query()->where('reviewer_id', $user->id)->count(),
        ];

        return view('profile.portal', compact('user', 'stats'));
    })->name('profile.portal');

    Route::get('/settings/edit-profile', fn () => view('settings.edit-profile'))->name('settings.edit-profile');
    Route::put('/settings/edit-profile', function () {
        $data = request()->validate([
            'name'  => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'city'  => ['nullable', 'string', 'max:120'],
            'tehsil' => ['nullable', 'string', 'max:120'],
            // Pakistan CNIC format: XXXXX-XXXXXXX-X (13 digits with dashes)
            'cnic'  => ['nullable', 'string', 'regex:/^\d{5}-\d{7}-\d{1}$/', 'unique:users,cnic,'.auth()->id()],
        ]);

        auth()->user()->update($data);

        return back()->with('success', 'Profile details updated successfully.');
    })->name('settings.edit-profile.update');

    Route::get('/settings/payment-methods', fn () => view('settings.payment-methods'))->name('settings.payment-methods');
    Route::put('/settings/payment-methods', function () {
        $data = request()->validate([
            'account_title' => ['nullable', 'string', 'max:120'],
            'bank_name'     => ['nullable', 'string', 'max:120'],
            'iban'          => ['nullable', 'string', 'max:34'],
            'jazzcash'      => ['nullable', 'string', 'max:20'],
            'easypaisa'     => ['nullable', 'string', 'max:20'],
        ]);

        auth()->user()->update([
            'bank_details' => array_filter($data, fn ($value) => filled($value)),
        ]);

        return back()->with('success', 'Payment methods saved successfully.');
    })->name('settings.payment-methods.update');

    Route::get('/settings/language', fn () => view('settings.language'))->name('settings.language');
    Route::put('/settings/language', function () {
        $data = request()->validate([
            'language' => ['required', 'in:English,Urdu'],
        ]);

        // Persist to user record so it survives session expiry and carries to the mobile app
        auth()->user()->update(['preferred_language' => $data['language']]);
        session(['pak_rentals.language' => $data['language']]);

        return back()->with('success', 'Language preference saved.');
    })->name('settings.language.update');

    Route::get('/settings/privacy-security', fn () => view('settings.privacy-security'))->name('settings.privacy-security');

    Route::get('/settings/cnic-verification', fn () => view('settings.cnic-verification'))->name('settings.cnic-verification');
    Route::put('/settings/cnic-verification', function () {
        $data = request()->validate([
            // Pakistan CNIC format: XXXXX-XXXXXXX-X (13 digits with dashes)
            'cnic' => ['required', 'string', 'regex:/^\d{5}-\d{7}-\d{1}$/', 'unique:users,cnic,'.auth()->id()],
        ]);

        auth()->user()->update([
            'cnic' => $data['cnic'],
        ]);

        return back()->with('success', 'CNIC saved. An admin can now verify your account.');
    })->name('settings.cnic-verification.update');

    Route::get('/listings/{listing}/edit', function (Listing $listing) {
        Gate::authorize('update', $listing);

        return view('listings.edit', compact('listing'));
    })->name('listings.edit');

    Route::delete('/listings/{listing}', function (Listing $listing) {
        Gate::authorize('delete', $listing);
        $listing->delete();

        return redirect()->route('dashboard')->with('success', 'Listing deleted successfully.');
    })->name('listings.destroy');

    Route::get('/inbox', fn () => view('inbox.index'))->name('inbox.index');

    Route::get('/notifications', function () {
        $user = auth()->user();
        $unreadMessages = Message::query()
            ->with(['sender', 'listing'])
            ->where('receiver_id', $user->id)
            ->whereNull('read_at')
            ->latest()
            ->limit(20)
            ->get();
        $paymentAlerts = Booking::query()
            ->with('listing')
            ->where('renter_id', $user->id)
            ->where('status', 'approved')
            ->where('payment_status', 'pending')
            ->latest()
            ->limit(20)
            ->get();
        $hostAlerts = Booking::query()
            ->with(['listing', 'renter'])
            ->where('host_id', $user->id)
            ->where('status', 'pending')
            ->latest()
            ->limit(20)
            ->get();
        $myOpenReports = Report::query()
            ->where('reporter_id', $user->id)
            ->whereIn('status', ['open', 'under_review'])
            ->latest()
            ->limit(20)
            ->get();

        return view('notifications.index', compact('unreadMessages', 'paymentAlerts', 'hostAlerts', 'myOpenReports'));
    })->name('notifications.index');

    Route::get('/listings/{listing}/availability', function (Listing $listing) {
        Gate::authorize('manageAvailability', $listing);

        $availabilityRows = $listing->availabilities()->orderByDesc('date')->limit(60)->get();

        return view('listings.availability', compact('listing', 'availabilityRows'));
    })->name('listings.availability');

    Route::post('/listings/{listing}/availability', function (Listing $listing) {
        Gate::authorize('manageAvailability', $listing);

        $maxDays = config('rentals.max_availability_days', 365);

        request()->validate([
            'start_date'   => ['required', 'date'],
            'end_date'     => ['required', 'date', 'after_or_equal:start_date'],
            'is_available' => ['required', 'boolean'],
            'note'         => ['nullable', 'string', 'max:255'],
        ]);

        $start = Carbon::parse((string) request('start_date'));
        $end   = Carbon::parse((string) request('end_date'));

        abort_if(
            $start->diffInDays($end) > $maxDays,
            422,
            "Date range cannot exceed {$maxDays} days."
        );

        $isAvailable = (bool) request('is_available');
        $note = request('note');

        for ($date = $start->copy(); $date->lte($end); $date->addDay()) {
            ListingAvailability::query()->updateOrCreate(
                ['listing_id' => $listing->id, 'date' => $date->toDateString()],
                ['is_available' => $isAvailable, 'note' => $note]
            );
        }

        return back()->with('success', 'Availability updated successfully.');
    })->name('listings.availability.update');

    Route::post('/bookings/{booking}/complete', function (Booking $booking) {
        Gate::authorize('complete', $booking);
        abort_unless($booking->status === 'active' && $booking->payment_status === 'paid', 422);

        $booking->update(['status' => 'completed']);

        return back()->with('success', 'Booking marked as completed. The renter can now leave a review.');
    })->name('bookings.complete');

    Route::get('/bookings/{booking}/handover', function (Booking $booking) {
        Gate::authorize('view', $booking);
        abort_unless(in_array($booking->status, ['active', 'completed']), 403);
        $booking->load(['listing', 'renter', 'host']);

        return view('bookings.handover', compact('booking'));
    })->name('bookings.handover');

    Route::post('/bookings/{booking}/approve', function (Booking $booking) {
        Gate::authorize('approve', $booking);
        abort_unless($booking->status === 'pending', 422);

        $booking->update(['status' => 'approved']);

        // Notify the renter that their booking was approved
        $booking->load(['listing', 'renter', 'host']);
        $booking->renter->notify(new BookingApproved($booking));

        return back()->with('success', 'Booking approved. Renter can now complete payment.');
    })->name('bookings.approve');

    Route::post('/bookings/{booking}/reject', function (Booking $booking) {
        Gate::authorize('reject', $booking);
        abort_unless(in_array($booking->status, ['pending', 'approved'], true), 422);

        $booking->update(['status' => 'rejected', 'payment_status' => 'failed']);

        return back()->with('success', 'Booking rejected.');
    })->name('bookings.reject');

    Route::get('/bookings/{booking}/pay', function (Booking $booking) {
        Gate::authorize('pay', $booking);
        abort_unless($booking->status === 'approved' && $booking->payment_status === 'pending', 422);

        return view('bookings.pay', compact('booking'));
    })->name('bookings.pay');

    Route::post('/bookings/{booking}/pay', function (Booking $booking) {
        Gate::authorize('pay', $booking);
        abort_unless($booking->status === 'approved' && $booking->payment_status === 'pending', 422);

        $data = request()->validate([
            'gateway' => ['required', 'in:jazzcash,easypaisa,bank-transfer'],
        ]);

        // NOTE: Real gateway integration is pending.
        // Creates a payment record with status 'pending' awaiting manual/webhook confirmation.
        Payment::query()->create([
            'booking_id'     => $booking->id,
            'amount'         => $booking->total_amount,
            'gateway'        => $data['gateway'],
            'transaction_id' => 'PENDING-'.strtoupper(str()->random(10)),
            'status'         => 'pending',
            'payload'        => ['mode' => 'awaiting-gateway'],
            'paid_at'        => null,
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Payment initiated. Your booking will be activated once payment is confirmed.');
    })->name('bookings.pay.submit');

    Route::get('/reports/create', function () {
        $myBookings = Booking::query()
            ->where('renter_id', auth()->id())
            ->latest()
            ->limit(30)
            ->get();
        $myListings = Listing::query()
            ->where('user_id', auth()->id())
            ->latest()
            ->limit(30)
            ->get();

        return view('reports.create', compact('myBookings', 'myListings'));
    })->name('reports.create');

    Route::post('/reports', function () {
        $data = request()->validate([
            'type'        => ['required', 'in:booking_dispute,listing_issue,payment_issue,fraud,other'],
            'subject'     => ['required', 'string', 'max:180'],
            'description' => ['required', 'string', 'min:10'],
            'booking_id'  => ['nullable', 'integer', 'exists:bookings,id'],
            'listing_id'  => ['nullable', 'integer', 'exists:listings,id'],
        ]);

        Report::query()->create([
            'reporter_id' => auth()->id(),
            'booking_id'  => $data['booking_id'] ?? null,
            'listing_id'  => $data['listing_id'] ?? null,
            'type'        => $data['type'],
            'subject'     => $data['subject'],
            'description' => $data['description'],
            'status'      => 'open',
        ]);

        return redirect()->route('dashboard')->with('success', 'Report submitted successfully.');
    })->name('reports.store');

    Route::prefix('admin')->middleware('role:admin|moderator')->group(function () {
        Route::get('/', function (RevenueStatsService $revenueStats) {
            $revenue = $revenueStats->getStats();

            $pendingListings = Listing::query()->where('status', 'pending')->count();
            $verifiedUsers   = DB::table('users')->whereNotNull('verified_at')->count();
            $newUsersThisMonth = DB::table('users')->where('created_at', '>=', now()->startOfMonth())->count();
            $totalBookings   = Booking::query()->count();

            $topCategories = DB::table('listings')
                ->join('categories', 'categories.id', '=', 'listings.category_id')
                ->selectRaw('categories.name as name, count(listings.id) as listings_count')
                ->groupBy('categories.id', 'categories.name')
                ->orderByDesc('listings_count')
                ->limit(5)
                ->get();

            // Revenue trend — last 6 months
            $revenueTrend = collect(range(5, 0))->map(function ($monthsAgo) {
                $start = now()->subMonths($monthsAgo)->startOfMonth();
                $end   = now()->subMonths($monthsAgo)->endOfMonth();
                return [
                    'label'   => $start->format('M'),
                    'revenue' => (float) Booking::where('payment_status', 'paid')
                        ->whereBetween('created_at', [$start, $end])
                        ->sum('total_amount'),
                    'bookings' => Booking::whereBetween('created_at', [$start, $end])->count(),
                ];
            });

            // Booking status breakdown
            $bookingStatuses = Booking::selectRaw('status, count(*) as count')
                ->groupBy('status')
                ->pluck('count', 'status');

            return view('admin.dashboard', [
                'totalBookings'     => $totalBookings,
                'paidRevenue'       => $revenue['paid_revenue'],
                'pendingListings'   => $pendingListings,
                'verifiedUsers'     => $verifiedUsers,
                'topCategories'     => $topCategories,
                'revenueGrowth'     => $revenue['revenue_growth'],
                'newUsersThisMonth' => $newUsersThisMonth,
                'revenueTrend'      => $revenueTrend,
                'bookingStatuses'   => $bookingStatuses,
            ]);
        })->name('admin.dashboard');

        Route::get('/analytics', fn () => redirect()->route('admin.dashboard'))->name('admin.analytics');

        Route::get('/users', function () {
            $users = User::with('roles')->latest()->paginate(20);

            return view('admin.users', compact('users'));
        })->name('admin.users');

        // ── User actions ──────────────────────────────────────────────────────
        Route::post('/users/{user}/verify', function (User $user) {
            $user->update(['verified_at' => $user->verified_at ? null : now()]);
            AdminLog::query()->create([
                'admin_id'    => auth()->id(),
                'action'      => $user->verified_at ? 'user_verified' : 'user_unverified',
                'target_type' => 'user',
                'target_id'   => $user->id,
                'meta'        => ['name' => $user->name],
            ]);

            return back()->with('success', $user->verified_at ? "User {$user->name} verified." : "Verification removed for {$user->name}.");
        })->name('admin.users.verify');

        Route::post('/users/{user}/role', function (User $user) {
            $data = request()->validate([
                'role' => ['required', 'in:user,moderator,admin'],
            ]);
            // Prevent self-demotion
            abort_if($user->id === auth()->id() && $data['role'] !== 'admin', 403, 'Cannot change your own role.');
            $user->syncRoles([$data['role']]);
            AdminLog::query()->create([
                'admin_id'    => auth()->id(),
                'action'      => 'user_role_changed',
                'target_type' => 'user',
                'target_id'   => $user->id,
                'meta'        => ['name' => $user->name, 'role' => $data['role']],
            ]);

            return back()->with('success', "Role updated to {$data['role']} for {$user->name}.");
        })->name('admin.users.role');

        Route::post('/users/{user}/suspend', function (User $user) {
            abort_if($user->id === auth()->id(), 403, 'Cannot suspend yourself.');
            $isSuspended = ! is_null($user->suspended_at);
            $user->forceFill(['suspended_at' => $isSuspended ? null : now()])->save();
            AdminLog::query()->create([
                'admin_id'    => auth()->id(),
                'action'      => $isSuspended ? 'user_unsuspended' : 'user_suspended',
                'target_type' => 'user',
                'target_id'   => $user->id,
                'meta'        => ['name' => $user->name],
            ]);
            $msg = $isSuspended ? "Account restored for {$user->name}." : "Account suspended for {$user->name}.";

            return back()->with('success', $msg);
        })->name('admin.users.suspend');

        Route::get('/bookings', function () {
            $bookings = Booking::with(['listing', 'renter', 'host'])->latest()->paginate(20);

            return view('admin.bookings', compact('bookings'));
        })->name('admin.bookings');

        // ── Booking actions ───────────────────────────────────────────────────
        Route::post('/bookings/{booking}/confirm-payment', function (Booking $booking) {
            abort_unless($booking->status === 'approved' && $booking->payment_status === 'pending', 422, 'Booking is not awaiting payment.');

            // Find or create the payment record
            $payment = $booking->payments()->where('status', 'pending')->latest()->first();

            if ($payment) {
                $payment->update([
                    'status'         => 'success',
                    'paid_at'        => now(),
                    'transaction_id' => str_replace('PENDING-', 'TXN-', $payment->transaction_id),
                ]);
            } else {
                // No payment record yet — create one (e.g. cash payment confirmed by admin)
                Payment::query()->create([
                    'booking_id'     => $booking->id,
                    'amount'         => $booking->total_amount,
                    'gateway'        => 'admin-confirmed',
                    'transaction_id' => 'TXN-ADMIN-' . strtoupper(str()->random(8)),
                    'status'         => 'success',
                    'payload'        => ['confirmed_by' => auth()->id()],
                    'paid_at'        => now(),
                ]);
            }

            $booking->update([
                'payment_status' => 'paid',
                'status'         => 'active',
            ]);

            $booking->load(['listing', 'renter', 'host']);
            $booking->renter?->notify(new \App\Notifications\PaymentConfirmed($booking));
            $booking->host?->notify(new \App\Notifications\PaymentConfirmed($booking));

            AdminLog::query()->create([
                'admin_id'    => auth()->id(),
                'action'      => 'payment_confirmed',
                'target_type' => 'booking',
                'target_id'   => $booking->id,
                'meta'        => ['amount' => $booking->total_amount, 'listing' => $booking->listing?->title],
            ]);

            return back()->with('success', "Payment confirmed for Booking #{$booking->id}. Booking is now active.");
        })->name('admin.bookings.confirm-payment');

        Route::post('/bookings/{booking}/cancel', function (Booking $booking) {
            abort_unless(in_array($booking->status, ['pending', 'approved', 'active'], true), 422, 'Booking cannot be cancelled.');
            $booking->update(['status' => 'cancelled', 'payment_status' => 'failed']);
            AdminLog::query()->create([
                'admin_id'    => auth()->id(),
                'action'      => 'booking_cancelled',
                'target_type' => 'booking',
                'target_id'   => $booking->id,
                'meta'        => ['listing' => $booking->listing?->title],
            ]);

            return back()->with('success', "Booking #{$booking->id} cancelled.");
        })->name('admin.bookings.cancel');

        Route::post('/bookings/{booking}/refund', function (Booking $booking) {
            abort_unless($booking->payment_status === 'paid', 422, 'Only paid bookings can be refunded.');
            $booking->update(['payment_status' => 'refunded', 'status' => 'cancelled']);
            AdminLog::query()->create([
                'admin_id'    => auth()->id(),
                'action'      => 'booking_refunded',
                'target_type' => 'booking',
                'target_id'   => $booking->id,
                'meta'        => ['amount' => $booking->total_amount, 'listing' => $booking->listing?->title],
            ]);

            return back()->with('success', "Booking #{$booking->id} marked as refunded.");
        })->name('admin.bookings.refund');

        Route::get('/payouts', function () {
            $payments = Payment::with(['booking.listing', 'booking.host', 'booking.renter'])
                ->latest()
                ->paginate(30);

            return view('admin.payouts', compact('payments'));
        })->name('admin.payouts');

        Route::post('/payments/{payment}/confirm', function (\App\Models\Payment $payment) {
            abort_unless($payment->status === 'pending', 422, 'Payment is not pending.');

            $booking = $payment->booking;
            abort_if(! $booking, 422, 'Booking not found.');

            // Mark payment as confirmed
            $payment->update([
                'status'  => 'success',
                'paid_at' => now(),
                'transaction_id' => str_replace('PENDING-', 'TXN-', $payment->transaction_id),
            ]);

            // Activate the booking
            $booking->update([
                'payment_status' => 'paid',
                'status'         => 'active',
            ]);

            // Notify both parties
            $booking->load(['listing', 'renter', 'host']);
            $booking->renter?->notify(new \App\Notifications\PaymentConfirmed($booking));
            $booking->host?->notify(new \App\Notifications\PaymentConfirmed($booking));

            AdminLog::query()->create([
                'admin_id'    => auth()->id(),
                'action'      => 'payment_confirmed',
                'target_type' => 'payment',
                'target_id'   => $payment->id,
                'meta'        => [
                    'booking_id' => $booking->id,
                    'amount'     => $payment->amount,
                    'gateway'    => $payment->gateway,
                ],
            ]);

            return back()->with('success', "Payment of Rs " . number_format($payment->amount) . " confirmed. Booking #{$booking->id} is now active.");
        })->name('admin.payments.confirm');

        Route::get('/listings', function () {
            $pendingListings = Listing::query()
                ->with(['host', 'category'])
                ->where('status', 'pending')
                ->latest()
                ->paginate(20);

            $recentModeratedListings = Listing::query()
                ->with(['host', 'category'])
                ->whereIn('status', ['approved', 'rejected'])
                ->latest()
                ->limit(20)
                ->get();

            return view('admin.listings', compact('pendingListings', 'recentModeratedListings'));
        })->name('admin.listings');

        Route::post('/listings/{listing}/approve', function (Listing $listing) {
            $listing->update(['status' => 'approved']);
            AdminLog::query()->create([
                'admin_id'    => auth()->id(),
                'action'      => 'listing_approved',
                'target_type' => 'listing',
                'target_id'   => $listing->id,
                'meta'        => ['title' => $listing->title],
            ]);

            return back()->with('success', 'Listing approved successfully.');
        })->name('admin.listings.approve');

        Route::post('/listings/{listing}/reject', function (Listing $listing) {
            $listing->update(['status' => 'rejected']);
            AdminLog::query()->create([
                'admin_id'    => auth()->id(),
                'action'      => 'listing_rejected',
                'target_type' => 'listing',
                'target_id'   => $listing->id,
                'meta'        => ['title' => $listing->title],
            ]);

            return back()->with('success', 'Listing rejected.');
        })->name('admin.listings.reject');

        Route::get('/reports', function () {
            $openReports = Report::query()
                ->with(['reporter', 'listing', 'booking'])
                ->whereIn('status', ['open', 'under_review'])
                ->latest()
                ->paginate(20);

            $recentReports = Report::query()
                ->with('reporter')
                ->whereIn('status', ['resolved', 'rejected'])
                ->latest()
                ->limit(30)
                ->get();

            return view('admin.reports', compact('openReports', 'recentReports'));
        })->name('admin.reports');

        Route::post('/reports/{report}/status', function (Report $report) {
            $data = request()->validate([
                'status'     => ['required', 'in:under_review,resolved,rejected'],
                'admin_note' => ['nullable', 'string', 'max:1000'],
            ]);

            $report->update([
                'status'     => $data['status'],
                'admin_note' => $data['admin_note'] ?? null,
            ]);

            AdminLog::query()->create([
                'admin_id'    => auth()->id(),
                'action'      => 'report_status_updated',
                'target_type' => 'report',
                'target_id'   => $report->id,
                'meta'        => ['status' => $data['status']],
            ]);

            return back()->with('success', 'Report status updated.');
        })->name('admin.reports.status');
    });
});

Route::get('/listings/{listing}', function (Listing $listing) {
    abort_unless($listing->status === 'approved' || auth()->id() === $listing->user_id, 404);
    $listing->load(['reviews.reviewer', 'category', 'host']);

    // Use recency + rating ordering instead of random (scales better)
    $relatedListings = Listing::query()
        ->with(['category', 'host'])
        ->where('status', 'approved')
        ->where('category_id', $listing->category_id)
        ->where('id', '!=', $listing->id)
        ->withAvg('reviews', 'rating')
        ->orderByDesc('reviews_avg_rating')
        ->orderByDesc('created_at')
        ->limit(4)
        ->get();

    return view('listings.show', compact('listing', 'relatedListings'));
})->name('listings.show');
