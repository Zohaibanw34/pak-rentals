<div class="relative min-h-[calc(100vh-80px)] py-12 px-4 sm:px-6 lg:px-8 flex items-start justify-center z-10">

    <div class="relative w-full max-w-4xl z-10 space-y-6 pr-fade-up">

        {{-- ===== STATUS Banner ===== --}}
        @php
            $statusConfig = [
                'approved' => ['bg-emerald-500/10 border-emerald-500/30 text-emerald-400', '✓ Approved — changes will keep this listing live.'],
                'pending'  => ['bg-amber-500/10 border-amber-500/30 text-amber-400', '⏳ Pending review — changes will be reviewed again.'],
                'rejected' => ['bg-red-500/10 border-red-500/30 text-red-400', '✗ Rejected — saving will re-submit for review.'],
                'draft'    => ['bg-black/5 dark:bg-white/5 border-black/10 dark:border-white/10 text-white/60', '📝 Draft — not yet visible to renters.'],
                'inactive' => ['bg-black/5 dark:bg-white/5 border-black/10 dark:border-white/10 text-white/60', '⏸ Inactive — hidden from browse.'],
            ];
            [$statusClass, $statusMsg] = $statusConfig[$listing->status] ?? ['bg-black/5 dark:bg-white/5 border-black/10 dark:border-white/10 text-white/60', $listing->status];
        @endphp
        <div class="px-5 py-3 rounded-2xl border text-[13px] font-semibold {{ $statusClass }}">
            {{ $statusMsg }}
        </div>

        {{-- ===== MAIN WIZARD CARD ===== --}}
        <div class="pr-glass rounded-3xl overflow-hidden shadow-[0_20px_50px_rgba(0,0,0,0.8)] border-[var(--color-border-glow)]">

            {{-- Progress Header --}}
            <div class="relative px-8 pt-10 pb-8 border-b border-black/10 dark:border-white/10 bg-black/5 dark:bg-white/5">
                <h1 class="text-3xl font-bold text-center text-white mb-10 drop-shadow-lg">
                    Edit <span class="pr-gradient-text">Listing</span>
                </h1>

                <div class="relative max-w-2xl mx-auto">
                    <div class="absolute top-1/2 left-0 w-full h-1 bg-black/10 dark:bg-white/10 -translate-y-1/2 rounded-full"></div>
                    <div class="absolute top-1/2 left-0 h-1 bg-gradient-to-r from-[var(--color-accent-cyan)] to-[var(--color-accent-purple)] -translate-y-1/2 rounded-full transition-all duration-500 shadow-[0_0_15px_rgba(0,242,254,0.6)]"
                         style="width: {{ ($step - 1) * 50 }}%;"></div>

                    <div class="relative flex justify-between">
                        @foreach([1 => 'Category', 2 => 'Details', 3 => 'Pricing'] as $n => $label)
                        <div class="flex flex-col items-center">
                            <div class="w-12 h-12 rounded-full flex items-center justify-center font-bold text-lg transition-all duration-300
                                {{ $step >= $n
                                    ? 'bg-gradient-to-br from-[var(--color-accent-cyan)] to-[var(--color-accent-blue)] text-white shadow-[0_0_20px_rgba(0,242,254,0.5)]'
                                    : 'bg-[var(--color-bg-surface)] text-[var(--color-text-muted)] border-2 border-black/10 dark:border-white/10' }}">
                                {{ $n }}
                            </div>
                            <span class="mt-3 text-[11px] font-bold uppercase tracking-widest
                                {{ $step >= $n ? 'text-[var(--color-accent-cyan)]' : 'text-[var(--color-text-muted)]' }}">
                                {{ $label }}
                            </span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Form Body --}}
            <div class="relative px-6 sm:px-10 py-10 min-h-[450px]">

                {{-- ===== STEP 1: CATEGORY ===== --}}
                @if ($step === 1)
                @php $catIcons = ['properties'=>'🏠','vehicles'=>'🏎️','shadi-wear'=>'👗','electronics'=>'💻','tools'=>'🔧']; @endphp
                <div class="pr-fade-up">
                    <div class="text-center mb-10">
                        <h2 class="text-2xl font-bold text-white mb-2">Category</h2>
                        <p class="text-[var(--color-text-secondary)] text-[14px]">Change the category if needed.</p>
                    </div>

                    @if(!$categoryId)
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-4 max-w-4xl mx-auto">
                        @foreach($categories as $cat)
                        <button wire:click="$set('categoryId', {{ $cat->id }})" type="button"
                                class="flex flex-col items-center justify-center h-40 group pr-glass border-black/10 dark:border-white/10 hover:border-[var(--color-accent-cyan)] hover:bg-black/10 dark:bg-white/10 transition-all rounded-2xl relative overflow-hidden">
                            <div class="absolute inset-0 bg-[var(--color-accent-cyan)]/10 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                            <span class="text-4xl mb-4 pr-float z-10">{{ $catIcons[$cat->slug] ?? '📦' }}</span>
                            <span class="text-[13px] font-bold text-white tracking-wide group-hover:text-[var(--color-accent-cyan)] transition-colors z-10">{{ $cat->name }}</span>
                        </button>
                        @endforeach
                    </div>
                    @error('categoryId') <p class="text-red-400 text-center mt-6 text-[13px] font-bold">{{ $message }}</p> @enderror
                    @else
                    <div class="max-w-xl mx-auto">
                        <div class="pr-glass p-6 flex items-center justify-between mb-8 rounded-2xl border-[var(--color-accent-cyan)] shadow-[0_0_20px_rgba(0,242,254,0.1)]">
                            <div class="flex items-center gap-5">
                                <span class="text-4xl">{{ $catIcons[$categories->firstWhere('id', $categoryId)?->slug ?? ''] ?? '📦' }}</span>
                                <div>
                                    <p class="text-[11px] text-[var(--color-accent-cyan)] uppercase tracking-widest font-bold mb-1">Selected Category</p>
                                    <p class="text-[20px] font-bold text-white">{{ $categories->firstWhere('id', $categoryId)?->name }}</p>
                                </div>
                            </div>
                            <button wire:click="$set('categoryId', null)" class="pr-btn pr-btn-outline text-[12px] py-2 px-4">Change</button>
                        </div>

                        @if(count($subCategories))
                        <div class="bg-black/5 dark:bg-white/5 p-6 rounded-2xl border border-black/10 dark:border-white/10">
                            <label class="pr-label text-white">Sub-category <span class="text-[var(--color-text-muted)] normal-case font-normal">(Optional)</span></label>
                            <select wire:model="subCategoryId" class="pr-input h-14 text-[15px] bg-[var(--color-bg-base)]">
                                <option value="">— Select a specific type —</option>
                                @foreach ($subCategories as $sub)
                                    <option value="{{ $sub->id }}">{{ $sub->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        @endif
                    </div>
                    @endif
                </div>

                {{-- ===== STEP 2: DETAILS ===== --}}
                @elseif ($step === 2)
                @php $selectedSlug = $categories->firstWhere('id', $categoryId)?->slug; @endphp
                <div class="pr-fade-up max-w-3xl mx-auto space-y-6">

                    <div class="bg-black/5 dark:bg-white/5 p-6 rounded-2xl border border-black/10 dark:border-white/10">
                        <label class="pr-label text-white">Listing Title <span class="text-[var(--color-accent-cyan)]">*</span></label>
                        <input wire:model="title" type="text" class="pr-input py-4 text-[16px]" placeholder="e.g. Stunning 3-Bedroom Villa in Bahawalpur">
                        @error('title') <p class="text-red-400 text-[12px] mt-2 font-semibold">{{ $message }}</p> @enderror
                    </div>

                    <div class="bg-black/5 dark:bg-white/5 p-6 rounded-2xl border border-black/10 dark:border-white/10">
                        <label class="pr-label text-white">Description <span class="text-[var(--color-accent-cyan)]">*</span></label>
                        <textarea wire:model="description" rows="4" class="pr-input py-4 text-[15px] resize-y min-h-[120px]" placeholder="Describe features, condition, rules..."></textarea>
                        @error('description') <p class="text-red-400 text-[12px] mt-2 font-semibold">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="bg-black/5 dark:bg-white/5 p-6 rounded-2xl border border-black/10 dark:border-white/10">
                            <label class="pr-label text-white">City <span class="text-[var(--color-accent-cyan)]">*</span></label>
                            <input wire:model="locationCity" type="text" class="pr-input py-3" placeholder="Bahawalpur">
                            @error('locationCity') <p class="text-red-400 text-[12px] mt-2 font-semibold">{{ $message }}</p> @enderror
                        </div>
                        <div class="bg-black/5 dark:bg-white/5 p-6 rounded-2xl border border-black/10 dark:border-white/10">
                            <label class="pr-label text-white">Tehsil <span class="text-[var(--color-text-muted)] normal-case font-normal">(Optional)</span></label>
                            <input wire:model="locationTehsil" type="text" class="pr-input py-3" placeholder="Hasilpur">
                        </div>
                    </div>

                    {{-- Dynamic meta fields --}}
                    @if (in_array($selectedSlug, ['properties','vehicles','shadi-wear']))
                    <div class="pr-glass p-6 rounded-2xl border-[var(--color-accent-purple)]/50">
                        @if ($selectedSlug === 'properties')
                            <label class="pr-label text-white">Bedrooms <span class="text-[var(--color-accent-cyan)]">*</span></label>
                            <input wire:model="bedrooms" type="number" min="1" class="pr-input py-3 max-w-xs" placeholder="3">
                            @error('bedrooms') <p class="text-red-400 text-[12px] mt-2 font-semibold">{{ $message }}</p> @enderror
                        @elseif ($selectedSlug === 'vehicles')
                            <label class="pr-label text-white">Vehicle Model <span class="text-[var(--color-accent-cyan)]">*</span></label>
                            <input wire:model="vehicleModel" type="text" class="pr-input py-3" placeholder="e.g. Honda Civic RS 2024">
                            @error('vehicleModel') <p class="text-red-400 text-[12px] mt-2 font-semibold">{{ $message }}</p> @enderror
                        @elseif ($selectedSlug === 'shadi-wear')
                            <label class="pr-label text-white">Wear Size <span class="text-[var(--color-accent-cyan)]">*</span></label>
                            <input wire:model="wearSize" type="text" class="pr-input py-3 max-w-xs" placeholder="e.g. Medium / 40">
                            @error('wearSize') <p class="text-red-400 text-[12px] mt-2 font-semibold">{{ $message }}</p> @enderror
                        @endif
                    </div>
                    @endif

                    {{-- Existing Images --}}
                    @if(count($existingImages) > 0)
                    <div class="bg-black/5 dark:bg-white/5 p-6 rounded-2xl border border-black/10 dark:border-white/10">
                        <label class="pr-label text-white mb-4 block">Current Photos
                            <span class="text-[var(--color-text-muted)] normal-case font-normal ml-1">(click × to remove)</span>
                        </label>
                        <div class="flex flex-wrap gap-4">
                            @foreach($existingImages as $i => $path)
                            @php $removed = in_array($i, $removedIndexes); @endphp
                            <div class="relative group rounded-xl overflow-hidden border-2 transition-all
                                {{ $removed ? 'border-red-500/60 opacity-40' : 'border-black/10 dark:border-white/10 hover:border-white/30' }}">
                                <img src="{{ Storage::disk('public')->url($path) }}" class="w-24 h-24 object-cover">
                                @if(!$removed)
                                <button wire:click="removeExistingImage({{ $i }})" type="button"
                                        class="absolute top-1 right-1 w-6 h-6 rounded-full bg-red-500 text-white text-[11px] font-bold flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity shadow-lg hover:bg-red-400">
                                    ×
                                </button>
                                @else
                                <button wire:click="restoreExistingImage({{ $i }})" type="button"
                                        class="absolute inset-0 flex items-center justify-center bg-black/60 text-white text-[11px] font-bold">
                                    Undo
                                </button>
                                @endif
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    {{-- New Image Upload --}}
                    <div class="bg-black/5 dark:bg-white/5 p-6 rounded-2xl border border-black/10 dark:border-white/10">
                        <label class="pr-label flex justify-between items-end mb-4">
                            <span class="text-white">Add More Photos</span>
                            <span class="text-[11px] text-[var(--color-accent-cyan)] bg-[var(--color-accent-cyan)]/10 px-2 py-1 rounded">Max 5 new</span>
                        </label>
                        <div class="relative group border-2 border-dashed border-white/20 hover:border-[var(--color-accent-cyan)] hover:bg-[var(--color-accent-cyan)]/5 transition-all rounded-2xl p-8 text-center cursor-pointer bg-[var(--color-bg-base)]/50">
                            <input wire:model="newImages" type="file" multiple accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                            <div wire:loading wire:target="newImages" class="absolute inset-0 bg-[var(--color-bg-surface)]/90 backdrop-blur-md z-20 flex flex-col items-center justify-center rounded-2xl">
                                <span class="text-3xl mb-3 animate-spin">⚙️</span>
                                <span class="font-bold pr-gradient-text">Processing...</span>
                            </div>
                            <div class="text-3xl mb-2 text-[var(--color-accent-cyan)] group-hover:scale-110 transition-transform">📸</div>
                            <p class="text-[14px] font-bold text-white group-hover:text-[var(--color-accent-cyan)] transition-colors">Drag & drop or click</p>
                            <p class="text-[12px] text-[var(--color-text-muted)] mt-1">JPG, PNG — max 5MB each</p>
                        </div>
                        @error('newImages.*') <p class="text-red-400 text-[12px] mt-2 font-semibold">{{ $message }}</p> @enderror

                        @if($newImages)
                        <div class="flex flex-wrap gap-4 mt-5">
                            @foreach($newImages as $img)
                            <div class="rounded-xl overflow-hidden border border-black/10 dark:border-white/10 shadow-lg">
                                <img src="{{ $img->temporaryUrl() }}" class="w-24 h-24 object-cover">
                            </div>
                            @endforeach
                        </div>
                        @endif
                    </div>
                </div>

                {{-- ===== STEP 3: PRICING ===== --}}
                @else
                <div class="pr-fade-up max-w-5xl mx-auto grid grid-cols-1 lg:grid-cols-5 gap-10">
                    <div class="lg:col-span-3 space-y-6">
                        <div class="bg-black/5 dark:bg-white/5 p-6 rounded-2xl border border-black/10 dark:border-white/10">
                            <label class="pr-label text-white">Price Per Day (PKR) <span class="text-[var(--color-accent-cyan)]">*</span></label>
                            <div class="relative">
                                <span class="absolute left-5 top-1/2 -translate-y-1/2 text-[var(--color-text-muted)] font-bold text-lg">Rs</span>
                                <input wire:model.live="pricePerDay" type="number" class="pr-input py-4 pl-14 text-2xl font-bold text-[var(--color-accent-cyan)] placeholder:text-white/20" placeholder="0">
                            </div>
                            @error('pricePerDay') <p class="text-red-400 text-[12px] mt-2 font-semibold">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div class="bg-black/5 dark:bg-white/5 p-6 rounded-2xl border border-black/10 dark:border-white/10">
                                <label class="pr-label text-white">Weekly Price <span class="text-[var(--color-text-muted)] normal-case font-normal">(Optional)</span></label>
                                <div class="relative">
                                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-[var(--color-text-muted)] font-bold">Rs</span>
                                    <input wire:model.live="pricePerWeek" type="number" class="pr-input py-3 pl-12 text-lg placeholder:text-white/20" placeholder="0">
                                </div>
                            </div>
                            <div class="bg-black/5 dark:bg-white/5 p-6 rounded-2xl border border-black/10 dark:border-white/10">
                                <label class="pr-label text-white">Monthly Price <span class="text-[var(--color-text-muted)] normal-case font-normal">(Optional)</span></label>
                                <div class="relative">
                                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-[var(--color-text-muted)] font-bold">Rs</span>
                                    <input wire:model.live="pricePerMonth" type="number" class="pr-input py-3 pl-12 text-lg placeholder:text-white/20" placeholder="0">
                                </div>
                            </div>
                        </div>

                        <div class="bg-black/5 dark:bg-white/5 p-6 rounded-2xl border border-black/10 dark:border-white/10">
                            <label class="pr-label text-white">Security Deposit <span class="text-[var(--color-text-muted)] normal-case font-normal">(Optional)</span></label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-[var(--color-text-muted)] font-bold">Rs</span>
                                <input wire:model.live="securityDeposit" type="number" class="pr-input py-3 pl-12 text-lg placeholder:text-white/20" placeholder="0">
                            </div>
                        </div>
                    </div>

                    {{-- Live Preview --}}
                    <div class="lg:col-span-2">
                        <div class="pr-glass p-8 sticky top-24 rounded-3xl border border-[var(--color-border-glow)] shadow-[0_20px_50px_rgba(0,0,0,0.8)] overflow-hidden">
                            <div class="absolute top-0 right-0 w-32 h-32 bg-[var(--color-accent-purple)]/20 rounded-full blur-[40px] -z-10 translate-x-1/2 -translate-y-1/2"></div>
                            <h3 class="text-[12px] font-bold uppercase tracking-widest text-[var(--color-accent-cyan)] mb-6 border-b border-black/10 dark:border-white/10 pb-4">Live Preview</h3>
                            <div class="space-y-4">
                                <div class="flex justify-between items-center">
                                    <span class="text-[var(--color-text-secondary)] font-medium text-[14px]">Daily Rate</span>
                                    <span class="font-bold text-2xl pr-gradient-text">Rs {{ $pricePerDay ? number_format((float)$pricePerDay) : '0' }}</span>
                                </div>
                                @if($pricePerWeek)
                                <div class="flex justify-between items-center">
                                    <span class="text-[var(--color-text-secondary)] font-medium text-[14px]">Weekly Rate</span>
                                    <span class="font-bold text-[16px] text-white">Rs {{ number_format((float)$pricePerWeek) }}</span>
                                </div>
                                @endif
                                @if($pricePerMonth)
                                <div class="flex justify-between items-center">
                                    <span class="text-[var(--color-text-secondary)] font-medium text-[14px]">Monthly Rate</span>
                                    <span class="font-bold text-[16px] text-white">Rs {{ number_format((float)$pricePerMonth) }}</span>
                                </div>
                                @endif
                                @if($securityDeposit)
                                <div class="pt-4 mt-4 border-t border-black/10 dark:border-white/10 flex justify-between items-center">
                                    <span class="text-[var(--color-text-muted)] font-medium text-[13px]">Security Deposit</span>
                                    <span class="font-bold text-[15px] text-[var(--color-accent-pink)]">Rs {{ number_format((float)$securityDeposit) }}</span>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            {{-- Footer Navigation --}}
            <div class="px-6 sm:px-10 py-6 bg-black/5 dark:bg-white/5 border-t border-black/10 dark:border-white/10 flex items-center justify-between rounded-b-3xl">
                <button wire:click="previousStep" type="button"
                        class="pr-btn pr-btn-outline px-6 py-2.5 group {{ $step === 1 ? 'opacity-0 pointer-events-none' : '' }}">
                    <span class="mr-2 group-hover:-translate-x-1 transition-transform">←</span> Back
                </button>

                @if ($step < 3)
                <button wire:click="nextStep" type="button"
                        class="pr-btn pr-btn-primary px-10 py-3 text-[16px] group shadow-[0_8px_25px_rgba(0,114,255,0.4)]"
                        {{ $step === 1 && !$categoryId ? 'disabled style=opacity:0.5;cursor:not-allowed' : '' }}>
                    Continue <span class="ml-2 group-hover:translate-x-1 transition-transform">→</span>
                </button>
                @else
                <button wire:click="save" type="button"
                        wire:loading.attr="disabled"
                        class="pr-btn px-10 py-3 text-[16px] bg-gradient-to-r from-emerald-400 to-emerald-600 text-white font-bold rounded-xl shadow-[0_10px_30px_rgba(16,185,129,0.4)] hover:shadow-[0_15px_40px_rgba(16,185,129,0.6)] hover:-translate-y-1 transition-all disabled:opacity-50">
                    <span wire:loading.remove>💾 Save Changes</span>
                    <span wire:loading class="flex items-center gap-2">
                        <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                        </svg>
                        Saving...
                    </span>
                </button>
                @endif
            </div>
        </div>

        {{-- ===== DELETE ZONE ===== --}}
        <div class="pr-glass rounded-3xl border border-red-500/20 shadow-[0_10px_30px_rgba(239,68,68,0.06)] overflow-hidden"
             x-data="{ open: false }">
            <div class="px-6 md:px-8 py-5 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-red-500/15 border border-red-500/25 flex items-center justify-center text-base">🗑️</div>
                    <div>
                        <p class="text-[14px] font-bold text-red-400">Delete Listing</p>
                        <p class="text-[12px] text-[var(--color-text-muted)]">Permanently remove this listing and all its data</p>
                    </div>
                </div>
                <button @click="open = true" type="button"
                        class="pr-btn px-5 py-2 bg-red-500/10 text-red-400 border border-red-500/20 hover:bg-red-500/20 hover:border-red-400 transition-all text-[13px] font-bold">
                    Delete
                </button>
            </div>

            {{-- Inline confirmation --}}
            <div x-show="open" x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 -translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 class="px-6 md:px-8 pb-6 border-t border-red-500/15 pt-5 bg-red-500/5">
                <p class="text-[14px] text-white font-semibold mb-1">Are you absolutely sure?</p>
                <p class="text-[13px] text-[var(--color-text-muted)] mb-5">
                    This will permanently delete <span class="text-white font-semibold">{{ $listing->title }}</span> along with all bookings, reviews, and availability data. This cannot be undone.
                </p>
                <div class="flex items-center gap-3">
                    <button wire:click="deleteListing" type="button"
                            wire:loading.attr="disabled"
                            class="pr-btn px-6 py-2.5 bg-red-500/20 text-red-400 border border-red-500/30 hover:bg-red-500 hover:text-white transition-all font-bold disabled:opacity-50">
                        <span wire:loading.remove wire:target="deleteListing">Yes, Delete Permanently</span>
                        <span wire:loading wire:target="deleteListing">Deleting...</span>
                    </button>
                    <button @click="open = false" type="button"
                            class="pr-btn pr-btn-outline px-6 py-2.5">
                        Cancel
                    </button>
                </div>
            </div>
        </div>

    </div>
</div>
