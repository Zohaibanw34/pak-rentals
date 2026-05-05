<x-app-layout>
    {{-- ===== SUCCESS OVERLAY ===== --}}
    <div x-data="{ show: false, redirecting: false }"
         @handover-finalized.window="show = true"
         x-show="show"
         x-cloak
         style="display:none;"
         class="fixed inset-0 z-[999] flex items-center justify-center">

        {{-- Blurred backdrop --}}
        <div class="absolute inset-0 bg-black/70 backdrop-blur-xl"
             x-transition:enter="transition ease-out duration-500"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"></div>

        {{-- Glass panel --}}
        <div class="relative z-10 text-center px-12 py-16 max-w-md w-full mx-4
                    bg-black/5 dark:bg-white/5 border border-black/10 dark:border-white/10 backdrop-blur-2xl rounded-3xl shadow-2xl"
             x-transition:enter="transition ease-out duration-500"
             x-transition:enter-start="opacity-0 scale-90 translate-y-8"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0">

            {{-- Outer glow ring --}}
            <div class="absolute inset-0 rounded-3xl pointer-events-none"
                 style="box-shadow: 0 0 80px rgba(16,185,129,0.25), inset 0 0 40px rgba(16,185,129,0.05);"></div>

            {{-- Checkmark --}}
            <div class="relative mx-auto mb-8 w-28 h-28">
                {{-- Pulse rings --}}
                <div class="absolute inset-0 rounded-full bg-emerald-500/20 animate-ping"></div>
                <div class="absolute inset-2 rounded-full bg-emerald-500/15 animate-ping" style="animation-delay: 0.3s;"></div>
                {{-- Circle --}}
                <div class="relative w-28 h-28 rounded-full bg-emerald-500/20 border-2 border-emerald-500/60 flex items-center justify-center"
                     style="box-shadow: 0 0 40px rgba(16,185,129,0.5), 0 0 80px rgba(16,185,129,0.2);">
                    <svg class="w-14 h-14 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              class="handover-check"
                              d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
            </div>

            {{-- Text --}}
            <h2 class="text-3xl font-black tracking-tighter text-white uppercase mb-3">
                Handover <span class="text-emerald-400">Complete!</span>
            </h2>
            <p class="text-gray-400 text-sm leading-relaxed mb-2">
                The rental has been officially closed. All proofs are timestamped and secured.
            </p>
            <p class="text-xs text-gray-600 mb-10">
                Booking #{{ $booking->id }} · {{ $booking->listing->title }}
            </p>

            {{-- Encrypted badge --}}
            <div class="flex items-center justify-center gap-2 text-xs text-emerald-500/70 mb-8">
                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
                </svg>
                Secured with blockchain-style timestamps
            </div>

            {{-- CTA --}}
            <a href="{{ route('dashboard') }}"
               class="block w-full py-3.5 bg-gradient-to-r from-emerald-600 to-cyan-600 hover:from-emerald-500 hover:to-cyan-500
                      text-white font-black rounded-xl transition-all shadow-lg shadow-emerald-500/20 text-sm uppercase tracking-wider no-underline">
                Back to Dashboard →
            </a>
        </div>
    </div>

    {{-- ===== PAGE ===== --}}
    <div class="max-w-5xl mx-auto py-10 px-4 relative z-10">

        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-white transition-colors mb-8 no-underline">
            ← Back to Dashboard
        </a>

        <div class="bg-black/5 dark:bg-white/5 border border-black/10 dark:border-white/10 backdrop-blur-2xl rounded-3xl shadow-2xl overflow-hidden">

            {{-- Header --}}
            <div class="text-center px-8 pt-10 pb-8 border-b border-black/10 dark:border-white/10 relative">
                <div class="absolute inset-0 opacity-[0.025]"
                     style="background-image: linear-gradient(rgba(255,255,255,0.5) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.5) 1px, transparent 1px); background-size: 28px 28px;"></div>
                <div class="relative z-10">
                    <div class="inline-flex items-center gap-2 text-[11px] font-bold uppercase tracking-widest text-gray-500 mb-4">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse inline-block"></span>
                        Booking #{{ $booking->id }} · {{ $booking->listing->location_city }}
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse inline-block"></span>
                    </div>
                    <h2 class="text-3xl font-black tracking-tighter text-white uppercase italic mb-2">
                        <span class="text-cyan-400">Security</span> Handover Protocol
                    </h2>
                    <p class="text-gray-400 text-sm">Upload timestamped photos to protect your rental agreement.</p>
                    <div class="flex flex-wrap items-center justify-center gap-4 mt-5 text-xs text-gray-500">
                        <span class="flex items-center gap-1.5">
                            📦 <span class="text-white font-semibold">{{ $booking->listing->title }}</span>
                        </span>
                        <span class="text-white/20">·</span>
                        <span>📅 {{ $booking->start_date->format('d M Y') }} → {{ $booking->end_date->format('d M Y') }}</span>
                        <span class="text-white/20">·</span>
                        @php $bc = ['active'=>'text-blue-400','completed'=>'text-emerald-400'][$booking->status] ?? 'text-gray-400'; @endphp
                        <span class="{{ $bc }} font-bold uppercase">{{ $booking->status }}</span>
                    </div>
                </div>
            </div>

            @if(session('success'))
            <div class="mx-8 mt-6 border-l-4 border-cyan-500 bg-cyan-500/10 px-5 py-3 rounded-xl flex items-center gap-3">
                <svg class="w-4 h-4 text-emerald-400 animate-pulse shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                <span class="text-white text-sm font-medium">{{ session('success') }}</span>
            </div>
            @endif

            {{-- ===== PICKUP ===== --}}
            <div class="px-8 pt-8 pb-6">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-8 h-8 rounded-full bg-black/10 dark:bg-white/10 border border-white/20 flex items-center justify-center">
                        <span class="text-white font-black text-xs">01</span>
                    </div>
                    <h3 class="text-lg font-bold text-white tracking-tight">Pickup Proof</h3>
                    <div class="flex-1 h-px bg-gradient-to-r from-white/10 to-transparent"></div>
                    <span class="text-xs text-gray-500 uppercase tracking-widest">{{ $booking->start_date->format('d M Y') }}</span>
                </div>
                <div class="grid md:grid-cols-2 gap-6 relative">
                    <div class="hidden md:block absolute left-1/2 top-0 bottom-0 w-px bg-gradient-to-b from-transparent via-white/20 to-transparent pointer-events-none"></div>
                    <livewire:bookings.handover-proof-form :booking="$booking" type="pickup" role-side="host"   :key="'pickup-host-'.$booking->id" />
                    <livewire:bookings.handover-proof-form :booking="$booking" type="pickup" role-side="renter" :key="'pickup-renter-'.$booking->id" />
                </div>
            </div>

            <div class="mx-8 h-px bg-gradient-to-r from-transparent via-white/10 to-transparent"></div>

            {{-- ===== RETURN ===== --}}
            <div class="px-8 pt-6 pb-8">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-8 h-8 rounded-full bg-black/10 dark:bg-white/10 border border-white/20 flex items-center justify-center">
                        <span class="text-white font-black text-xs">02</span>
                    </div>
                    <h3 class="text-lg font-bold text-white tracking-tight">Return Proof</h3>
                    <div class="flex-1 h-px bg-gradient-to-r from-white/10 to-transparent"></div>
                    <span class="text-xs text-gray-500 uppercase tracking-widest">{{ $booking->end_date->format('d M Y') }}</span>
                </div>
                <div class="grid md:grid-cols-2 gap-6 relative">
                    <div class="hidden md:block absolute left-1/2 top-0 bottom-0 w-px bg-gradient-to-b from-transparent via-white/20 to-transparent pointer-events-none"></div>
                    <livewire:bookings.handover-proof-form :booking="$booking" type="return" role-side="host"   :key="'return-host-'.$booking->id" />
                    <livewire:bookings.handover-proof-form :booking="$booking" type="return" role-side="renter" :key="'return-renter-'.$booking->id" />
                </div>
            </div>

            {{-- ===== FOOTER ===== --}}
            <div class="px-8 py-5 border-t border-black/10 dark:border-white/10 bg-black/20 flex flex-col md:flex-row items-center justify-between gap-4">
                <div class="flex items-center gap-2 text-xs text-gray-500 italic">
                    <svg class="w-4 h-4 text-emerald-500 animate-pulse shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    Encrypted with blockchain-style timestamps
                </div>

                {{-- Finalize button (Livewire component) --}}
                <livewire:bookings.finalize-handover :booking="$booking" :key="'finalize-'.$booking->id" />
            </div>

        </div>
    </div>
</x-app-layout>
