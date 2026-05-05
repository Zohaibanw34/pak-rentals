@php
    $isHost      = $roleSide === 'host';
    $accentHex   = $isHost ? '#a855f7' : '#06b6d4';   // purple-500 / cyan-500
    $accentLight = $isHost ? '#d8b4fe' : '#67e8f9';   // purple-300 / cyan-300
    $bgAlpha     = $isHost ? 'rgba(168,85,247,0.08)'  : 'rgba(6,182,212,0.08)';
    $borderAlpha = $isHost ? 'rgba(168,85,247,0.35)'  : 'rgba(6,182,212,0.35)';
    $scanColor   = $isHost ? 'rgba(168,85,247,0.25)'  : 'rgba(6,182,212,0.25)';
    $stepNum     = $isHost ? '01' : '02';
    $roleLabel   = $isHost ? 'Host' : 'Renter';
    $roleIcon    = $isHost ? '🏠' : '🧑';
    $isPickup    = $type === 'pickup';
    $typeLabel   = $isPickup ? 'Pickup' : 'Return';
@endphp

<div x-data="{ dragging: false }" class="space-y-4">

    {{-- Panel header --}}
    <div class="flex items-center gap-3">
        <div class="w-8 h-8 rounded-full flex items-center justify-center border"
             style="background: {{ $bgAlpha }}; border-color: {{ $borderAlpha }};">
            <span class="font-bold text-xs" style="color: {{ $accentLight }};">{{ $stepNum }}</span>
        </div>
        <h3 class="text-base font-bold text-white">{{ $roleIcon }} {{ $roleLabel }} {{ $typeLabel }} Proof</h3>
        @if($panelProof)
            <span class="ml-auto flex items-center gap-1 text-[11px] font-bold text-emerald-400 bg-emerald-500/10 border border-emerald-500/30 px-2.5 py-1 rounded-full">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse inline-block"></span>
                Secured
            </span>
        @endif
    </div>

    {{-- ── PROOF ALREADY SUBMITTED FOR THIS PANEL ── --}}
    @if($panelProof)
        <div class="rounded-2xl border p-4 space-y-3"
             style="background: {{ $bgAlpha }}; border-color: {{ $borderAlpha }}; box-shadow: 0 0 20px {{ $accentHex }}20;">
            <p class="text-xs text-gray-400">
                Submitted {{ $panelProof->created_at->format('d M Y · h:i A') }}
                @if($panelProof->uploader) · by {{ $panelProof->uploader->name }} @endif
            </p>
            <div class="flex flex-wrap gap-2">
                @foreach($panelProof->photos as $photo)
                <a href="{{ Storage::disk('public')->url($photo) }}" target="_blank"
                   class="relative group rounded-xl overflow-hidden border"
                   style="border-color: {{ $borderAlpha }};">
                    <img src="{{ Storage::disk('public')->url($photo) }}"
                         class="w-20 h-20 object-cover group-hover:scale-110 transition-transform duration-300">
                </a>
                @endforeach
            </div>
            @if($panelProof->note)
                <p class="text-xs text-gray-400 italic border-l-2 pl-3" style="border-color: {{ $borderAlpha }};">"{{ $panelProof->note }}"</p>
            @endif
        </div>

    {{-- ── UPLOAD FORM (only if current user owns this panel) ── --}}
    @elseif($canSubmitHere)
        <form wire:submit="submit" class="space-y-3">

            {{-- Drop zone --}}
            <div @dragover.prevent="dragging = true"
                 @dragleave.prevent="dragging = false"
                 @drop.prevent="dragging = false"
                 :class="dragging ? 'scale-[0.97]' : ''"
                 class="relative h-52 border-2 border-dashed rounded-2xl flex flex-col items-center justify-center transition-all duration-300 group overflow-hidden cursor-pointer"
                 :style="dragging ? 'border-color: {{ $accentHex }}; background: {{ $bgAlpha }};' : 'border-color: rgba(255,255,255,0.1); background: rgba(0,0,0,0.4);'">

                {{-- Scan line animation on hover --}}
                <div class="absolute inset-0 pointer-events-none overflow-hidden rounded-2xl">
                    <div class="absolute inset-x-0 h-1/3 group-hover:animate-[scan_2s_linear_infinite] -translate-y-full"
                         style="background: linear-gradient(to bottom, {{ $scanColor }}, transparent);"></div>
                </div>

                {{-- Hidden file input --}}
                <input wire:model="photos" type="file" multiple accept="image/*"
                       class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">

                {{-- Upload spinner overlay --}}
                <div wire:loading wire:target="photos"
                     class="absolute inset-0 bg-black/70 backdrop-blur-sm z-20 flex flex-col items-center justify-center gap-2 rounded-2xl">
                    <svg class="w-7 h-7 animate-spin" style="color: {{ $accentHex }}" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"/>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                    </svg>
                    <span class="text-xs font-bold animate-pulse" style="color: {{ $accentHex }};">Encrypting…</span>
                </div>

                {{-- Zone content --}}
                <div class="pointer-events-none text-center px-4">
                    <svg class="w-10 h-10 mx-auto mb-3 text-gray-600 transition-colors duration-300 group-hover:text-[{{ $accentHex }}]"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        @if($isPickup)
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                        @else
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        @endif
                    </svg>
                    <p class="text-xs text-gray-400 uppercase tracking-widest font-bold mb-1"
                       x-text="dragging ? 'Drop to upload' : 'Drag & Drop or'"></p>
                    <span class="text-sm font-bold transition-colors" style="color: {{ $accentLight }};">
                        {{ $isPickup ? 'Browse Files' : 'Take Photo' }}
                    </span>
                </div>
            </div>

            @error('photos')   <p class="text-red-400 text-xs font-semibold">{{ $message }}</p> @enderror
            @error('photos.*') <p class="text-red-400 text-xs font-semibold">{{ $message }}</p> @enderror

            {{-- Previews --}}
            @if($photos)
            <div class="flex flex-wrap gap-2">
                @foreach($photos as $photo)
                <div class="relative rounded-xl overflow-hidden border group" style="border-color: {{ $borderAlpha }};">
                    <img src="{{ $photo->temporaryUrl() }}" class="w-16 h-16 object-cover">
                    <div class="absolute inset-0 flex items-end justify-center pb-1 opacity-0 group-hover:opacity-100 transition-opacity">
                        <span class="text-[9px] font-bold text-emerald-400">✓ Ready</span>
                    </div>
                </div>
                @endforeach
            </div>
            @endif

            {{-- Note --}}
            <textarea wire:model="note" rows="2"
                      class="pr-input py-2.5 text-sm resize-none"
                      placeholder="Note condition at {{ strtolower($typeLabel) }}… (optional)"></textarea>

            {{-- Submit --}}
            <button type="submit"
                    class="w-full py-3 rounded-xl font-black text-sm uppercase tracking-wider text-white transition-all"
                    style="background: linear-gradient(135deg, {{ $accentHex }}, {{ $isHost ? '#7c3aed' : '#0891b2' }}); box-shadow: 0 8px 20px {{ $accentHex }}30;">
                <span wire:loading.remove wire:target="submit">🛡️ Submit {{ $roleLabel }} {{ $typeLabel }} Proof</span>
                <span wire:loading wire:target="submit" class="flex items-center justify-center gap-2">
                    <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"/>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                    </svg>
                    Securing…
                </span>
            </button>
        </form>

    {{-- ── WAITING FOR OTHER PARTY ── --}}
    @else
        <div class="h-52 border-2 border-dashed border-black/10 dark:border-white/10 rounded-2xl flex flex-col items-center justify-center gap-3 bg-black/20">
            <div class="w-10 h-10 rounded-full bg-black/5 dark:bg-white/5 border border-black/10 dark:border-white/10 flex items-center justify-center text-xl">⏳</div>
            <p class="text-sm text-gray-500 font-medium">Awaiting {{ $roleLabel }}'s upload</p>
        </div>
    @endif

</div>
