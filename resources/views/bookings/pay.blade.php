<x-app-layout>
    <x-slot name="header">
        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 text-[14px] text-[var(--color-text-secondary)] hover:text-white transition-colors mb-4 no-underline group pr-fade-up">
            <span class="group-hover:-translate-x-1 transition-transform">←</span> Back to Dashboard
        </a>
    </x-slot>

    <div class="max-w-2xl mx-auto py-8 px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="pr-glass rounded-3xl overflow-hidden border border-black/10 dark:border-white/10 shadow-[0_20px_50px_rgba(0,0,0,0.5)] pr-fade-up">
            <!-- Top accent bar -->
            <div class="h-1.5 w-full bg-gradient-to-r from-[var(--color-accent-cyan)] to-[var(--color-accent-purple)]"></div>

            <div class="p-8">
                <h2 class="text-2xl font-bold text-white mb-8 flex items-center gap-3">
                    <span class="text-[var(--color-accent-cyan)] drop-shadow-[0_0_10px_rgba(0,242,254,0.5)]">💳</span> Complete Payment
                </h2>

                <!-- Booking Summary -->
                <div class="mb-10 bg-black/5 dark:bg-white/5 border border-black/10 dark:border-white/10 rounded-2xl p-6 relative overflow-hidden">
                    <div class="absolute right-0 top-0 w-32 h-32 bg-[var(--color-accent-cyan)]/10 blur-[40px] -z-10 translate-x-1/2 -translate-y-1/2 rounded-full"></div>
                    
                    <h3 class="text-[11px] font-bold uppercase tracking-widest text-[var(--color-text-muted)] mb-5">Booking Summary</h3>
                    
                    <div class="space-y-4">
                        <div class="flex justify-between items-center">
                            <span class="text-[14px] text-[var(--color-text-secondary)]">Listing</span>
                            <span class="text-[15px] font-bold text-white truncate max-w-[250px]">{{ $booking->listing?->title ?? '—' }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-[14px] text-[var(--color-text-secondary)]">Dates</span>
                            <span class="text-[15px] font-semibold text-white">
                                {{ $booking->start_date->format('d M Y') }} <span class="text-[var(--color-accent-cyan)] mx-1">→</span> {{ $booking->end_date->format('d M Y') }}
                            </span>
                        </div>
                        <hr class="border-black/10 dark:border-white/10 my-4">
                        <div class="flex justify-between items-center">
                            <span class="text-[16px] font-bold text-white">Total Amount</span>
                            <span class="text-2xl font-black pr-gradient-text drop-shadow-[0_0_10px_rgba(0,242,254,0.3)]">
                                Rs {{ number_format($booking->total_amount) }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Payment Form -->
                <div>
                    <h3 class="text-[11px] font-bold uppercase tracking-widest text-[var(--color-text-muted)] mb-5">Select Payment Method</h3>

                    <form method="POST" action="{{ route('bookings.pay.submit', $booking) }}" class="space-y-4">
                        @csrf

                        <!-- Gateway options -->
                        <div class="space-y-3">
                            @foreach([
                                ['jazzcash',     '💚', 'JazzCash',      'Pay via JazzCash mobile wallet'],
                                ['easypaisa',    '🟠', 'EasyPaisa',     'Pay via EasyPaisa mobile account'],
                                ['bank-transfer','🏦', 'Bank Transfer', 'Direct bank transfer / HBL / MCB'],
                            ] as $gw)
                            <label class="flex items-center gap-4 p-4 rounded-xl border border-black/10 dark:border-white/10 bg-black/5 dark:bg-white/5 cursor-pointer hover:bg-black/10 dark:bg-white/10 hover:border-[var(--color-accent-cyan)] transition-all group">
                                <input type="radio" name="gateway" value="{{ $gw[0] }}"
                                       {{ $loop->first ? 'checked' : '' }}
                                       class="w-4 h-4 text-[var(--color-accent-cyan)] bg-black/50 border-white/20 focus:ring-[var(--color-accent-cyan)] focus:ring-offset-0">
                                <span class="text-2xl group-hover:scale-110 transition-transform">{{ $gw[1] }}</span>
                                <div>
                                    <div class="text-[15px] font-bold text-white group-hover:text-[var(--color-accent-cyan)] transition-colors">{{ $gw[2] }}</div>
                                    <div class="text-[12px] text-[var(--color-text-secondary)]">{{ $gw[3] }}</div>
                                </div>
                            </label>
                            @endforeach
                        </div>

                        <!-- MVP note -->
                        <div class="mt-6 p-4 rounded-xl bg-amber-500/10 border border-amber-500/20 text-[12px] text-amber-200/80 leading-relaxed flex items-start gap-3">
                            <span class="text-amber-400 text-lg">ℹ️</span>
                            <div>
                                <strong class="text-amber-400 block mb-1">Demo Mode Active</strong>
                                This simulates a successful payment for MVP flow validation. Real gateway integration coming soon.
                            </div>
                        </div>

                        <button type="submit" class="pr-btn pr-btn-primary w-full py-4 text-[16px] mt-6 shadow-[0_10px_30px_rgba(0,114,255,0.4)] hover:shadow-[0_15px_40px_rgba(0,114,255,0.6)]">
                            Confirm Payment · Rs {{ number_format($booking->total_amount) }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
