<div class="relative min-h-[calc(100vh-80px)] py-12 px-4 sm:px-6 lg:px-8 flex items-center justify-center z-10">
    
    <!-- Main Glass Container -->
    <div class="relative w-full max-w-4xl pr-glass rounded-3xl z-10 overflow-hidden shadow-[0_20px_50px_rgba(0,0,0,0.8)] border-[var(--color-border-glow)] pr-fade-up">
        
        <!-- ===== HEADER (PROGRESS BAR) ===== -->
        <div class="relative px-8 pt-10 pb-8 border-b border-black/10 dark:border-white/10 bg-black/5 dark:bg-white/5">
            <h1 class="text-3xl font-bold text-center text-white mb-10 drop-shadow-lg">List Your <span class="pr-gradient-text">Item</span></h1>
            
            <div class="relative max-w-2xl mx-auto">
                <!-- Background Bar -->
                <div class="absolute top-1/2 left-0 w-full h-1 bg-black/10 dark:bg-white/10 -translate-y-1/2 rounded-full"></div>
                <!-- Active Bar -->
                <div class="absolute top-1/2 left-0 h-1 bg-gradient-to-r from-[var(--color-accent-cyan)] to-[var(--color-accent-purple)] -translate-y-1/2 rounded-full transition-all duration-500 shadow-[0_0_15px_rgba(0,242,254,0.6)]" style="width: {{ ($step - 1) * 50 }}%;"></div>

                <div class="relative flex justify-between">
                    <!-- Step 1 -->
                    <div class="flex flex-col items-center">
                        <div class="w-12 h-12 rounded-full flex items-center justify-center font-bold text-lg transition-all duration-300 {{ $step >= 1 ? 'bg-gradient-to-br from-[var(--color-accent-cyan)] to-[var(--color-accent-blue)] text-white shadow-[0_0_20px_rgba(0,242,254,0.5)] border-none' : 'bg-[var(--color-bg-surface)] text-[var(--color-text-muted)] border-2 border-black/10 dark:border-white/10' }}">
                            1
                        </div>
                        <span class="mt-3 text-[11px] font-bold uppercase tracking-widest {{ $step >= 1 ? 'text-[var(--color-accent-cyan)]' : 'text-[var(--color-text-muted)]' }}">Category</span>
                    </div>
                    
                    <!-- Step 2 -->
                    <div class="flex flex-col items-center">
                        <div class="w-12 h-12 rounded-full flex items-center justify-center font-bold text-lg transition-all duration-300 {{ $step >= 2 ? 'bg-gradient-to-br from-[var(--color-accent-cyan)] to-[var(--color-accent-blue)] text-white shadow-[0_0_20px_rgba(0,242,254,0.5)] border-none' : 'bg-[var(--color-bg-surface)] text-[var(--color-text-muted)] border-2 border-black/10 dark:border-white/10' }}">
                            2
                        </div>
                        <span class="mt-3 text-[11px] font-bold uppercase tracking-widest {{ $step >= 2 ? 'text-[var(--color-accent-cyan)]' : 'text-[var(--color-text-muted)]' }}">Details</span>
                    </div>

                    <!-- Step 3 -->
                    <div class="flex flex-col items-center">
                        <div class="w-12 h-12 rounded-full flex items-center justify-center font-bold text-lg transition-all duration-300 {{ $step >= 3 ? 'bg-gradient-to-br from-[var(--color-accent-cyan)] to-[var(--color-accent-blue)] text-white shadow-[0_0_20px_rgba(0,242,254,0.5)] border-none' : 'bg-[var(--color-bg-surface)] text-[var(--color-text-muted)] border-2 border-black/10 dark:border-white/10' }}">
                            3
                        </div>
                        <span class="mt-3 text-[11px] font-bold uppercase tracking-widest {{ $step >= 3 ? 'text-[var(--color-accent-cyan)]' : 'text-[var(--color-text-muted)]' }}">Pricing</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- ===== FORM BODY ===== -->
        <div id="wizard-container" class="relative px-6 sm:px-10 py-10 min-h-[450px] overflow-hidden">
            @if ($step === 1)
            <!-- STEP 1: CATEGORY -->
            <div id="step-1" class="step-content pr-fade-up">
                <div class="text-center mb-10">
                    <h2 class="text-2xl font-bold text-white mb-2">What are you listing?</h2>
                    <p class="text-[var(--color-text-secondary)] text-[14px]">Choose the category that best describes your item.</p>
                </div>

                @php
                    $catIcons = ['properties' => '🏠', 'vehicles' => '🏎️', 'shadi-wear' => '👗', 'electronics' => '💻', 'tools' => '🔧'];
                @endphp

                @if(!$categoryId)
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-4 max-w-4xl mx-auto">
                    @foreach($categories as $cat)
                    <button wire:click="$set('categoryId', {{ $cat->id }})" type="button" 
                            class="flex flex-col items-center justify-center h-40 group pr-glass border-black/10 dark:border-white/10 hover:border-[var(--color-accent-cyan)] hover:bg-black/10 dark:bg-white/10 transition-all rounded-2xl relative overflow-hidden">
                        <div class="absolute inset-0 bg-[var(--color-accent-cyan)]/10 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                        <span class="text-4xl mb-4 pr-float z-10" style="animation-delay: {{ $loop->index * 0.15 }}s">{{ $catIcons[$cat->slug] ?? '📦' }}</span>
                        <span class="text-[13px] font-bold text-white tracking-wide group-hover:text-[var(--color-accent-cyan)] transition-colors z-10">{{ $cat->name }}</span>
                    </button>
                    @endforeach
                </div>
                @error('categoryId') <p class="text-red-400 text-center mt-6 text-[13px] font-bold">{{ $message }}</p> @enderror
                @else
                <div class="max-w-xl mx-auto">
                    <div class="pr-glass p-6 flex items-center justify-between mb-8 rounded-2xl border-[var(--color-accent-cyan)] shadow-[0_0_20px_rgba(0,242,254,0.1)]">
                        <div class="flex items-center gap-5">
                            <span class="text-4xl">{{ $catIcons[$categories->firstWhere('id', $categoryId)->slug ?? ''] ?? '📦' }}</span>
                            <div>
                                <p class="text-[11px] text-[var(--color-accent-cyan)] uppercase tracking-widest font-bold mb-1">Selected Category</p>
                                <p class="text-[20px] font-bold text-white">{{ $categories->firstWhere('id', $categoryId)->name }}</p>
                            </div>
                        </div>
                        <button wire:click="$set('categoryId', null)" class="pr-btn pr-btn-outline text-[12px] py-2 px-4 hover:bg-[var(--color-accent-cyan)]/20 hover:text-[var(--color-accent-cyan)]">
                            Change
                        </button>
                    </div>

                    @if(count($subCategories))
                    <div class="pr-fade-up pr-delay-1 bg-black/5 dark:bg-white/5 p-6 rounded-2xl border border-black/10 dark:border-white/10">
                        <label class="pr-label text-white">Sub-category <span class="text-[var(--color-text-muted)] normal-case font-normal">(Optional)</span></label>
                        <select wire:model="subCategoryId" class="pr-input h-14 text-[15px] bg-[var(--color-bg-base)]">
                            <option value="">— Select a specific type —</option>
                            @foreach ($subCategories as $subCategory)
                                <option value="{{ $subCategory->id }}">{{ $subCategory->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    @endif
                </div>
                @endif
            </div>

            @elseif ($step === 2)
            <!-- STEP 2: DETAILS -->
            @php
                $selectedCategory = $categories->firstWhere('id', $categoryId);
                $selectedSlug = $selectedCategory?->slug;
            @endphp
            <div id="step-2" class="step-content pr-fade-up max-w-3xl mx-auto space-y-6">
                
                <div class="bg-black/5 dark:bg-white/5 p-6 rounded-2xl border border-black/10 dark:border-white/10 hover:border-white/20 transition-colors">
                    <label class="pr-label text-white">Listing Title <span class="text-[var(--color-accent-cyan)]">*</span></label>
                    <input wire:model="title" type="text" class="pr-input py-4 text-[16px]" placeholder="e.g. Stunning 3-Bedroom Villa in Bahawalpur">
                    @error('title') <p class="text-red-400 text-[12px] mt-2 font-semibold">{{ $message }}</p> @enderror
                </div>

                <div class="bg-black/5 dark:bg-white/5 p-6 rounded-2xl border border-black/10 dark:border-white/10 hover:border-white/20 transition-colors">
                    <label class="pr-label text-white">Description <span class="text-[var(--color-accent-cyan)]">*</span></label>
                    <textarea wire:model="description" rows="4" class="pr-input py-4 text-[15px] resize-y min-h-[120px]" placeholder="Describe the amazing features, condition, and rules..."></textarea>
                    @error('description') <p class="text-red-400 text-[12px] mt-2 font-semibold">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-black/5 dark:bg-white/5 p-6 rounded-2xl border border-black/10 dark:border-white/10 hover:border-white/20 transition-colors">
                        <label class="pr-label text-white">City <span class="text-[var(--color-accent-cyan)]">*</span></label>
                        <input wire:model="locationCity" type="text" class="pr-input py-3" placeholder="Bahawalpur">
                        @error('locationCity') <p class="text-red-400 text-[12px] mt-2 font-semibold">{{ $message }}</p> @enderror
                    </div>
                    <div class="bg-black/5 dark:bg-white/5 p-6 rounded-2xl border border-black/10 dark:border-white/10 hover:border-white/20 transition-colors">
                        <label class="pr-label text-white">Tehsil <span class="text-[var(--color-text-muted)] normal-case font-normal">(Optional)</span></label>
                        <input wire:model="locationTehsil" type="text" class="pr-input py-3" placeholder="Hasilpur">
                    </div>
                </div>

                <!-- Dynamic Attributes -->
                @if ($selectedSlug === 'properties' || $selectedSlug === 'vehicles' || $selectedSlug === 'shadi-wear')
                <div class="pr-glass p-6 rounded-2xl border-[var(--color-accent-purple)]/50 pr-fade-up">
                    @if ($selectedSlug === 'properties')
                        <label class="pr-label text-white">Number of Bedrooms <span class="text-[var(--color-accent-cyan)]">*</span></label>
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

                <!-- Images -->
                <div class="bg-black/5 dark:bg-white/5 p-6 rounded-2xl border border-black/10 dark:border-white/10 hover:border-white/20 transition-colors">
                    <label class="pr-label flex justify-between items-end mb-4">
                        <span class="text-white">Upload Photos</span>
                        <span class="text-[11px] text-[var(--color-accent-cyan)] bg-[var(--color-accent-cyan)]/10 px-2 py-1 rounded">Max 5 images</span>
                    </label>
                    <div class="relative group mt-2 border-2 border-dashed border-white/20 hover:border-[var(--color-accent-cyan)] hover:bg-[var(--color-accent-cyan)]/5 transition-all duration-300 rounded-2xl p-10 text-center cursor-pointer bg-[var(--color-bg-base)]/50">
                        <input wire:model="images" type="file" multiple accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                        
                        <div wire:loading wire:target="images" class="absolute inset-0 bg-[var(--color-bg-surface)]/90 backdrop-blur-md z-20 flex flex-col items-center justify-center rounded-2xl">
                            <span class="text-3xl mb-4 animate-spin">⚙️</span>
                            <span class="font-bold pr-gradient-text tracking-wide">Processing images...</span>
                        </div>

                        <div class="w-16 h-16 bg-[var(--color-accent-cyan)]/10 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-all duration-300 shadow-[0_0_15px_rgba(0,242,254,0.15)] text-[var(--color-accent-cyan)] text-2xl">
                            📸
                        </div>
                        <p class="text-[16px] font-bold text-white group-hover:text-[var(--color-accent-cyan)] transition-colors">Drag & drop or click</p>
                        <p class="text-[12px] text-[var(--color-text-muted)] mt-2">Supports JPG, PNG (Max 5MB each)</p>
                    </div>
                    @error('images.*') <p class="text-red-400 text-[12px] mt-2 font-semibold">{{ $message }}</p> @enderror
                    @error('images') <p class="text-red-400 text-[12px] mt-2 font-semibold">{{ $message }}</p> @enderror

                    @if($images)
                    <div class="flex flex-wrap gap-4 mt-6">
                        @foreach($images as $image)
                        <div class="relative group rounded-xl overflow-hidden shadow-[0_8px_20px_rgba(0,0,0,0.6)] border border-black/10 dark:border-white/10">
                            <img src="{{ $image->temporaryUrl() }}" class="w-24 h-24 object-cover group-hover:scale-110 transition-transform duration-500">
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>

            @else
            <!-- STEP 3: PRICING -->
            <div id="step-3" class="step-content pr-fade-up max-w-5xl mx-auto grid grid-cols-1 lg:grid-cols-5 gap-10">
                
                <div class="lg:col-span-3 space-y-6">
                    <div class="bg-black/5 dark:bg-white/5 p-6 rounded-2xl border border-black/10 dark:border-white/10 hover:border-white/20 transition-colors">
                        <label class="pr-label text-white">Price Per Day (PKR) <span class="text-[var(--color-accent-cyan)]">*</span></label>
                        <div class="relative">
                            <span class="absolute left-5 top-1/2 -translate-y-1/2 text-[var(--color-text-muted)] font-bold text-lg">Rs</span>
                            <input wire:model.live="pricePerDay" type="number" class="pr-input py-4 pl-14 text-2xl font-bold text-[var(--color-accent-cyan)] placeholder:text-white/20" placeholder="0">
                        </div>
                        @error('pricePerDay') <p class="text-red-400 text-[12px] mt-2 font-semibold">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div class="bg-black/5 dark:bg-white/5 p-6 rounded-2xl border border-black/10 dark:border-white/10 hover:border-white/20 transition-colors">
                            <label class="pr-label text-white">Weekly Price <span class="text-[var(--color-text-muted)] normal-case font-normal">(Optional)</span></label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-[var(--color-text-muted)] font-bold">Rs</span>
                                <input wire:model.live="pricePerWeek" type="number" class="pr-input py-3 pl-12 text-lg placeholder:text-white/20" placeholder="0">
                            </div>
                        </div>
                        <div class="bg-black/5 dark:bg-white/5 p-6 rounded-2xl border border-black/10 dark:border-white/10 hover:border-white/20 transition-colors">
                            <label class="pr-label text-white">Monthly Price <span class="text-[var(--color-text-muted)] normal-case font-normal">(Optional)</span></label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-[var(--color-text-muted)] font-bold">Rs</span>
                                <input wire:model.live="pricePerMonth" type="number" class="pr-input py-3 pl-12 text-lg placeholder:text-white/20" placeholder="0">
                            </div>
                        </div>
                    </div>

                    <div class="bg-black/5 dark:bg-white/5 p-6 rounded-2xl border border-black/10 dark:border-white/10 hover:border-white/20 transition-colors">
                        <label class="pr-label text-white">Security Deposit <span class="text-[var(--color-text-muted)] normal-case font-normal">(Optional)</span></label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-[var(--color-text-muted)] font-bold">Rs</span>
                            <input wire:model.live="securityDeposit" type="number" class="pr-input py-3 pl-12 text-lg placeholder:text-white/20" placeholder="0">
                        </div>
                        <p class="text-[11px] text-[var(--color-text-muted)] mt-2">Refundable deposit held in case of damages.</p>
                    </div>
                </div>

                <!-- Live Preview Receipt -->
                <div class="lg:col-span-2">
                    <div class="pr-glass p-8 sticky top-24 rounded-3xl border border-[var(--color-border-glow)] shadow-[0_20px_50px_rgba(0,0,0,0.8)] overflow-hidden">
                        <div class="absolute top-0 right-0 w-32 h-32 bg-[var(--color-accent-purple)]/20 rounded-full blur-[40px] -z-10 translate-x-1/2 -translate-y-1/2"></div>
                        
                        <h3 class="text-[12px] font-bold uppercase tracking-widest text-[var(--color-accent-cyan)] mb-6 border-b border-black/10 dark:border-white/10 pb-4">Live Preview</h3>
                        
                        <div class="space-y-4">
                            <div class="flex justify-between items-center">
                                <span class="text-[var(--color-text-secondary)] font-medium text-[14px]">Daily Rate</span>
                                <span class="font-bold text-2xl pr-gradient-text drop-shadow-[0_0_10px_rgba(0,242,254,0.3)]">Rs {{ $pricePerDay ? number_format((float)$pricePerDay) : '0' }}</span>
                            </div>
                            
                            @if($pricePerWeek)
                            <div class="flex justify-between items-center pr-fade-up">
                                <span class="text-[var(--color-text-secondary)] font-medium text-[14px]">Weekly Rate</span>
                                <span class="font-bold text-[16px] text-white">Rs {{ number_format((float)$pricePerWeek) }}</span>
                            </div>
                            @endif
                            
                            @if($pricePerMonth)
                            <div class="flex justify-between items-center pr-fade-up pr-delay-1">
                                <span class="text-[var(--color-text-secondary)] font-medium text-[14px]">Monthly Rate</span>
                                <span class="font-bold text-[16px] text-white">Rs {{ number_format((float)$pricePerMonth) }}</span>
                            </div>
                            @endif

                            @if($securityDeposit)
                            <div class="pt-4 mt-4 border-t border-black/10 dark:border-white/10 flex justify-between items-center pr-fade-up pr-delay-2">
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

        <!-- ===== FOOTER NAVIGATION ===== -->
        <div class="px-6 sm:px-10 py-6 bg-black/5 dark:bg-white/5 backdrop-blur-xl border-t border-black/10 dark:border-white/10 flex items-center justify-between z-20 relative rounded-b-3xl">
            <button wire:click="previousStep" type="button" 
                    class="pr-btn pr-btn-outline px-6 py-2.5 group {{ $step === 1 ? 'opacity-0 pointer-events-none' : '' }}">
                <span class="mr-2 group-hover:-translate-x-1 transition-transform">←</span> Back
            </button>

            @if ($step < 3)
            <button wire:click="nextStep" type="button" class="pr-btn pr-btn-primary px-10 py-3 text-[16px] group shadow-[0_8px_25px_rgba(0,114,255,0.4)]" {{ $step === 1 && !$categoryId ? 'disabled style=opacity:0.5;cursor:not-allowed' : '' }}>
                Continue <span class="ml-2 group-hover:translate-x-1 transition-transform">→</span>
            </button>
            @else
            <button wire:click="submit" type="button" class="pr-btn px-10 py-3 text-[16px] bg-gradient-to-r from-emerald-400 to-emerald-600 text-white font-bold rounded-xl shadow-[0_10px_30px_rgba(16,185,129,0.4)] hover:shadow-[0_15px_40px_rgba(16,185,129,0.6)] hover:-translate-y-1 transition-all">
                ✨ Publish Listing
            </button>
            @endif
        </div>

    </div>
</div>
