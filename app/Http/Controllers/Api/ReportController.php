<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|string',
            'subject' => 'required|string|max:255',
            'description' => 'required|string',
            'booking_id' => 'nullable|exists:bookings,id',
            'listing_id' => 'nullable|exists:listings,id',
        ]);

        $report = Report::create([
            'reporter_id' => $request->user()->id,
            'type' => $request->type,
            'subject' => $request->subject,
            'description' => $request->description,
            'booking_id' => $request->booking_id,
            'listing_id' => $request->listing_id,
            'status' => 'open',
        ]);

        return response()->json([
            'data' => $report,
            'message' => 'Report submitted successfully.',
        ]);
    }
}
