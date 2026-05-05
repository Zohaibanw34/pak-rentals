<x-app-layout>
    <div class="max-w-[1500px] mx-auto min-h-[calc(100vh-80px)] relative z-10 py-6 px-4">
        <div class="flex flex-col md:flex-row gap-6">

            @include('admin.partials.sidebar')

            <div class="flex-1 min-w-0">

                {{-- Header --}}
                <div class="flex items-center justify-between mb-8 pr-fade-up">
                    <div>
                        <h2 class="text-[28px] font-bold text-white mb-1 flex items-center gap-3">
                            <span class="text-emerald-400 drop-shadow-[0_0_10px_rgba(16,185,129,0.5)]">📅</span>
                            Platform Bookings
                        </h2>
                        <p class="text-[14px] text-[var(--color-text-secondary)] font-medium">
                            Monitor all rental transactions. Cancel disputes or issue refunds.
                        </p>
                    </div>
                    <div class="text-[13px] text-[var(--color-text-muted)] font-medium pr-glass px-4 py-2 rounded-xl border border-black/10 dark:border-white/10">
                        {{ $bookings->total() }} total bookings
                    </div>
                </div>

                @if(session('success'))
                <div class="pr-glass border-l-4 border-[var(--color-accent-cyan)] px-5 py-4 rounded-xl mb-6 flex items-center gap-3 pr-fade-up">
                    <span class="text-[var(--color-accent-cyan)]">✓</span>
                    <span class="text-white font-medium text-[14px]">{{ session('success') }}</span>
                </div>
                @endif

                {{-- Table --}}
                <div class="pr-glass rounded-3xl overflow-hidden border border-black/10 dark:border-white/10 pr-fade-up pr-delay-1">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse min-w-[1000px]">
                            <thead class="bg-black/5 dark:bg-white/5 border-b border-black/10 dark:border-white/10">
                                <tr>
                                    <th class="py-4 px-5 text-[11px] font-bold tracking-wider text-[var(--color-text-muted)] uppercase">Listing</th>
                                    <th class="py-4 px-5 text-[11px] font-bold tracking-wider text-[var(--color-text-muted)] uppercase">Parties</th>
                                    <th class="py-4 px-5 text-[11px] font-bold tracking-wider text-[var(--color-text-muted)] uppercase">Dates</th>
                                    <th class="py-4 px-5 text-[11px] font-bold tracking-wider text-[var(--color-text-muted)] uppercase">Amount</th>
                                    <th class="py-4 px-5 text-[11px] font-bold tracking-wider text-[var(--color-text-muted)] uppercase">Status</th>
                                    <th class="py-4 px-5 text-[11px] font-bold tracking-wider text-[var(--color-text-muted)] uppercase text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/5">
                                @forelse($bookings as $booking)
                                @php
                                    $canCancel = in_array($booking->status, ['pending', 'approved', 'active']);
                                    $canRefund = $booking->payment_status === 'paid';
                                    $bMap = [
                                        'pending'   => 'bg-amber-500/20 text-amber-400 border-amber-500/30',
                                        'approved'  => 'bg-emerald-500/20 text-emerald-400 border-emerald-500/30',
                                        'active'    => 'bg-blue-500/20 text-blue-400 border-blue-500/30',
                                        'completed' => 'bg-emerald-500/20 text-emerald-400 border-emerald-500/30',
                                        'cancelled' => 'bg-black/10 dark:bg-white/10 text-white/40 border-black/10 dark:border-white/10',
                                        'rejected'  => 'bg-red-500/20 text-red-400 border-red-500/30',
                                    ];
                                    $pMap = [
                                        'paid'     => 'text-emerald-400',
                                        'pending'  => 'text-amber-400',
                                        'failed'   => 'text-red-400',
                                        'refunded' => 'text-blue-400',
                                    ];
                                    $bc = $bMap[$booking->status] ?? 'bg-black/10 dark:bg-white/10 text-white border-white/20';
                                    $pc = $pMap[$booking->payment_status] ?? 'text-white/50';
                                @endphp
                                <tr class="hover:bg-black/5 dark:bg-white/5 transition-colors group">

                                    {{-- Listing --}}
                                    <td class="py-4 px-5">
                                        <div class="text-[14px] font-bold text-white group-hover:text-emerald-400 transition-colors truncate max-w-[180px]"
                                             title="{{ $booking->listing?->title ?? 'Removed' }}">
                                            {{ $booking->listing?->title ?? 'Removed Listing' }}
                                        </div>
                                        <div class="text-[11px] text-[var(--color-text-muted)] mt-0.5">#{{ $booking->id }}</div>
                                    </td>

                                    {{-- Parties --}}
                                    <td class="py-4 px-5">
                                        <div class="space-y-1">
                                            <div class="flex items-center gap-1.5 text-[12px]">
                                                <span class="text-[var(--color-text-muted)] text-[10px] font-bold uppercase w-5">H</span>
                                                <span class="text-white font-medium truncate max-w-[120px]">{{ $booking->host?->name ?? '—' }}</span>
                                            </div>
                                            <div class="flex items-center gap-1.5 text-[12px]">
                                                <span class="text-[var(--color-text-muted)] text-[10px] font-bold uppercase w-5">R</span>
                                                <span class="text-white font-medium truncate max-w-[120px]">{{ $booking->renter?->name ?? '—' }}</span>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Dates --}}
                                    <td class="py-4 px-5 text-[12px] text-[var(--color-text-secondary)] font-medium whitespace-nowrap">
                                        <div>{{ $booking->start_date->format('M d') }} → {{ $booking->end_date->format('M d, Y') }}</div>
                                        <div class="text-[11px] text-[var(--color-text-muted)] mt-0.5">{{ $booking->created_at->diffForHumans() }}</div>
                                    </td>

                                    {{-- Amount --}}
                                    <td class="py-4 px-5">
                                        <div class="text-[15px] font-bold text-white">Rs {{ number_format($booking->total_amount) }}</div>
                                        <div class="text-[11px] font-bold uppercase tracking-wider {{ $pc }} mt-0.5 flex items-center gap-1">
                                            💳 {{ $booking->payment_status }}
                                        </div>
                                    </td>

                                    {{-- Status --}}
                                    <td class="py-4 px-5">
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider border {{ $bc }}">
                                            {{ $booking->status }}
                                        </span>
                                    </td>

                                    {{-- Actions --}}
                                    <td class="py-4 px-5">
                                        <div class="flex items-center justify-end gap-2 flex-wrap">

                                            {{-- Confirm Payment --}}
                                            @if($booking->status === 'approved' && $booking->payment_status === 'pending')
                                            <form method="POST" action="{{ route('admin.bookings.confirm-payment', $booking) }}"
                                                  x-data="{ confirm: false }">
                                                @csrf
                                                <button x-show="!confirm"
                                                        @click.prevent="confirm = true"
                                                        type="button"
                                                        class="px-3 py-1.5 rounded-lg text-[11px] font-bold uppercase tracking-wide bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 hover:bg-emerald-500/30 hover:shadow-[0_0_12px_rgba(16,185,129,0.3)] transition-all">
                                                    ✓ Confirm Payment
                                                </button>
                                                <div x-show="confirm" x-transition class="flex items-center gap-1.5">
                                                    <span class="text-[11px] text-white/50 whitespace-nowrap">Mark Rs {{ number_format($booking->total_amount) }} as paid?</span>
                                                    <button type="submit"
                                                            class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-emerald-500 text-white hover:bg-emerald-400 transition-all">
                                                        Yes
                                                    </button>
                                                    <button @click="confirm = false" type="button"
                                                            class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-black/10 dark:bg-white/10 text-white/60 hover:text-white">
                                                        No
                                                    </button>
                                                </div>
                                            </form>
                                            @endif

                                            {{-- Refund --}}
                                            @if($canRefund && $booking->status !== 'cancelled')
                                            <form method="POST" action="{{ route('admin.bookings.refund', $booking) }}"
                                                  x-data="{ confirm: false }">
                                                @csrf
                                                <button x-show="!confirm"
                                                        @click.prevent="confirm = true"
                                                        type="button"
                                                        class="px-3 py-1.5 rounded-lg text-[11px] font-bold uppercase tracking-wide bg-blue-500/20 text-blue-400 border border-blue-500/30 hover:bg-blue-500/30 hover:shadow-[0_0_12px_rgba(59,130,246,0.3)] transition-all">
                                                    💸 Refund
                                                </button>
                                                <div x-show="confirm" x-transition class="flex items-center gap-1.5">
                                                    <span class="text-[11px] text-white/50 whitespace-nowrap">Refund Rs {{ number_format($booking->total_amount) }}?</span>
                                                    <button type="submit"
                                                            class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-blue-500 text-white hover:bg-blue-400 transition-all">
                                                        Yes
                                                    </button>
                                                    <button @click="confirm = false" type="button"
                                                            class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-black/10 dark:bg-white/10 text-white/60 hover:text-white">
                                                        No
                                                    </button>
                                                </div>
                                            </form>
                                            @endif

                                            {{-- Cancel --}}
                                            @if($canCancel)
                                            <form method="POST" action="{{ route('admin.bookings.cancel', $booking) }}"
                                                  x-data="{ confirm: false }">
                                                @csrf
                                                <button x-show="!confirm"
                                                        @click.prevent="confirm = true"
                                                        type="button"
                                                        class="px-3 py-1.5 rounded-lg text-[11px] font-bold uppercase tracking-wide bg-red-500/10 text-red-400 border border-red-500/20 hover:bg-red-500/20 transition-all">
                                                    ✕ Cancel
                                                </button>
                                                <div x-show="confirm" x-transition class="flex items-center gap-1.5">
                                                    <span class="text-[11px] text-white/50">Sure?</span>
                                                    <button type="submit"
                                                            class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-red-500 text-white hover:bg-red-400 transition-all">
                                                        Yes
                                                    </button>
                                                    <button @click="confirm = false" type="button"
                                                            class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-black/10 dark:bg-white/10 text-white/60 hover:text-white">
                                                        No
                                                    </button>
                                                </div>
                                            </form>
                                            @endif

                                            {{-- Terminal state label --}}
                                            @if(!$canCancel && !$canRefund)
                                            <span class="text-[11px] text-[var(--color-text-muted)] italic">No actions</span>
                                            @endif

                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="py-12 text-center text-[14px] text-[var(--color-text-muted)]">No bookings found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($bookings->hasPages())
                    <div class="px-6 py-4 border-t border-black/10 dark:border-white/10 bg-black/5 dark:bg-white/5">
                        {{ $bookings->links() }}
                    </div>
                    @endif
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
