<x-app-layout>
    <div class="max-w-[1500px] mx-auto min-h-[calc(100vh-80px)] relative z-10 py-6 px-4">
        <div class="flex flex-col md:flex-row h-full gap-6">
            
            @include('admin.partials.sidebar')

            <!-- Admin Main -->
            <div class="flex-1">
                
                <div class="flex items-center justify-between mb-8 pr-fade-up">
                    <div>
                        <h2 class="text-[28px] font-bold text-white mb-1 flex items-center gap-3">
                            <span class="text-amber-400 drop-shadow-[0_0_10px_rgba(245,158,11,0.5)]">💸</span> Platform Financials
                        </h2>
                        <div class="text-[14px] text-[var(--color-text-secondary)] font-medium">Confirm pending payments and track all transactions.</div>
                    </div>
                </div>

                @if(session('success'))
                <div class="pr-glass border-l-4 border-emerald-500 px-5 py-4 rounded-xl mb-6 flex items-center gap-3 pr-fade-up">
                    <span class="text-emerald-400">✓</span>
                    <span class="text-white font-medium text-[14px]">{{ session('success') }}</span>
                </div>
                @endif

                <div class="pr-glass rounded-3xl overflow-hidden border border-black/10 dark:border-white/10 pr-fade-up pr-delay-1">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse min-w-[900px]">
                            <thead class="bg-black/5 dark:bg-white/5 border-b border-black/10 dark:border-white/10">
                                <tr>
                                    <th class="py-4 px-6 text-[11px] font-bold tracking-wider text-[var(--color-text-muted)] uppercase">Transaction</th>
                                    <th class="py-4 px-6 text-[11px] font-bold tracking-wider text-[var(--color-text-muted)] uppercase">Booking / Listing</th>
                                    <th class="py-4 px-6 text-[11px] font-bold tracking-wider text-[var(--color-text-muted)] uppercase">Renter</th>
                                    <th class="py-4 px-6 text-[11px] font-bold tracking-wider text-[var(--color-text-muted)] uppercase">Amount</th>
                                    <th class="py-4 px-6 text-[11px] font-bold tracking-wider text-[var(--color-text-muted)] uppercase">Gateway</th>
                                    <th class="py-4 px-6 text-[11px] font-bold tracking-wider text-[var(--color-text-muted)] uppercase">Status</th>
                                    <th class="py-4 px-6 text-[11px] font-bold tracking-wider text-[var(--color-text-muted)] uppercase text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/5">
                                @forelse($payments as $payment)
                                @php
                                    $isPending = $payment->status === 'pending';
                                @endphp
                                <tr class="hover:bg-black/5 dark:hover:bg-white/5 transition-colors group {{ $isPending ? 'bg-amber-500/5' : '' }}">

                                    {{-- Transaction ID --}}
                                    <td class="py-4 px-6">
                                        <div class="text-[12px] font-mono font-bold {{ $isPending ? 'text-amber-400' : 'text-white' }} group-hover:text-amber-400 transition-colors">
                                            {{ $payment->transaction_id }}
                                        </div>
                                        <div class="text-[11px] text-[var(--color-text-muted)] mt-0.5">
                                            {{ $payment->created_at->format('M d, Y · h:i A') }}
                                        </div>
                                    </td>

                                    {{-- Booking / Listing --}}
                                    <td class="py-4 px-6">
                                        <div class="text-[13px] font-bold text-white truncate max-w-[200px]">
                                            {{ $payment->booking?->listing?->title ?? '—' }}
                                        </div>
                                        <div class="text-[11px] text-[var(--color-text-secondary)] mt-0.5">
                                            Booking #{{ $payment->booking_id }} · Host: {{ $payment->booking?->host?->name ?? '—' }}
                                        </div>
                                    </td>

                                    {{-- Renter --}}
                                    <td class="py-4 px-6">
                                        <div class="text-[13px] font-medium text-white">
                                            {{ $payment->booking?->renter?->name ?? '—' }}
                                        </div>
                                        <div class="text-[11px] text-[var(--color-text-muted)]">
                                            {{ $payment->booking?->renter?->email ?? '' }}
                                        </div>
                                    </td>

                                    {{-- Amount --}}
                                    <td class="py-4 px-6">
                                        <div class="text-[15px] font-bold {{ $isPending ? 'text-amber-400' : 'pr-gradient-text' }}">
                                            Rs {{ number_format($payment->amount) }}
                                        </div>
                                    </td>

                                    {{-- Gateway --}}
                                    <td class="py-4 px-6">
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider border bg-black/10 dark:bg-white/10 text-white/80 border-white/20">
                                            {{ str_replace('-', ' ', $payment->gateway) }}
                                        </span>
                                    </td>

                                    {{-- Status badge --}}
                                    <td class="py-4 px-6">
                                        @if($isPending)
                                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider border bg-amber-500/20 text-amber-400 border-amber-500/30">
                                                ⏳ Awaiting Confirmation
                                            </span>
                                        @elseif($payment->status === 'success')
                                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider border bg-emerald-500/20 text-emerald-400 border-emerald-500/30">
                                                ✓ Confirmed
                                            </span>
                                        @else
                                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider border bg-black/10 dark:bg-white/10 text-white/50 border-white/20">
                                                {{ $payment->status }}
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Action --}}
                                    <td class="py-4 px-6">
                                        <div class="flex justify-end">
                                            @if($isPending)
                                            <form method="POST"
                                                  action="{{ route('admin.payments.confirm', $payment) }}"
                                                  x-data="{ confirm: false }">
                                                @csrf
                                                <button x-show="!confirm"
                                                        @click.prevent="confirm = true"
                                                        type="button"
                                                        class="px-4 py-2 rounded-xl text-[11px] font-bold uppercase tracking-wide bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 hover:bg-emerald-500/30 hover:shadow-[0_0_16px_rgba(16,185,129,0.3)] transition-all whitespace-nowrap">
                                                    ✓ Confirm Payment
                                                </button>
                                                <div x-show="confirm" x-transition class="flex items-center gap-2">
                                                    <span class="text-[11px] text-white/50 whitespace-nowrap">Confirm Rs {{ number_format($payment->amount) }}?</span>
                                                    <button type="submit"
                                                            class="px-3 py-1.5 rounded-lg text-[11px] font-bold bg-emerald-500 text-white hover:bg-emerald-400 transition-all">
                                                        Yes
                                                    </button>
                                                    <button @click="confirm = false" type="button"
                                                            class="px-3 py-1.5 rounded-lg text-[11px] font-bold bg-black/10 dark:bg-white/10 text-white/60 hover:text-white">
                                                        No
                                                    </button>
                                                </div>
                                            </form>
                                            @else
                                                <span class="text-[11px] text-[var(--color-text-muted)] italic">
                                                    {{ $payment->paid_at ? $payment->paid_at->format('M d, Y') : '—' }}
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="py-12 text-center text-[14px] text-[var(--color-text-muted)]">No payments found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if($payments->hasPages())
                    <div class="px-6 py-4 border-t border-black/10 dark:border-white/10 bg-black/5 dark:bg-white/5">
                        {{ $payments->links() }}
                    </div>
                    @endif
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
