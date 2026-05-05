<div class="pr-glass rounded-3xl border border-red-500/20 shadow-[0_10px_40px_rgba(239,68,68,0.08)] overflow-hidden pr-fade-up pr-delay-6">
    {{-- Section Header --}}
    <div class="px-6 md:px-8 py-5 border-b border-red-500/15 bg-red-500/5 flex items-center gap-4">
        <div class="w-9 h-9 rounded-xl bg-red-500/15 border border-red-500/25 flex items-center justify-center text-lg shadow-[0_0_12px_rgba(239,68,68,0.15)]">🗑️</div>
        <div>
            <h3 class="text-[16px] font-bold text-red-400">Delete Account</h3>
            <p class="text-[12px] text-[var(--color-text-muted)] font-medium">Permanently remove your account and all data</p>
        </div>
    </div>

    <div class="px-6 md:px-8 py-8">
        <p class="text-[14px] text-[var(--color-text-secondary)] leading-relaxed mb-6 max-w-xl">
            Once your account is deleted, all resources and data will be permanently removed. This action cannot be undone — please download any data you wish to keep before proceeding.
        </p>

        <button wire:click="confirmUserDeletion" wire:loading.attr="disabled"
                class="pr-btn px-8 bg-red-500/10 text-red-400 border border-red-500/25 hover:bg-red-500/20 hover:border-red-400 hover:shadow-[0_0_20px_rgba(239,68,68,0.2)] transition-all disabled:opacity-50">
            Delete My Account
        </button>

        {{-- Confirmation Modal --}}
        <x-dialog-modal wire:model.live="confirmingUserDeletion">
            <x-slot name="title">
                <span class="text-red-400 font-bold">Delete Account</span>
            </x-slot>
            <x-slot name="content">
                <p class="text-[14px] text-[var(--color-text-secondary)] mb-5">
                    Are you sure? This is permanent and cannot be undone. Enter your password to confirm.
                </p>
                <div x-data="{}" x-on:confirming-delete-user.window="setTimeout(() => $refs.password.focus(), 250)">
                    <input type="password" class="pr-input h-12 max-w-sm border-red-500/30 focus:border-red-400"
                           autocomplete="current-password"
                           placeholder="Your password"
                           x-ref="password"
                           wire:model="password"
                           wire:keydown.enter="deleteUser">
                    @error('password') <p class="text-[12px] text-red-400 font-medium mt-1.5">{{ $message }}</p> @enderror
                </div>
            </x-slot>
            <x-slot name="footer">
                <button wire:click="$toggle('confirmingUserDeletion')" wire:loading.attr="disabled"
                        class="pr-btn pr-btn-outline px-6 mr-3">
                    Cancel
                </button>
                <button wire:click="deleteUser" wire:loading.attr="disabled"
                        class="pr-btn px-8 bg-red-500/20 text-red-400 border border-red-500/30 hover:bg-red-500 hover:text-white transition-all disabled:opacity-50">
                    Yes, Delete Account
                </button>
            </x-slot>
        </x-dialog-modal>
    </div>
</div>
