<x-app-layout>
    <div class="max-w-[1400px] mx-auto min-h-[calc(100vh-80px)] py-8 px-4 sm:px-6 lg:px-8 relative z-10">
        
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-4 pr-fade-up">
            <div>
                <h1 class="text-3xl md:text-4xl font-bold mb-2">
                    Welcome back, <span class="pr-gradient-text">{{ auth()->user()->name }}</span> 👋
                </h1>
                <p class="text-[var(--color-text-secondary)] font-medium">
                    {{ now()->format('l, d F Y') }} <span class="mx-2 text-white/20">|</span> Your Rental Dashboard
                </p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('listings.create') }}" class="pr-btn pr-btn-primary no-underline">
                    <span class="mr-2 text-lg">✨</span> New Listing
                </a>
            </div>
        </div>

        @if (session('success'))
        <div class="pr-glass border-[var(--color-accent-cyan)] border-l-4 px-5 py-4 rounded-xl mb-8 flex items-center gap-3 pr-fade-up">
            <div class="w-8 h-8 rounded-full bg-[var(--color-accent-cyan)]/20 text-[var(--color-accent-cyan)] flex items-center justify-center">✓</div>
            <div class="font-medium text-white">{{ session('success') }}</div>
        </div>
        @endif

        <!-- Glowing Stats -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-10">
            @php
                $stats = [
                    ['Listings', $myListings->count(), '🏠', 'border-t-[var(--color-accent-cyan)]', 'text-[var(--color-accent-cyan)]', 'shadow-[0_0_20px_rgba(0,242,254,0.1)]'],
                    ['Pending Payments', $pendingPaymentsCount, '💸', 'border-t-[var(--color-accent-purple)]', 'text-[var(--color-accent-purple)]', 'shadow-[0_0_20px_rgba(161,140,209,0.1)]'],
                    ['Open Reports', $openReportsCount, '🚩', 'border-t-[var(--color-accent-pink)]', 'text-[var(--color-accent-pink)]', 'shadow-[0_0_20px_rgba(251,194,235,0.1)]'],
                ];
            @endphp
            @foreach($stats as $index => $stat)
            <div class="pr-glass p-6 rounded-2xl border-t-2 {{ $stat[3] }} {{ $stat[5] }} relative overflow-hidden group pr-fade-up" style="animation-delay: {{ $index * 0.15 }}s">
                <div class="absolute -right-4 -bottom-4 text-6xl opacity-5 group-hover:scale-110 group-hover:-rotate-12 transition-transform duration-500">{{ $stat[2] }}</div>
                <div class="flex items-center justify-between mb-4 relative z-10">
                    <div class="w-12 h-12 rounded-xl bg-black/5 dark:bg-white/5 flex items-center justify-center text-2xl border border-black/10 dark:border-white/10 group-hover:border-[var(--color-border-glow)] transition-colors">{{ $stat[2] }}</div>
                </div>
                <div class="text-4xl font-bold {{ $stat[4] }} mb-1 relative z-10 drop-shadow-[0_0_10px_currentColor]">{{ $stat[1] }}</div>
                <div class="text-[14px] font-medium text-[var(--color-text-secondary)] tracking-wide uppercase relative z-10">{{ $stat[0] }}</div>
            </div>
            @endforeach
        </div>

        <div class="grid lg:grid-cols-2 gap-8">
            
            <!-- My Listings -->
            <div class="pr-glass rounded-3xl p-6 md:p-8 pr-fade-up pr-delay-2">
                <div class="flex items-center justify-between mb-8 pb-4 border-b border-black/10 dark:border-white/10">
                    <h2 class="text-xl font-bold flex items-center gap-3">
                        <span class="w-8 h-8 rounded-lg bg-black/10 dark:bg-white/10 flex items-center justify-center text-[var(--color-accent-cyan)]">🏠</span>
                        My Listings
                    </h2>
                    <a href="{{ route('listings.create') }}" class="text-[13px] font-bold text-[var(--color-accent-cyan)] hover:text-white transition-colors uppercase tracking-wider">Add New →</a>
                </div>
                
                <div class="space-y-4">
                    @forelse ($myListings as $listing)
                    <div class="p-4 rounded-2xl bg-black/5 dark:bg-white/5 border border-white/5 hover:bg-black/10 dark:bg-white/10 hover:border-white/20 transition-all group relative overflow-hidden"
                         x-data="{ confirmDelete: false }">
                        <div class="absolute inset-0 bg-gradient-to-r from-[var(--color-accent-cyan)] to-transparent opacity-0 group-hover:opacity-5 transition-opacity"></div>

                        {{-- Main row --}}
                        <div class="flex items-center justify-between relative z-10 gap-4">
                            <div class="flex-1 min-w-0">
                                <a href="{{ route('listings.show', $listing) }}" class="text-[16px] font-bold text-white mb-1 truncate block no-underline group-hover:text-[var(--color-accent-cyan)] transition-colors">{{ $listing->title }}</a>
                                <div class="text-[13px] text-[var(--color-text-secondary)] flex items-center gap-2">
                                    <span class="text-white/50">📍</span> {{ $listing->location_city }} <span class="text-white/20">|</span>
                                    <span class="text-white">Rs {{ number_format($listing->price_per_day) }}/day</span>
                                </div>
                            </div>
                            <div class="flex flex-col items-end gap-2 shrink-0">
                                @php
                                    $sMap = ['approved'=>'bg-emerald-500/20 text-emerald-400 border-emerald-500/30','pending'=>'bg-amber-500/20 text-amber-400 border-amber-500/30','rejected'=>'bg-red-500/20 text-red-400 border-red-500/30'];
                                    $sc = $sMap[$listing->status] ?? 'bg-black/10 dark:bg-white/10 text-white border-white/20';
                                @endphp
                                <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider border {{ $sc }} shadow-[0_0_10px_currentColor]">{{ $listing->status }}</span>

                                {{-- Action links --}}
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('listings.availability', $listing) }}"
                                       class="text-[12px] font-medium text-[var(--color-accent-cyan)] hover:text-white transition-colors no-underline">
                                        📅 Calendar
                                    </a>
                                    <a href="{{ route('listings.edit', $listing) }}"
                                       class="text-[12px] font-medium text-[var(--color-accent-purple)] hover:text-white transition-colors no-underline">
                                        ✏️ Edit
                                    </a>
                                    <button @click="confirmDelete = true" type="button"
                                            class="text-[12px] font-medium text-red-400/70 hover:text-red-400 transition-colors">
                                        🗑️ Delete
                                    </button>
                                </div>
                            </div>
                        </div>

                        {{-- Inline delete confirmation --}}
                        <div x-show="confirmDelete"
                             x-transition:enter="transition ease-out duration-150"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             class="mt-4 pt-4 border-t border-red-500/20 flex items-center justify-between gap-4 relative z-10">
                            <p class="text-[13px] text-red-300 font-medium">Delete <span class="font-bold text-white">{{ Str::limit($listing->title, 40) }}</span>? This cannot be undone.</p>
                            <div class="flex gap-2 shrink-0">
                                <form method="POST" action="{{ route('listings.destroy', $listing) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="px-4 py-1.5 rounded-lg bg-red-500/20 text-red-400 border border-red-500/30 hover:bg-red-500 hover:text-white transition-all text-[11px] font-bold uppercase tracking-wide">
                                        Confirm
                                    </button>
                                </form>
                                <button @click="confirmDelete = false" type="button"
                                        class="px-4 py-1.5 rounded-lg bg-black/5 dark:bg-white/5 text-white/60 hover:text-white border border-black/10 dark:border-white/10 transition-all text-[11px] font-bold uppercase tracking-wide">
                                    Cancel
                                </button>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-10">
                        <div class="text-5xl mb-4 opacity-50">📭</div>
                        <p class="text-[var(--color-text-muted)] font-medium mb-4">No listings active yet.</p>
                        <a href="{{ route('listings.create') }}" class="pr-btn pr-btn-primary text-sm no-underline">Create Listing</a>
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- My Bookings (As Renter) -->
            <div class="pr-glass rounded-3xl p-6 md:p-8 pr-fade-up pr-delay-3 lg:col-span-2">
                <div class="flex items-center justify-between mb-8 pb-4 border-b border-black/10 dark:border-white/10">
                    <h2 class="text-xl font-bold flex items-center gap-3">
                        <span class="w-8 h-8 rounded-lg bg-black/10 dark:bg-white/10 flex items-center justify-center text-[var(--color-accent-pink)]">👜</span>
                        My Rentals <span class="text-[12px] font-normal text-[var(--color-text-muted)] uppercase tracking-wider ml-2">(As Renter)</span>
                    </h2>
                    <a href="{{ route('browse') }}" class="text-[13px] font-bold text-[var(--color-accent-pink)] hover:text-white transition-colors uppercase tracking-wider">Find More →</a>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @forelse ($myBookings as $booking)
                    <div class="p-5 rounded-2xl bg-black/5 dark:bg-white/5 border border-white/5 hover:bg-black/10 dark:bg-white/10 hover:border-white/20 transition-all flex flex-col group
                        {{ $booking->status === 'completed' ? 'border-emerald-500/10' : '' }}">
                        <div class="flex items-start justify-between mb-3">
                            <h3 class="text-[15px] font-bold text-white group-hover:text-[var(--color-accent-pink)] transition-colors line-clamp-1 flex-1 pr-2">
                                {{ $booking->listing?->title ?? 'Removed Listing' }}
                            </h3>
                            @php
                                $bMap = [
                                    'approved'  => 'bg-emerald-500/20 text-emerald-400 border-emerald-500/30',
                                    'active'    => 'bg-blue-500/20 text-blue-400 border-blue-500/30',
                                    'completed' => 'bg-emerald-500/20 text-emerald-400 border-emerald-500/30',
                                    'pending'   => 'bg-amber-500/20 text-amber-400 border-amber-500/30',
                                    'rejected'  => 'bg-red-500/20 text-red-400 border-red-500/30',
                                    'cancelled' => 'bg-black/10 dark:bg-white/10 text-white/50 border-black/10 dark:border-white/10',
                                ];
                                $bc = $bMap[$booking->status] ?? 'bg-black/10 dark:bg-white/10 text-white border-white/20';
                            @endphp
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider border {{ $bc }}">
                                {{ $booking->status }}
                            </span>
                        </div>

                        <div class="text-[12px] text-[var(--color-text-secondary)] mb-4 flex-1">
                            <div><span class="opacity-50">📅 Dates:</span> {{ $booking->start_date->format('M d') }} to {{ $booking->end_date->format('M d, Y') }}</div>
                            <div class="mt-1"><span class="opacity-50">💰 Total:</span> Rs {{ number_format($booking->total_amount) }}</div>
                        </div>

                        <div class="mt-auto pt-3 border-t border-black/10 dark:border-white/10 flex justify-between items-center gap-2">
                            {{-- Payment badge --}}
                            @if($booking->payment_status === 'paid')
                                <span class="text-[11px] font-bold text-emerald-400 uppercase tracking-wider flex items-center gap-1">💳 Paid</span>
                            @else
                                <span class="text-[11px] font-bold text-amber-400 uppercase tracking-wider flex items-center gap-1">💳 Pending</span>
                            @endif

                            {{-- Action CTA --}}
                            @if($booking->status === 'approved' && $booking->payment_status === 'pending')
                                <a href="{{ route('bookings.pay', $booking) }}"
                                   class="px-4 py-1.5 rounded-lg bg-[var(--color-accent-cyan)]/20 text-[var(--color-accent-cyan)] border border-[var(--color-accent-cyan)]/30 hover:bg-[var(--color-accent-cyan)] hover:text-black transition-all text-[11px] font-bold uppercase tracking-wide shadow-[0_0_10px_rgba(0,242,254,0.2)] no-underline">
                                    Pay Now
                                </a>
                            @elseif($booking->status === 'pending')
                                <span class="text-[10px] text-[var(--color-text-muted)] italic">Awaiting Host</span>
                            @elseif($booking->status === 'active')
                                <span class="text-[10px] text-blue-400 font-semibold flex items-center gap-1">
                                    🔄 In Progress
                                </span>
                                <a href="{{ route('bookings.handover', $booking) }}"
                                   class="px-4 py-1.5 rounded-lg bg-blue-500/20 text-blue-400 border border-blue-500/30 hover:bg-blue-500/30 transition-all text-[11px] font-bold uppercase tracking-wide no-underline">
                                    🛡️ Proof
                                </a>
                            @elseif($booking->status === 'completed' && $booking->listing)
                                <a href="{{ route('listings.show', $booking->listing) }}#reviews"
                                   class="px-4 py-1.5 rounded-lg bg-amber-500/20 text-amber-400 border border-amber-500/30 hover:bg-amber-500/30 transition-all text-[11px] font-bold uppercase tracking-wide no-underline shadow-[0_0_8px_rgba(245,158,11,0.2)]">
                                    ⭐ Leave Review
                                </a>
                            @endif
                        </div>
                    </div>
                    @empty
                    <div class="md:col-span-2 lg:col-span-3 text-center py-8">
                        <div class="text-4xl mb-3 opacity-50">👜</div>
                        <p class="text-[var(--color-text-muted)] font-medium mb-3">You haven't rented anything yet.</p>
                        <a href="{{ route('browse') }}" class="pr-btn pr-btn-outline text-sm no-underline inline-block">Explore Listings</a>
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- Booking Requests (Host) -->
            <div class="pr-glass rounded-3xl p-6 md:p-8 pr-fade-up pr-delay-3">
                <div class="flex items-center justify-between mb-8 pb-4 border-b border-black/10 dark:border-white/10">
                    <h2 class="text-xl font-bold flex items-center gap-3">
                        <span class="w-8 h-8 rounded-lg bg-black/10 dark:bg-white/10 flex items-center justify-center text-[var(--color-accent-purple)]">📬</span>
                        My Bookings <span class="text-[12px] font-normal text-[var(--color-text-muted)] uppercase tracking-wider ml-2">(As Host)</span>
                    </h2>
                </div>

                <div class="space-y-4">
                    @forelse ($hostBookingRequests as $booking)
                    <div class="p-5 rounded-2xl bg-black/5 dark:bg-white/5 border border-white/5 hover:bg-black/10 dark:bg-white/10 hover:border-white/20 transition-all group relative overflow-hidden
                        {{ $booking->status === 'active' ? 'border-blue-500/15' : '' }}">
                        <div class="absolute inset-0 bg-gradient-to-r from-[var(--color-accent-purple)] to-transparent opacity-0 group-hover:opacity-5 transition-opacity"></div>
                        <div class="relative z-10">
                            <div class="flex items-start justify-between gap-4 mb-4">
                                <div class="flex-1 min-w-0">
                                    <div class="text-[15px] font-bold text-white mb-1 truncate group-hover:text-[var(--color-accent-purple)] transition-colors">
                                        {{ $booking->listing?->title ?? '—' }}
                                    </div>
                                    <div class="text-[13px] text-[var(--color-text-secondary)] font-medium flex items-center gap-2">
                                        <span>🧑 {{ $booking->renter?->name }}</span>
                                        @if($booking->status === 'active')
                                        <span class="text-blue-400 text-[11px] font-bold bg-blue-500/10 px-2 py-0.5 rounded-full border border-blue-500/20">
                                            🔄 Active Rental
                                        </span>
                                        @endif
                                    </div>
                                </div>
                                @php
                                    $bMap = [
                                        'approved'  => 'bg-emerald-500/20 text-emerald-400 border-emerald-500/30',
                                        'active'    => 'bg-blue-500/20 text-blue-400 border-blue-500/30',
                                        'pending'   => 'bg-amber-500/20 text-amber-400 border-amber-500/30',
                                        'rejected'  => 'bg-red-500/20 text-red-400 border-red-500/30',
                                        'cancelled' => 'bg-black/10 dark:bg-white/10 text-white/50 border-black/10 dark:border-white/10',
                                    ];
                                    $bc = $bMap[$booking->status] ?? 'bg-black/10 dark:bg-white/10 text-white border-white/20';
                                @endphp
                                <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider border {{ $bc }} shadow-[0_0_10px_currentColor] shrink-0">
                                    {{ $booking->status }}
                                </span>
                            </div>

                            <div class="flex items-center justify-between pt-3 border-t border-black/10 dark:border-white/10 gap-3">
                                <div class="text-[12px] text-[var(--color-text-secondary)] flex items-center gap-2 min-w-0">
                                    <span class="shrink-0">📅 {{ $booking->start_date->format('M d') }} – {{ $booking->end_date->format('M d') }}</span>
                                    <span class="text-white/20 shrink-0">|</span>
                                    <span class="text-white font-bold shrink-0">Rs {{ number_format($booking->total_amount) }}</span>
                                </div>

                                <div class="flex gap-2 shrink-0">
                                    @if ($booking->status === 'pending')
                                        <form method="POST" action="{{ route('bookings.approve', $booking) }}">
                                            @csrf
                                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 hover:bg-emerald-500/30 hover:shadow-[0_0_15px_rgba(16,185,129,0.3)] transition-all text-[11px] font-bold uppercase tracking-wide">Approve</button>
                                        </form>
                                        <form method="POST" action="{{ route('bookings.reject', $booking) }}">
                                            @csrf
                                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-500/10 text-red-400 hover:bg-red-500/20 transition-all text-[11px] font-bold uppercase tracking-wide">Reject</button>
                                        </form>

                                    @elseif ($booking->status === 'approved')
                                        <form method="POST" action="{{ route('bookings.reject', $booking) }}">
                                            @csrf
                                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-500/10 text-red-400 hover:bg-red-500/20 transition-all text-[11px] font-bold uppercase tracking-wide">Cancel</button>
                                        </form>

                                    @elseif ($booking->status === 'active' && $booking->payment_status === 'paid')
                                        <a href="{{ route('bookings.handover', $booking) }}"
                                           class="px-3 py-1.5 rounded-lg bg-blue-500/20 text-blue-400 border border-blue-500/30 hover:bg-blue-500/30 transition-all text-[11px] font-bold uppercase tracking-wide no-underline">
                                            🛡️ Handover Proof
                                        </a>
                                        <div x-data="{ confirm: false }">
                                            <button x-show="!confirm" @click="confirm = true" type="button"
                                                    class="px-3 py-1.5 rounded-lg bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 hover:bg-emerald-500/30 hover:shadow-[0_0_15px_rgba(16,185,129,0.3)] transition-all text-[11px] font-bold uppercase tracking-wide flex items-center gap-1.5">
                                                ✓ Mark Completed
                                            </button>
                                            <div x-show="confirm" x-transition class="flex items-center gap-2">
                                                <span class="text-[11px] text-white/60 font-medium">Confirm?</span>
                                                <form method="POST" action="{{ route('bookings.complete', $booking) }}">
                                                    @csrf
                                                    <button type="submit"
                                                            class="px-3 py-1.5 rounded-lg bg-emerald-500 text-white hover:bg-emerald-400 transition-all text-[11px] font-bold uppercase tracking-wide shadow-[0_0_15px_rgba(16,185,129,0.4)]">
                                                        Yes
                                                    </button>
                                                </form>
                                                <button @click="confirm = false" type="button"
                                                        class="px-3 py-1.5 rounded-lg bg-black/5 dark:bg-white/5 text-white/50 hover:text-white border border-black/10 dark:border-white/10 transition-all text-[11px] font-bold uppercase tracking-wide">
                                                    No
                                                </button>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-10">
                        <div class="text-5xl mb-4 opacity-50">📮</div>
                        <p class="text-[var(--color-text-muted)] font-medium">No active bookings yet.</p>
                    </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>

    {{-- ── Activity Charts ── --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-8 pr-fade-up">
        <div class="pr-glass rounded-3xl p-6 md:p-8 border border-black/10 dark:border-white/10">
            <h2 class="text-lg font-bold mb-5 flex items-center gap-2">
                <span class="w-7 h-7 rounded-lg bg-black/10 dark:bg-white/10 flex items-center justify-center text-[var(--color-accent-cyan)] text-sm">💸</span>
                My Spending — Last 6 Months
            </h2>
            <canvas id="spendingChart" height="140"></canvas>
        </div>
        <div class="pr-glass rounded-3xl p-6 md:p-8 border border-black/10 dark:border-white/10">
            <h2 class="text-lg font-bold mb-5 flex items-center gap-2">
                <span class="w-7 h-7 rounded-lg bg-black/10 dark:bg-white/10 flex items-center justify-center text-emerald-400 text-sm">💰</span>
                My Earnings — Last 6 Months
            </h2>
            <canvas id="earningsChart" height="140"></canvas>
        </div>
    </div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const isDark     = document.documentElement.classList.contains('dark');
    const gridColor  = isDark ? 'rgba(255,255,255,0.06)' : 'rgba(0,0,0,0.06)';
    const labelColor = isDark ? 'rgba(255,255,255,0.4)'  : 'rgba(15,23,42,0.45)';

    const spendLabels = @json($spendingTrend->pluck('label'));
    const spendData   = @json($spendingTrend->pluck('amount'));
    const earnLabels  = @json($earningsTrend->pluck('label'));
    const earnData    = @json($earningsTrend->pluck('amount'));

    const lineDefaults = (color, fill) => ({
        borderColor: color,
        backgroundColor: color.replace(')', ',0.12)').replace('rgb', 'rgba'),
        borderWidth: 2.5,
        pointBackgroundColor: color,
        pointRadius: 4,
        pointHoverRadius: 6,
        tension: 0.4,
        fill: fill,
    });

    new Chart(document.getElementById('spendingChart'), {
        type: 'line',
        data: {
            labels: spendLabels,
            datasets: [{ label: 'Spent (Rs)', data: spendData, ...lineDefaults('#0ea5e9', true) }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: { callbacks: { label: ctx => ' Rs ' + Number(ctx.raw).toLocaleString() } }
            },
            scales: {
                x: { grid: { color: gridColor }, ticks: { color: labelColor } },
                y: {
                    grid: { color: gridColor },
                    ticks: { color: labelColor, callback: v => v >= 1000 ? 'Rs '+(v/1000).toFixed(0)+'k' : 'Rs '+v }
                }
            }
        }
    });

    new Chart(document.getElementById('earningsChart'), {
        type: 'line',
        data: {
            labels: earnLabels,
            datasets: [{ label: 'Earned (Rs)', data: earnData, ...lineDefaults('#10b981', true) }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: { callbacks: { label: ctx => ' Rs ' + Number(ctx.raw).toLocaleString() } }
            },
            scales: {
                x: { grid: { color: gridColor }, ticks: { color: labelColor } },
                y: {
                    grid: { color: gridColor },
                    ticks: { color: labelColor, callback: v => v >= 1000 ? 'Rs '+(v/1000).toFixed(0)+'k' : 'Rs '+v }
                }
            }
        }
    });
});
</script>
@endpush

</div>
</x-app-layout>
