<x-app-layout>
    <div class="max-w-[1500px] mx-auto min-h-[calc(100vh-80px)] relative z-10 py-6 px-4">
        <div class="flex flex-col md:flex-row h-full gap-6">
            
            @include('admin.partials.sidebar')

            <!-- Admin Main -->
            <div class="flex-1">
                
                <div class="flex items-center justify-between mb-8 pr-fade-up">
                    <div>
                        <h2 class="text-[28px] font-bold text-white mb-1 flex items-center gap-3">
                            <span class="text-red-400 drop-shadow-[0_0_10px_rgba(239,68,68,0.5)]">🚩</span> Reports & Disputes
                        </h2>
                        <div class="text-[14px] text-[var(--color-text-secondary)] font-medium">Manage user disputes, fraud alerts, and platform issues.</div>
                    </div>
                </div>

                @if (session('success'))
                <div class="pr-glass border-emerald-400 border-l-4 px-5 py-4 rounded-xl mb-8 flex items-center gap-3 pr-fade-up">
                    <div class="w-8 h-8 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center">✓</div>
                    <div class="font-medium text-white">{{ session('success') }}</div>
                </div>
                @endif

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Left: Open Reports -->
                    <div class="lg:col-span-2 space-y-6 pr-fade-up pr-delay-1">
                        <h3 class="text-[18px] font-bold text-white flex items-center gap-2 mb-4">
                            Action Required 
                            <span class="bg-red-500/20 text-red-400 text-[12px] px-2 py-0.5 rounded-full">{{ $openReports->total() }}</span>
                        </h3>
                        
                        @forelse ($openReports as $report)
                            <div class="pr-glass rounded-2xl p-6 border border-red-500/10 hover:border-red-500/30 transition-all flex flex-col gap-4 group">
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <h4 class="text-[16px] font-bold text-white mb-1 group-hover:text-red-400 transition-colors">{{ $report->subject }}</h4>
                                        <div class="flex flex-wrap items-center gap-2 text-[12px] text-[var(--color-text-secondary)] mb-3">
                                            <span class="bg-black/10 dark:bg-white/10 px-2 py-0.5 rounded text-white uppercase tracking-wider font-bold">{{ str_replace('_', ' ', $report->type) }}</span>
                                            <span>·</span>
                                            <span class="text-white">Reporter: {{ $report->reporter?->name }}</span>
                                            @if($report->status === 'under_review')
                                                <span>·</span>
                                                <span class="text-amber-400 flex items-center gap-1">⚡ Under Review</span>
                                            @endif
                                        </div>
                                    </div>
                                    <span class="text-3xl opacity-20 group-hover:opacity-100 transition-opacity drop-shadow-[0_0_10px_rgba(239,68,68,0.5)]">🚩</span>
                                </div>
                                
                                <p class="text-[14px] text-[var(--color-text-secondary)] leading-relaxed bg-black/20 p-4 rounded-xl border border-white/5">
                                    {{ $report->description }}
                                </p>
                                
                                <div class="mt-2 pt-4 border-t border-black/10 dark:border-white/10">
                                    <form method="POST" action="{{ route('admin.reports.status', $report) }}" class="flex flex-col md:flex-row gap-3">
                                        @csrf
                                        <div class="flex-1">
                                            <input type="text" name="admin_note" class="w-full bg-black/5 dark:bg-white/5 border border-black/10 dark:border-white/10 text-white rounded-xl px-4 py-2.5 text-[13px] focus:outline-none focus:border-[var(--color-accent-cyan)] transition-colors placeholder:text-white/20" placeholder="Admin note (internal only)...">
                                        </div>
                                        <select name="status" class="bg-black/5 dark:bg-white/5 border border-black/10 dark:border-white/10 text-white rounded-xl px-4 py-2.5 text-[13px] focus:outline-none focus:border-[var(--color-accent-cyan)] transition-colors" required>
                                            <option class="text-black" value="under_review">Under Review</option>
                                            <option class="text-black" value="resolved">Mark Resolved</option>
                                            <option class="text-black" value="rejected">Mark Rejected</option>
                                        </select>
                                        <button type="submit" class="pr-btn pr-btn-primary px-6 py-2.5 text-[13px] shadow-[0_0_15px_rgba(0,114,255,0.3)]">Update</button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="pr-glass rounded-2xl p-10 text-center">
                                <div class="text-5xl mb-4 opacity-50">🎉</div>
                                <p class="text-[var(--color-text-secondary)] font-medium">No open reports! The platform is peaceful.</p>
                            </div>
                        @endforelse

                        <div class="mt-6">
                            {{ $openReports->links() }}
                        </div>
                    </div>

                    <!-- Right: Recently Moderated -->
                    <div class="pr-fade-up pr-delay-2">
                        <div class="pr-glass rounded-3xl p-6 border border-black/10 dark:border-white/10 sticky top-24">
                            <h3 class="text-[16px] font-bold text-white mb-6">Recently Closed</h3>
                            
                            <div class="space-y-4">
                                @forelse ($recentReports as $report)
                                    <div class="p-3 rounded-xl bg-black/5 dark:bg-white/5 border border-white/5">
                                        <div class="flex items-start justify-between gap-3 mb-2">
                                            <p class="text-[13px] font-bold text-white truncate flex-1">{{ $report->subject }}</p>
                                            @if($report->status === 'resolved')
                                                <span class="w-2 h-2 rounded-full bg-emerald-400 shadow-[0_0_5px_rgba(16,185,129,0.8)] mt-1.5 flex-shrink-0"></span>
                                            @else
                                                <span class="w-2 h-2 rounded-full bg-white/30 mt-1.5 flex-shrink-0"></span>
                                            @endif
                                        </div>
                                        <div class="text-[11px] text-[var(--color-text-secondary)] flex justify-between">
                                            <span>{{ $report->reporter?->name }}</span>
                                            <span class="{{ $report->status === 'resolved' ? 'text-emerald-400' : 'text-white/50' }} font-semibold uppercase tracking-wide">{{ $report->status }}</span>
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-[13px] text-[var(--color-text-muted)] text-center py-4">No recent history.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
