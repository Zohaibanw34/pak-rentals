<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    /**
     * GET /api/conversations
     */
    public function conversations(Request $request)
    {
        $userId = $request->user()->id;

        $conversations = Message::with(['listing', 'sender', 'receiver'])
            ->where(function ($query) use ($userId) {
                $query->where('sender_id', $userId)
                    ->orWhere('receiver_id', $userId);
            })
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy(function ($msg) use ($userId) {
                $otherId = $msg->sender_id === $userId ? $msg->receiver_id : $msg->sender_id;

                return $msg->listing_id.'-'.$otherId;
            })
            ->map(function ($group) {
                return $group->first();
            })
            ->values();

        return response()->json(['data' => $conversations]);
    }

    /**
     * GET /api/conversations/:listingId/:userId
     */
    public function thread(Request $request, $listingId, $otherUserId)
    {
        $userId = $request->user()->id;

        $messages = Message::where('listing_id', $listingId)
            ->where(function ($q) use ($userId, $otherUserId) {
                $q->where(function ($q2) use ($userId, $otherUserId) {
                    $q2->where('sender_id', $userId)->where('receiver_id', $otherUserId);
                })->orWhere(function ($q2) use ($userId, $otherUserId) {
                    $q2->where('sender_id', $otherUserId)->where('receiver_id', $userId);
                });
            })
            ->with(['sender', 'receiver', 'listing'])
            ->orderBy('created_at', 'asc')
            ->get();

        return response()->json(['data' => $messages]);
    }

    /**
     * POST /api/messages
     */
    public function store(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'listing_id' => 'required|exists:listings,id',
            'message' => 'required|string',
        ]);

        $msg = Message::create([
            'sender_id' => $request->user()->id,
            'receiver_id' => $request->receiver_id,
            'listing_id' => $request->listing_id,
            'message' => $request->message,
        ]);

        return response()->json(['data' => $msg->load(['sender', 'receiver', 'listing'])]);
    }

    /**
     * POST /api/messages/:id/read
     */
    public function markRead(Request $request, $id)
    {
        $msg = Message::where('id', $id)->where('receiver_id', $request->user()->id)->firstOrFail();
        $msg->update(['read_at' => now()]);

        return response()->json(['message' => 'Message marked as read.']);
    }

    /**
     * GET /api/messages/unread-count
     */
    public function unreadCount(Request $request)
    {
        $count = Message::where('receiver_id', $request->user()->id)
            ->whereNull('read_at')
            ->count();

        return response()->json(['count' => $count]);
    }
}
