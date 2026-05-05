<x-app-layout>
    <div class="max-w-[1000px] mx-auto px-4 sm:px-6 lg:px-8 py-12 relative z-10">
        
        <div class="mb-12 pr-fade-up">
            <h2 class="text-4xl font-bold text-white mb-2">
                <span class="text-[var(--color-accent-cyan)] drop-shadow-[0_0_10px_rgba(0,242,254,0.5)]">🔔</span> Notifications
            </h2>
            <p class="text-[var(--color-text-secondary)] font-medium">Your activity feed — messages, payments & requests</p>
        </div>

        <div class="space-y-8">

            {{-- ===== UNREAD MESSAGES ===== --}}
            <div class="pr-glass rounded-3xl overflow-hidden pr-fade-up border border-black/10 dark:border-white/10 shadow-[0_20px_50px_rgba(0,0,0,0.5)]">
                <div class="px-6 py-5 border-b border-black/10 dark:border-white/10 bg-black/5 dark:bg-white/5 flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <span class="text-2xl">✉️</span>
                        <h3 class="text-[16px] font-bold text-white tracking-wide">Unread Messages</h3>
                    </div>
                    @if($unreadMessages->count())
                    <span class="bg-[var(--color-accent-cyan)]/20 text-[var(--color-accent-cyan)] text-[11px] font-bold px-3 py-1 rounded-full border border-[var(--color-accent-cyan)]/30 shadow-[0_0_10px_rgba(0,242,254,0.3)]">{{ $unreadMessages->count() }} new</span>
                    @endif
                </div>
                
                @forelse ($unreadMessages as $msg)
                <div class="px-6 py-5 border-b border-white/5 hover:bg-black/5 dark:bg-white/5 transition-colors group">
                    <div class="flex items-start justify-between gap-6">
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-3 mb-2">
                                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-[var(--color-accent-cyan)] to-[var(--color-accent-blue)] flex items-center justify-center text-[11px] font-bold text-white flex-shrink-0 shadow-[0_0_10px_rgba(0,242,254,0.3)]">
                                    {{ strtoupper(substr($msg->sender?->name ?? '?', 0, 1)) }}
                                </div>
                                <span class="font-bold text-[15px] text-white group-hover:text-[var(--color-accent-cyan)] transition-colors">{{ $msg->sender?->name ?? 'Unknown' }}</span>
                                @if($msg->listing)
                                <span class="text-[12px] text-[var(--color-text-muted)]">about</span>
                                <span class="text-[12px] text-[var(--color-accent-cyan)] font-semibold">{{ \Illuminate\Support\Str::limit($msg->listing->title, 40) }}</span>
                                @endif
                            </div>
                            <p class="text-[14px] text-[var(--color-text-secondary)] leading-relaxed pl-11 line-clamp-2">
                                {{ $msg->message }}
                            </p>
                        </div>
                        <a href="{{ route('inbox.index', ['partner' => $msg->sender_id, 'listing' => $msg->listing_id]) }}"
                           class="pr-btn pr-btn-primary px-5 py-2 text-[12px] no-underline shrink-0">
                            Open Chat
                        </a>
                    </div>
                </div>
                @empty
                <div class="py-12 text-center">
                    <div class="text-5xl mb-4 opacity-30 pr-float">✅</div>
                    <p class="text-[15px] text-[var(--color-text-muted)] font-medium">All caught up! No unread messages.</p>
                </div>
                @endforelse
            </div>

            {{-- ===== PENDING PAYMENTS ===== --}}
            <div class="pr-glass rounded-3xl overflow-hidden pr-fade-up pr-delay-1 border border-black/10 dark:border-white/10 shadow-[0_20px_50px_rgba(0,0,0,0.5)]">
                <div class="px-6 py-5 border-b border-black/10 dark:border-white/10 bg-black/5 dark:bg-white/5 flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <span class="text-2xl">💳</span>
                        <h3 class="text-[16px] font-bold text-white tracking-wide">Pending Payments</h3>
                    </div>
                    @if($paymentAlerts->count())
                    <span class="bg-amber-500/20 text-amber-400 text-[11px] font-bold px-3 py-1 rounded-full border border-amber-500/30 shadow-[0_0_10px_rgba(245,158,11,0.3)]">{{ $paymentAlerts->count() }} pending</span>
                    @endif
                </div>
                
                @forelse ($paymentAlerts as $booking)
                <div class="px-6 py-5 border-b border-white/5 hover:bg-black/5 dark:bg-white/5 transition-colors group flex items-center justify-between gap-6">
                    <div>
                        <p class="font-bold text-[15px] text-white mb-1 group-hover:text-amber-400 transition-colors">{{ $booking->listing?->title ?? '—' }}</p>
                        <p class="text-[13px] font-medium">
                            <span class="text-[var(--color-text-muted)]">Total Due:</span> 
                            <span class="text-amber-400 font-bold ml-1">Rs {{ number_format($booking->total_amount) }}</span>
                        </p>
                    </div>
                    <a href="{{ route('bookings.pay', $booking) }}" class="pr-btn px-6 py-2.5 bg-amber-500/20 text-amber-400 border border-amber-500/30 hover:bg-amber-500 hover:text-black transition-all text-[12px] font-bold uppercase tracking-wide no-underline shadow-[0_0_15px_rgba(245,158,11,0.2)]">
                        Pay Now 💰
                    </a>
                </div>
                @empty
                <div class="py-12 text-center">
                    <div class="text-5xl mb-4 opacity-30 pr-float">✅</div>
                    <p class="text-[15px] text-[var(--color-text-muted)] font-medium">No pending payments. You're all clear!</p>
                </div>
                @endforelse
            </div>

            {{-- ===== HOST BOOKING REQUESTS ===== --}}
            <div class="pr-glass rounded-3xl overflow-hidden pr-fade-up pr-delay-2 border border-black/10 dark:border-white/10 shadow-[0_20px_50px_rgba(0,0,0,0.5)]">
                <div class="px-6 py-5 border-b border-black/10 dark:border-white/10 bg-black/5 dark:bg-white/5 flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <span class="text-2xl">📬</span>
                        <h3 class="text-[16px] font-bold text-white tracking-wide">Hosting Requests</h3>
                    </div>
                    @if($hostAlerts->count())
                    <span class="bg-[var(--color-accent-purple)]/20 text-[var(--color-accent-purple)] text-[11px] font-bold px-3 py-1 rounded-full border border-[var(--color-accent-purple)]/30 shadow-[0_0_10px_rgba(161,140,209,0.3)]">{{ $hostAlerts->count() }} new</span>
                    @endif
                </div>
                
                @forelse ($hostAlerts as $booking)
                <div class="px-6 py-5 border-b border-white/5 hover:bg-black/5 dark:bg-white/5 transition-colors group">
                    <div class="flex items-start justify-between gap-6">
                        <div class="flex-1">
                            <p class="font-bold text-[15px] text-white leading-snug">
                                <span class="text-[var(--color-accent-purple)]">{{ $booking->renter?->name }}</span> requested to rent
                                <span class="text-[var(--color-accent-cyan)]">{{ $booking->listing?->title }}</span>
                            </p>
                            <div class="text-[12px] text-[var(--color-text-secondary)] mt-3 flex items-center gap-4 font-medium">
                                <span class="flex items-center gap-1.5">📅 {{ $booking->start_date->format('d M') }} — {{ $booking->end_date->format('d M Y') }}</span>
                                <span class="w-1.5 h-1.5 rounded-full bg-black/10 dark:bg-white/10"></span>
                                <span class="text-white font-bold">Rs {{ number_format($booking->total_amount) }}</span>
                            </div>
                        </div>
                        <a href="{{ route('dashboard') }}" class="pr-btn pr-btn-outline px-5 py-2 text-[12px] no-underline shrink-0">
                            Manage →
                        </a>
                    </div>
                </div>
                @empty
                <div class="py-12 text-center">
                    <div class="text-5xl mb-4 opacity-30 pr-float">📮</div>
                    <p class="text-[15px] text-[var(--color-text-muted)] font-medium">No pending hosting requests.</p>
                </div>
                @endforelse
            </div>

            {{-- ===== OPEN REPORTS ===== --}}
            <div class="pr-glass rounded-3xl overflow-hidden pr-fade-up pr-delay-3 border border-black/10 dark:border-white/10 shadow-[0_20px_50px_rgba(0,0,0,0.5)]">
                <div class="px-6 py-5 border-b border-black/10 dark:border-white/10 bg-black/5 dark:bg-white/5 flex items-center gap-4">
                    <span class="text-2xl">🚩</span>
                    <h3 class="text-[16px] font-bold text-white tracking-wide">My Open Reports</h3>
                </div>
                
                @forelse ($myOpenReports as $report)
                <div class="px-6 py-5 border-b border-white/5 hover:bg-black/5 dark:bg-white/5 transition-colors group">
                    <div class="flex items-center justify-between">
                        <p class="font-bold text-[15px] text-white group-hover:text-red-400 transition-colors">{{ $report->subject }}</p>
                        <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider border bg-amber-500/20 text-amber-400 border-amber-500/30 shadow-[0_0_10px_rgba(245,158,11,0.2)]">
                            {{ ucfirst(str_replace('_', ' ', $report->status)) }}
                        </span>
                    </div>
                </div>
                @empty
                <div class="py-12 text-center">
                    <div class="text-5xl mb-4 opacity-30 pr-float">🟢</div>
                    <p class="text-[15px] text-[var(--color-text-muted)] font-medium">No open reports.</p>
                </div>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>
