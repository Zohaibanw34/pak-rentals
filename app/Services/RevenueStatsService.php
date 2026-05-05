<?php

namespace App\Services;

use App\Models\Booking;
use Illuminate\Support\Carbon;

class RevenueStatsService
{
    public function getStats(): array
    {
        $now = Carbon::now();
        $startOfThisMonth = $now->copy()->startOfMonth();
        $startOfLastMonth = $now->copy()->subMonth()->startOfMonth();
        $endOfLastMonth   = $now->copy()->subMonth()->endOfMonth();

        $paidRevenue = Booking::where('payment_status', 'paid')->sum('total_amount');

        $revenueThisMonth = Booking::where('payment_status', 'paid')
            ->where('created_at', '>=', $startOfThisMonth)
            ->sum('total_amount');

        $revenueLastMonth = Booking::where('payment_status', 'paid')
            ->whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])
            ->sum('total_amount');

        $revenueGrowth = $revenueLastMonth > 0
            ? round((($revenueThisMonth - $revenueLastMonth) / $revenueLastMonth) * 100, 1)
            : ($revenueThisMonth > 0 ? 100 : 0);

        return [
            'paid_revenue'        => $paidRevenue,
            'revenue_this_month'  => $revenueThisMonth,
            'revenue_last_month'  => $revenueLastMonth,
            'revenue_growth'      => $revenueGrowth,
        ];
    }
}
