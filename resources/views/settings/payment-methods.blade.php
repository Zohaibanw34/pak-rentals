<x-app-layout>
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10 relative z-10">
        @php($methods = auth()->user()->bank_details ?? [])
        <div class="pr-glass rounded-3xl p-8">
            <h1 class="text-3xl font-bold text-white mb-2">Payment <span class="pr-gradient-text">Methods</span></h1>
            <p class="text-[var(--color-text-secondary)] mb-8">Store the payout details your backend already supports.</p>
            <form method="POST" action="{{ route('settings.payment-methods.update') }}" class="space-y-5">
                @csrf
                @method('PUT')
                <div class="grid md:grid-cols-2 gap-5">
                    <div><label class="pr-label">Account Title</label><input name="account_title" value="{{ old('account_title', $methods['account_title'] ?? '') }}" class="pr-input w-full"></div>
                    <div><label class="pr-label">Bank Name</label><input name="bank_name" value="{{ old('bank_name', $methods['bank_name'] ?? '') }}" class="pr-input w-full"></div>
                </div>
                <div><label class="pr-label">IBAN</label><input name="iban" value="{{ old('iban', $methods['iban'] ?? '') }}" class="pr-input w-full"></div>
                <div class="grid md:grid-cols-2 gap-5">
                    <div><label class="pr-label">JazzCash</label><input name="jazzcash" value="{{ old('jazzcash', $methods['jazzcash'] ?? '') }}" class="pr-input w-full"></div>
                    <div><label class="pr-label">EasyPaisa</label><input name="easypaisa" value="{{ old('easypaisa', $methods['easypaisa'] ?? '') }}" class="pr-input w-full"></div>
                </div>
                <button type="submit" class="pr-btn pr-btn-primary">Save Payment Methods</button>
            </form>
        </div>
    </div>
</x-app-layout>
