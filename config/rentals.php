<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Platform Commission Rate
    |--------------------------------------------------------------------------
    | The fraction of the listing amount charged as platform commission.
    | 0.12 = 12%. Change here to update everywhere at once.
    */
    'commission_rate' => (float) env('RENTALS_COMMISSION_RATE', 0.12),

    /*
    |--------------------------------------------------------------------------
    | Availability Date Range Limit (days)
    |--------------------------------------------------------------------------
    | Maximum number of days a host can set availability for in one request.
    */
    'max_availability_days' => (int) env('RENTALS_MAX_AVAILABILITY_DAYS', 365),

    /*
    |--------------------------------------------------------------------------
    | Minimum Listing Price (PKR per day)
    |--------------------------------------------------------------------------
    */
    'min_price_per_day' => (int) env('RENTALS_MIN_PRICE_PER_DAY', 1),

];
