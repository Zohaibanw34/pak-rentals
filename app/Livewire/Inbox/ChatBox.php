<?php

namespace App\Livewire\Inbox;

use App\Models\Listing;
use App\Models\Message;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class ChatBox extends Component
{
    public ?int $partnerId = null;

    public ?int $listingId = null;

    public string $newMessage = '';

    /** How many messages to show — grows by PAGE_SIZE on each "load older" */
    public int $messageLimit = 30;

    const PAGE_SIZE = 30;

    /** Whether there are older messages beyond the current limit */
    public bool $hasOlderMessages = false;

    public function mount(?int $partner = null, ?int $listing = null): void
    {
        $this->partnerId = $partner;
        $this->listingId = $listing;
    }

    public function selectThread(int $partnerId, ?int $listingId = null): void
    {
        // Reset pagination whenever the user switches threads
        $this->partnerId = $partnerId;
        $this->listingId = $listingId;
        $this->messageLimit = self::PAGE_SIZE;
        $this->hasOlderMessages = false;
    }

    public function loadOlderMessages(): void
    {
        $this->messageLimit += self::PAGE_SIZE;
    }

    public function sendMessage(): void
    {
        $this->validate([
            'newMessage' => ['required', 'string', 'min:1', 'max:2000'],
        ]);

        if (! $this->partnerId) {
            $this->addError('newMessage', 'Select a conversation first.');

            return;
        }

        Message::query()->create([
            'sender_id' => Auth::id(),
            'receiver_id' => $this->partnerId,
            'listing_id' => $this->listingId,
            'message' => trim($this->newMessage),
        ]);

        $this->newMessage = '';

        // Dispatch so the blade can scroll to bottom after a new send
        $this->dispatch('message-sent');
    }

    public function render()
    {
        $userId = Auth::id();

        // ── Threads sidebar ──────────────────────────────────────────────────
        // Use a subquery to get only the latest message per thread instead of
        // pulling every message into PHP memory.
        $latestIds = Message::query()
            ->select(DB::raw('MAX(id) as id'))
            ->where(fn ($q) => $q->where('sender_id', $userId)->orWhere('receiver_id', $userId))
            ->groupBy(DB::raw(
                "CASE WHEN sender_id = {$userId} THEN receiver_id ELSE sender_id END, COALESCE(listing_id, 0)"
            ))
            ->pluck('id');

        $threads = Message::query()
            ->with(['sender', 'receiver'])
            ->whereIn('id', $latestIds)
            ->orderByDesc('created_at')
            ->get()
            ->map(function (Message $message) use ($userId) {
                $otherUserId = $message->sender_id === $userId
                    ? $message->receiver_id
                    : $message->sender_id;

                return [
                    'partner' => User::query()->find($otherUserId),
                    'listing' => $message->listing_id ? Listing::query()->find($message->listing_id) : null,
                    'last_message' => $message,
                ];
            })
            ->filter(fn ($t) => $t['partner'] !== null)
            ->values();

        // ── Active conversation messages (paginated) ─────────────────────────
        $messages = collect();
        $this->hasOlderMessages = false;

        if ($this->partnerId) {
            $baseQuery = Message::query()
                ->where(function ($query) use ($userId) {
                    $query->where(function ($q) use ($userId) {
                        $q->where('sender_id', $userId)
                            ->where('receiver_id', $this->partnerId);
                    })->orWhere(function ($q) use ($userId) {
                        $q->where('sender_id', $this->partnerId)
                            ->where('receiver_id', $userId);
                    });
                })
                ->when($this->listingId, fn ($q) => $q->where('listing_id', $this->listingId))
                ->when(! $this->listingId, fn ($q) => $q->whereNull('listing_id'));

            $totalCount = (clone $baseQuery)->count();
            $this->hasOlderMessages = $totalCount > $this->messageLimit;

            // Fetch the latest N messages, then reverse so oldest is at top
            $messages = (clone $baseQuery)
                ->orderByDesc('created_at')
                ->limit($this->messageLimit)
                ->get()
                ->reverse()
                ->values();

            // Mark unread messages from partner as read
            Message::query()
                ->where('sender_id', $this->partnerId)
                ->where('receiver_id', $userId)
                ->whereNull('read_at')
                ->when($this->listingId, fn ($q) => $q->where('listing_id', $this->listingId))
                ->when(! $this->listingId, fn ($q) => $q->whereNull('listing_id'))
                ->update(['read_at' => now()]);
        }

        $partnerUser = $this->partnerId ? User::find($this->partnerId) : null;
        $listing = $this->listingId ? Listing::find($this->listingId) : null;

        return view('livewire.inbox.chat-box', compact(
            'threads', 'messages', 'partnerUser', 'listing'
        ));
    }
}
