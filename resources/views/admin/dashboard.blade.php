<x-app-layout>
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const isDark = document.documentElement.classList.contains('dark');
    const gridColor  = isDark ? 'rgba(255,255,255,0.06)' : 'rgba(0,0,0,0.06)';
    const labelColor = isDark ? 'rgba(255,255,255,0.4)'  : 'rgba(15,23,42,0.45)';

    // ── Revenue Trend ──────────────────────────────────────────
    const revLabels   = @json($revenueTrend->pluck('label'));
    const revData     = @json($revenueTrend->pluck('revenue'));
    const bookingData = @json($revenueTrend->pluck('bookings'));

    new Chart(document.getElementById('revenueChart'), {
        type: 'bar',
        data: {
            labels: revLabels,
            datasets: [
                {
                    label: 'Revenue (Rs)',
                    data: revData,
                    backgroundColor: 'rgba(14,165,233,0.25)',
                    borderColor: '#0ea5e9',
                    borderWidth: 2,
                    borderRadius: 8,
                    borderSkipped: false,
                    yAxisID: 'y',
                },
                {
                    label: 'Bookings',
                    data: bookingData,
                    type: 'line',
                    borderColor: '#a855f7',
                    backgroundColor: 'rgba(168,85,247,0.1)',
                    borderWidth: 2,
                    pointBackgroundColor: '#a855f7',
                    pointRadius: 4,
                    tension: 0.4,
                    fill: true,
                    yAxisID: 'y1',
                }
            ]
        },
        options: {
            responsive: true,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: { labels: { color: labelColor, font: { size: 12, weight: '600' } } },
                tooltip: {
                    callbacks: {
                        label: ctx => ctx.datasetIndex === 0
                            ? ' Rs ' + Number(ctx.raw).toLocaleString()
                            : ' ' + ctx.raw + ' bookings'
                    }
                }
            },
            scales: {
                x: { grid: { color: gridColor }, ticks: { color: labelColor } },
                y: {
                    grid: { color: gridColor }, ticks: { color: labelColor },
                    position: 'left',
                    ticks: { callback: v => 'Rs ' + (v >= 1000 ? (v/1000).toFixed(0)+'k' : v), color: labelColor }
                },
                y1: {
                    grid: { drawOnChartArea: false },
                    position: 'right',
                    ticks: { color: '#a855f7', stepSize: 1 }
                }
            }
        }
    });

    // ── Category Donut ─────────────────────────────────────────
    const catLabels = @json($topCategories->pluck('name'));
    const catCounts = @json($topCategories->pluck('listings_count'));

    new Chart(document.getElementById('categoryChart'), {
        type: 'doughnut',
        data: {
            labels: catLabels,
            datasets: [{
                data: catCounts,
                backgroundColor: ['#00f2fe','#a855f7','#ec4899','#10b981','#f59e0b'],
                borderColor: isDark ? '#0a0f1e' : '#ffffff',
                borderWidth: 3,
                hoverOffset: 8,
            }]
        },
        options: {
            responsive: false,
            cutout: '68%',
            plugins: {
                legend: { display: false },
                tooltip: { callbacks: { label: ctx => ' ' + ctx.label + ': ' + ctx.raw } }
            }
        }
    });

    // ── Booking Status ─────────────────────────────────────────
    const statusData = @json($bookingStatuses);
    const statusLabels = Object.keys(statusData);
    const statusCounts = Object.values(statusData);
    const statusColors = {
        pending: '#f59e0b', approved: '#10b981', active: '#3b82f6',
        completed: '#0ea5e9', cancelled: '#6b7280', rejected: '#ef4444'
    };

    new Chart(document.getElementById('bookingStatusChart'), {
        type: 'bar',
        data: {
            labels: statusLabels.map(s => s.charAt(0).toUpperCase() + s.slice(1)),
            datasets: [{
                label: 'Bookings',
                data: statusCounts,
                backgroundColor: statusLabels.map(s => (statusColors[s] || '#6b7280') + '40'),
                borderColor: statusLabels.map(s => statusColors[s] || '#6b7280'),
                borderWidth: 2,
                borderRadius: 8,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { color: gridColor }, ticks: { color: labelColor } },
                y: { grid: { color: gridColor }, ticks: { color: labelColor, stepSize: 1 } }
            }
        }
    });
});
</script>
@endpush
    <div class="max-w-[1500px] mx-auto min-h-[calc(100vh-80px)] relative z-10 py-6 px-4">
        <div class="flex flex-col md:flex-row h-full gap-6">
            
            @include('admin.partials.sidebar')

            <!-- Admin Main -->
            <div class="flex-1">
                
                <div class="flex items-center justify-between mb-8 pr-fade-up">
                    <div>
                        <h2 class="text-[28px] font-bold text-white mb-1">Platform Analytics</h2>
                        <div class="text-[14px] text-[var(--color-text-secondary)] font-medium">{{ now()->format('F Y') }} Overview</div>
                    </div>
                </div>

                <!-- Stats Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10 pr-fade-up pr-delay-1">
                    <div class="pr-glass rounded-2xl p-6 border-t border-t-[var(--color-accent-cyan)] shadow-[0_0_15px_rgba(0,242,254,0.1)] relative overflow-hidden group">
                        <div class="absolute -right-4 -bottom-4 text-6xl opacity-10 group-hover:scale-110 group-hover:-rotate-12 transition-transform duration-500">💰</div>
                        <div class="text-[13px] text-[var(--color-text-secondary)] font-semibold tracking-wider uppercase mb-2">Total Revenue</div>
                        <div class="text-3xl font-bold text-white mb-2 relative z-10">Rs {{ number_format($paidRevenue) }}</div>
                        <div class="text-[12px] text-[var(--color-accent-cyan)] font-bold relative z-10 drop-shadow-[0_0_5px_rgba(0,242,254,0.5)]">
                            {{ $revenueGrowth >= 0 ? '+' : '' }}{{ $revenueGrowth }}% vs last month
                        </div>
                    </div>
                    <div class="pr-glass rounded-2xl p-6 border-t border-t-[var(--color-accent-purple)] shadow-[0_0_15px_rgba(161,140,209,0.1)] relative overflow-hidden group">
                        <div class="absolute -right-4 -bottom-4 text-6xl opacity-10 group-hover:scale-110 group-hover:-rotate-12 transition-transform duration-500">👥</div>
                        <div class="text-[13px] text-[var(--color-text-secondary)] font-semibold tracking-wider uppercase mb-2">Active Users</div>
                        <div class="text-3xl font-bold text-white mb-2 relative z-10">{{ number_format($verifiedUsers) }}</div>
                        <div class="text-[12px] text-[var(--color-accent-purple)] font-bold relative z-10 drop-shadow-[0_0_5px_rgba(161,140,209,0.5)]">
                            +{{ number_format($newUsersThisMonth) }} new this month
                        </div>
                    </div>
                    <div class="pr-glass rounded-2xl p-6 border-t border-t-emerald-400 shadow-[0_0_15px_rgba(16,185,129,0.1)] relative overflow-hidden group">
                        <div class="absolute -right-4 -bottom-4 text-6xl opacity-10 group-hover:scale-110 group-hover:-rotate-12 transition-transform duration-500">📅</div>
                        <div class="text-[13px] text-[var(--color-text-secondary)] font-semibold tracking-wider uppercase mb-2">Total Bookings</div>
                        <div class="text-3xl font-bold text-white mb-2 relative z-10">{{ number_format($totalBookings) }}</div>
                        <div class="text-[12px] text-emerald-400 font-bold relative z-10 drop-shadow-[0_0_5px_rgba(16,185,129,0.5)]">Growing steadily</div>
                    </div>
                    <div class="pr-glass rounded-2xl p-6 border-t border-t-[var(--color-accent-pink)] shadow-[0_0_15px_rgba(251,194,235,0.1)] relative overflow-hidden group">
                        <div class="absolute -right-4 -bottom-4 text-6xl opacity-10 group-hover:scale-110 group-hover:-rotate-12 transition-transform duration-500">📋</div>
                        <div class="text-[13px] text-[var(--color-text-secondary)] font-semibold tracking-wider uppercase mb-2">Pending Listings</div>
                        <div class="text-3xl font-bold text-white mb-2 relative z-10">{{ number_format($pendingListings) }}</div>
                        <div class="text-[12px] text-[var(--color-accent-pink)] font-bold relative z-10 drop-shadow-[0_0_5px_rgba(251,194,235,0.5)]">Requires moderation</div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 pr-fade-up pr-delay-2">
                    <!-- Revenue Trend Chart -->
                    <div class="pr-glass rounded-3xl p-8 border border-black/10 dark:border-white/10">
                        <h3 class="text-[18px] font-bold text-white mb-6 flex items-center gap-2">
                            <span class="text-[var(--color-accent-cyan)]">📈</span> Revenue — Last 6 Months
                        </h3>
                        <canvas id="revenueChart" height="180"></canvas>
                    </div>

                    <!-- Categories Chart -->
                    <div class="pr-glass rounded-3xl p-8 border border-black/10 dark:border-white/10">
                        <h3 class="text-[18px] font-bold text-white mb-6 flex items-center gap-2">
                            <span class="text-[var(--color-accent-purple)]">🍩</span> Listings by Category
                        </h3>
                        <div class="flex items-center gap-8">
                            <canvas id="categoryChart" width="160" height="160" style="flex-shrink:0;"></canvas>
                            <div class="space-y-3 flex-1">
                                @php
                                    $chartColors = ['#00f2fe','#a855f7','#ec4899','#10b981','#f59e0b'];
                                @endphp
                                @foreach($topCategories as $i => $cat)
                                <div class="flex items-center justify-between gap-3">
                                    <div class="flex items-center gap-2">
                                        <div class="w-3 h-3 rounded-full flex-shrink-0" style="background:{{ $chartColors[$i % 5] }}"></div>
                                        <span class="text-[13px] text-[var(--color-text-secondary)] font-medium">{{ $cat->name }}</span>
                                    </div>
                                    <span class="text-[13px] font-bold text-white">{{ $cat->listings_count }}</span>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Booking Status Breakdown -->
                    <div class="pr-glass rounded-3xl p-8 border border-black/10 dark:border-white/10">
                        <h3 class="text-[18px] font-bold text-white mb-6 flex items-center gap-2">
                            <span class="text-emerald-400">📊</span> Booking Status Breakdown
                        </h3>
                        <canvas id="bookingStatusChart" height="180"></canvas>
                    </div>

                    <!-- Quick Actions -->
                    <div class="pr-glass rounded-3xl p-8 border border-black/10 dark:border-white/10">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-[18px] font-bold text-white flex items-center gap-2">
                                <span class="text-[var(--color-accent-pink)]">⚡</span> Quick Actions
                            </h3>
                        </div>
                        <div class="space-y-4">
                            <a href="{{ route('admin.listings') }}" class="flex items-center justify-between p-4 rounded-2xl bg-black/5 dark:bg-white/5 border border-white/5 hover:border-[var(--color-accent-pink)] hover:bg-black/10 dark:bg-white/10 transition-all group no-underline">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-xl bg-[var(--color-accent-pink)]/10 text-[var(--color-accent-pink)] border border-[var(--color-accent-pink)]/20 flex items-center justify-center text-xl">📋</div>
                                    <div>
                                        <div class="text-[15px] font-bold text-white group-hover:text-[var(--color-accent-pink)] transition-colors mb-1">Review Pending Listings</div>
                                        <div class="text-[12px] font-medium text-[var(--color-text-muted)]">{{ $pendingListings }} listings need approval</div>
                                    </div>
                                </div>
                                <div class="text-[var(--color-text-muted)] group-hover:text-[var(--color-accent-pink)] group-hover:translate-x-1 transition-all">→</div>
                            </a>
                            <a href="{{ route('admin.payouts') }}" class="flex items-center justify-between p-4 rounded-2xl bg-black/5 dark:bg-white/5 border border-white/5 hover:border-amber-400 hover:bg-black/10 dark:bg-white/10 transition-all group no-underline">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-xl bg-amber-500/10 text-amber-400 border border-amber-500/20 flex items-center justify-center text-xl">💸</div>
                                    <div>
                                        <div class="text-[15px] font-bold text-white group-hover:text-amber-400 transition-colors mb-1">Confirm Pending Payments</div>
                                        <div class="text-[12px] font-medium text-[var(--color-text-muted)]">Review and approve payment records</div>
                                    </div>
                                </div>
                                <div class="text-[var(--color-text-muted)] group-hover:text-amber-400 group-hover:translate-x-1 transition-all">→</div>
                            </a>
                            <a href="{{ route('admin.reports') }}" class="flex items-center justify-between p-4 rounded-2xl bg-black/5 dark:bg-white/5 border border-white/5 hover:border-red-400 hover:bg-black/10 dark:bg-white/10 transition-all group no-underline">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-xl bg-red-500/10 text-red-400 border border-red-500/20 flex items-center justify-center text-xl">🚩</div>
                                    <div>
                                        <div class="text-[15px] font-bold text-white group-hover:text-red-400 transition-colors mb-1">Review Open Reports</div>
                                        <div class="text-[12px] font-medium text-[var(--color-text-muted)]">Manage user disputes and reports</div>
                                    </div>
                                </div>
                                <div class="text-[var(--color-text-muted)] group-hover:text-red-400 group-hover:translate-x-1 transition-all">→</div>
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
