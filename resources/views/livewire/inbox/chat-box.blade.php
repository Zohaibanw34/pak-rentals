<div class="flex-1 flex flex-col h-full bg-black/20"
     x-data="{
         atBottom: true,
         loadingOlder: false,
         scrollToBottom() {
             const el = this.$refs.messages;
             if (el) el.scrollTop = el.scrollHeight;
         },
         preserveScroll() {
             {{-- Save scroll height before Livewire re-renders so we can restore position after load-older --}}
             const el = this.$refs.messages;
             this._prevScrollHeight = el ? el.scrollHeight : 0;
             this._prevScrollTop    = el ? el.scrollTop    : 0;
         },
         restoreScroll() {
             const el = this.$refs.messages;
             if (!el || !this._prevScrollHeight) return;
             const added = el.scrollHeight - this._prevScrollHeight;
             el.scrollTop = this._prevScrollTop + added;
             this.loadingOlder = false;
         },
         onScroll() {
             const el = this.$refs.messages;
             if (!el) return;
             this.atBottom = el.scrollHeight - el.scrollTop - el.clientHeight < 60;
         }
     }"
     x-init="
         $nextTick(() => scrollToBottom());
         Livewire.on('message-sent', () => $nextTick(() => scrollToBottom()));
     "
     wire:poll.5s="$refresh">

    <div class="flex flex-col md:flex-row h-full">

        {{-- ===== SIDEBAR: Thread List ===== --}}
        <div class="w-full md:w-80 border-r border-black/10 dark:border-white/10 flex flex-col bg-black/40 shrink-0">
            <div class="p-5 border-b border-black/10 dark:border-white/10 bg-black/5 dark:bg-white/5">
                <h3 class="text-[12px] font-bold uppercase tracking-widest text-[var(--color-text-muted)]">Conversations</h3>
            </div>

            <div class="flex-1 overflow-y-auto">
                @forelse($threads as $thread)
                @php
                    $isActive = $partnerId === $thread['partner']->id
                        && $listingId === ($thread['listing']->id ?? null);
                    $isUnread = ! $thread['last_message']->read_at
                        && $thread['last_message']->receiver_id === auth()->id();
                @endphp
                <div wire:click="selectThread({{ $thread['partner']->id }}, {{ $thread['listing']->id ?? 'null' }})"
                     class="p-5 border-b border-white/5 cursor-pointer transition-all hover:bg-black/5 dark:bg-white/5 group
                            {{ $isActive ? 'bg-[var(--color-accent-blue)]/10 border-r-2 border-[var(--color-accent-blue)]' : '' }}">
                    <div class="flex items-center gap-4">
                        <div class="relative shrink-0">
                            <div class="w-12 h-12 rounded-full bg-gradient-to-br from-[var(--color-accent-blue)] to-[var(--color-accent-purple)] flex items-center justify-center text-white font-bold shadow-[0_0_15px_rgba(59,130,246,0.3)]">
                                {{ strtoupper(substr($thread['partner']->name, 0, 1)) }}
                            </div>
                            @if($isUnread)
                            <span class="absolute -top-0.5 -right-0.5 w-3.5 h-3.5 rounded-full bg-[var(--color-accent-cyan)] border-2 border-[var(--color-bg-base)] shadow-[0_0_6px_rgba(0,242,254,0.7)]"></span>
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between mb-1">
                                <div class="text-[14px] font-bold text-white truncate group-hover:text-[var(--color-accent-blue)] transition-colors
                                            {{ $isUnread ? 'text-white' : '' }}">
                                    {{ $thread['partner']->name }}
                                </div>
                                <div class="text-[10px] text-[var(--color-text-muted)] shrink-0 ml-2">
                                    {{ $thread['last_message']->created_at->diffForHumans(null, true) }}
                                </div>
                            </div>
                            @if($thread['listing'])
                            <div class="text-[11px] text-[var(--color-accent-cyan)] font-bold truncate mb-1">
                                🏷️ {{ $thread['listing']->title }}
                            </div>
                            @endif
                            <div class="text-[12px] truncate {{ $isUnread ? 'font-bold text-white' : 'text-[var(--color-text-secondary)]' }}">
                                {{ $thread['last_message']->message }}
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="p-10 text-center">
                    <div class="text-4xl mb-3 opacity-20">💬</div>
                    <p class="text-[13px] text-[var(--color-text-muted)]">No conversations yet.</p>
                </div>
                @endforelse
            </div>
        </div>

        {{-- ===== MAIN CHAT AREA ===== --}}
        <div class="flex-1 flex flex-col min-w-0 relative">
            @if($partnerUser)

                {{-- Chat Header --}}
                <div class="p-5 border-b border-black/10 dark:border-white/10 flex items-center justify-between bg-black/5 dark:bg-white/5 shrink-0">
                    <div class="flex items-center gap-3">
                        <div class="w-2 h-2 rounded-full bg-emerald-400 shadow-[0_0_8px_rgba(16,185,129,0.5)]"></div>
                        <span class="text-[15px] font-bold text-white">{{ $partnerUser->name }}</span>
                    </div>
                    @if($listing)
                    <div class="flex items-center gap-3 bg-black/30 px-3 py-1.5 rounded-xl border border-white/5">
                        <span class="text-[11px] text-[var(--color-text-muted)] uppercase font-bold tracking-wider">Listing:</span>
                        <a href="{{ route('listings.show', $listing) }}"
                           class="text-[12px] text-[var(--color-accent-cyan)] font-bold truncate max-w-[200px] no-underline hover:text-white transition-colors">
                            {{ $listing->title }}
                        </a>
                    </div>
                    @endif
                </div>

                {{-- Messages Container --}}
                <div x-ref="messages"
                     @scroll="onScroll()"
                     class="flex-1 overflow-y-auto p-6 space-y-1 bg-[var(--color-bg-base)]">

                    {{-- Load Older Button --}}
                    @if($hasOlderMessages)
                    <div class="flex justify-center pb-4">
                        <button
                            wire:click="loadOlderMessages"
                            wire:loading.attr="disabled"
                            @click="
                                loadingOlder = true;
                                preserveScroll();
                                $nextTick(() => {
                                    Livewire.hook('commit', ({ component, succeed }) => {
                                        succeed(() => $nextTick(() => restoreScroll()));
                                    });
                                })
                            "
                            class="flex items-center gap-2 px-5 py-2 rounded-full bg-black/5 dark:bg-white/5 border border-black/10 dark:border-white/10 text-[12px] font-semibold text-[var(--color-text-secondary)] hover:bg-black/10 dark:bg-white/10 hover:text-white hover:border-white/20 transition-all disabled:opacity-50">
                            <span wire:loading.remove wire:target="loadOlderMessages">
                                ↑ Load older messages
                            </span>
                            <span wire:loading wire:target="loadOlderMessages" class="flex items-center gap-2">
                                <svg class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                </svg>
                                Loading...
                            </span>
                        </button>
                    </div>
                    @endif

                    {{-- Message Bubbles --}}
                    @forelse($messages as $i => $msg)
                    @php
                        $isMine = $msg->sender_id === auth()->id();
                        $prev   = $i > 0 ? $messages[$i - 1] : null;
                        // Show date separator when day changes
                        $showDate = ! $prev || $msg->created_at->toDateString() !== $prev->created_at->toDateString();
                        // Group consecutive messages from same sender (collapse avatar/timestamp)
                        $grouped = $prev && $prev->sender_id === $msg->sender_id
                            && $msg->created_at->diffInMinutes($prev->created_at) < 5;
                    @endphp

                    {{-- Date separator --}}
                    @if($showDate)
                    <div class="flex items-center gap-3 py-4">
                        <div class="flex-1 h-px bg-black/10 dark:bg-white/10"></div>
                        <span class="text-[11px] font-bold text-[var(--color-text-muted)] uppercase tracking-wider px-3">
                            {{ $msg->created_at->isToday() ? 'Today' : ($msg->created_at->isYesterday() ? 'Yesterday' : $msg->created_at->format('d M Y')) }}
                        </span>
                        <div class="flex-1 h-px bg-black/10 dark:bg-white/10"></div>
                    </div>
                    @endif

                    {{-- Bubble --}}
                    <div class="flex {{ $isMine ? 'justify-end' : 'justify-start' }} {{ $grouped ? 'mt-0.5' : 'mt-4' }}">
                        {{-- Partner avatar (only on first in group) --}}
                        @if(! $isMine)
                        <div class="w-8 shrink-0 mr-2 self-end">
                            @if(! $grouped)
                            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-[var(--color-accent-blue)] to-[var(--color-accent-purple)] flex items-center justify-center text-[11px] font-bold text-white shadow-[0_0_8px_rgba(59,130,246,0.3)]">
                                {{ strtoupper(substr($partnerUser->name, 0, 1)) }}
                            </div>
                            @endif
                        </div>
                        @endif

                        <div class="max-w-[72%] flex flex-col {{ $isMine ? 'items-end' : 'items-start' }}">
                            <div class="px-4 py-2.5 text-[14px] leading-relaxed break-words
                                {{ $isMine
                                    ? 'bg-gradient-to-br from-[var(--color-accent-blue)] to-[#0050cc] text-white rounded-2xl rounded-tr-sm shadow-[0_4px_15px_rgba(59,130,246,0.25)]'
                                    : 'bg-black/10 dark:bg-white/10 text-white rounded-2xl rounded-tl-sm border border-black/10 dark:border-white/10' }}">
                                {{ $msg->message }}
                            </div>
                            @if(! $grouped || $loop->last)
                            <div class="text-[10px] text-[var(--color-text-muted)] mt-1 font-medium flex items-center gap-1.5">
                                {{ $msg->created_at->format('h:i A') }}
                                @if($isMine)
                                    @if($msg->read_at)
                                        <span class="text-[var(--color-accent-cyan)]" title="Read">✓✓</span>
                                    @else
                                        <span class="text-white/30" title="Sent">✓</span>
                                    @endif
                                @endif
                            </div>
                            @endif
                        </div>
                    </div>
                    @empty
                    <div class="h-full flex flex-col items-center justify-center opacity-30 py-20">
                        <div class="text-6xl mb-4">💬</div>
                        <p class="text-[15px] font-medium">No messages yet. Start the conversation!</p>
                    </div>
                    @endforelse
                </div>

                {{-- Scroll-to-bottom FAB --}}
                <div x-show="!atBottom"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 translate-y-2"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 translate-y-2"
                     class="absolute bottom-24 right-8 z-20">
                    <button @click="scrollToBottom(); atBottom = true"
                            class="w-10 h-10 rounded-full bg-[var(--color-accent-blue)] text-white flex items-center justify-center shadow-[0_4px_20px_rgba(59,130,246,0.5)] hover:bg-[var(--color-accent-blue)]/80 transition-all">
                        ↓
                    </button>
                </div>

                {{-- Message Input --}}
                <div class="p-5 border-t border-black/10 dark:border-white/10 bg-black/5 dark:bg-white/5 shrink-0">
                    @error('newMessage')
                    <p class="text-[12px] text-red-400 font-medium mb-2">{{ $message }}</p>
                    @enderror
                    <form wire:submit.prevent="sendMessage" class="flex items-end gap-4">
                        <div class="flex-1">
                            <textarea
                                wire:model="newMessage"
                                placeholder="Write your message…"
                                rows="1"
                                class="pr-input w-full min-h-[48px] max-h-32 py-3 px-5 resize-none bg-black/40 leading-relaxed"
                                @keydown.enter.prevent="if (!$event.shiftKey) { $wire.sendMessage(); }"
                                @input="$el.style.height = 'auto'; $el.style.height = Math.min($el.scrollHeight, 128) + 'px'"
                            ></textarea>
                            <p class="text-[10px] text-[var(--color-text-muted)] mt-1 ml-1">Enter to send · Shift+Enter for new line</p>
                        </div>
                        <button type="submit"
                                wire:loading.attr="disabled"
                                class="w-12 h-12 rounded-2xl bg-[var(--color-accent-blue)] text-white flex items-center justify-center hover:bg-[var(--color-accent-blue)]/80 hover:scale-105 transition-all shadow-[0_0_20px_rgba(59,130,246,0.4)] shrink-0 disabled:opacity-50">
                            <span wire:loading.remove>
                                <svg class="w-5 h-5 rotate-90" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                                </svg>
                            </span>
                            <span wire:loading>
                                <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                </svg>
                            </span>
                        </button>
                    </form>
                </div>

            @else
                {{-- Empty state --}}
                <div class="flex-1 flex flex-col items-center justify-center p-10 text-center">
                    <div class="text-8xl mb-8 opacity-20 pr-float">📬</div>
                    <h3 class="text-2xl font-bold text-white mb-2">Select a conversation</h3>
                    <p class="text-[var(--color-text-secondary)] max-w-sm">Pick a thread from the list on the left to view messages and start chatting.</p>
                </div>
            @endif
        </div>
    </div>
</div>
