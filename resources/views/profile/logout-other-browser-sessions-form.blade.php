<div class="pr-glass rounded-3xl border border-black/10 dark:border-white/10 shadow-[0_10px_40px_rgba(0,0,0,0.3)] overflow-hidden pr-fade-up pr-delay-5">
    {{-- Section Header --}}
    <div class="px-6 md:px-8 py-5 border-b border-black/10 dark:border-white/10 bg-black/5 dark:bg-white/5 flex items-center gap-4">
        <div class="w-9 h-9 rounded-xl bg-blue-500/15 border border-blue-500/25 flex items-center justify-center text-lg shadow-[0_0_12px_rgba(59,130,246,0.15)]">💻</div>
        <div>
            <h3 class="text-[16px] font-bold text-white">Browser Sessions</h3>
            <p class="text-[12px] text-[var(--color-text-muted)] font-medium">Manage and log out active sessions on other devices</p>
        </div>
    </div>

    <div class="px-6 md:px-8 py-8">
        <p class="text-[14px] text-[var(--color-text-secondary)] leading-relaxed mb-6 max-w-xl">
            If you feel your account has been compromised, log out all other sessions and update your password.
        </p>

        @if (count($this->sessions) > 0)
        <div class="space-y-3 mb-8">
            @foreach ($this->sessions as $session)
            <div class="flex items-center gap-4 p-4 rounded-2xl bg-black/5 dark:bg-white/5 border border-white/5 hover:bg-white/8 transition-all">
                <div class="w-10 h-10 rounded-xl bg-black/10 dark:bg-white/10 flex items-center justify-center text-xl shrink-0">
                    {{ $session->agent->isDesktop() ? '🖥️' : '📱' }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-[14px] font-semibold text-white truncate">
                        {{ $session->agent->platform() ?: 'Unknown' }} — {{ $session->agent->browser() ?: 'Unknown' }}
                    </p>
                    <p class="text-[12px] text-[var(--color-text-muted)] font-medium mt-0.5">
                        {{ $session->ip_address }}
                        @if ($session->is_current_device)
                            · <span class="text-emerald-400 font-semibold">This device</span>
                        @else
                            · Last active {{ $session->last_active }}
                        @endif
                    </p>
                </div>
                @if ($session->is_current_device)
                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 shrink-0">Current</span>
                @endif
            </div>
            @endforeach
        </div>
        @endif

        <button wire:click="confirmLogout" wire:loading.attr="disabled"
                class="pr-btn pr-btn-outline px-8 border-blue-500/30 text-blue-400 hover:bg-blue-500/10 hover:border-blue-400 transition-all disabled:opacity-50">
            Log Out Other Sessions
        </button>

        {{-- Confirmation Modal --}}
        <x-dialog-modal wire:model.live="confirmingLogout">
            <x-slot name="title">
                <span class="text-white font-bold">Log Out Other Sessions</span>
            </x-slot>
            <x-slot name="content">
                <p class="text-[14px] text-[var(--color-text-secondary)] mb-5">
                    Enter your password to confirm logging out of all other browser sessions.
                </p>
                <div x-data="{}" x-on:confirming-logout-other-browser-sessions.window="setTimeout(() => $refs.password.focus(), 250)">
                    <input type="password" class="pr-input h-12 max-w-sm"
                           autocomplete="current-password"
                           placeholder="Your password"
                           x-ref="password"
                           wire:model="password"
                           wire:keydown.enter="logoutOtherBrowserSessions">
                    @error('password') <p class="text-[12px] text-red-400 font-medium mt-1.5">{{ $message }}</p> @enderror
                </div>
            </x-slot>
            <x-slot name="footer">
                <button wire:click="$toggle('confirmingLogout')" wire:loading.attr="disabled"
                        class="pr-btn pr-btn-outline px-6 mr-3">
                    Cancel
                </button>
                <button wire:click="logoutOtherBrowserSessions" wire:loading.attr="disabled"
                        class="pr-btn pr-btn-primary px-8 disabled:opacity-50">
                    Log Out Sessions
                </button>
            </x-slot>
        </x-dialog-modal>
    </div>
</div>
