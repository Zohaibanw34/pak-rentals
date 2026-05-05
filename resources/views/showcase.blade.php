<x-app-layout>
    <!-- Particles Background -->
    <div class="pr-particles"></div>
    
    <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 py-20 relative z-10">
        
        <!-- Hero Section -->
        <div class="text-center mb-20 pr-fade-up">
            <x-animated-badge :pulse="true" color="cyan" icon="✨">
                Animation Showcase
            </x-animated-badge>
            
            <h1 class="text-6xl md:text-7xl font-extrabold mt-6 mb-4">
                <x-gradient-text :animated="true">
                    Stunning UI/UX
                </x-gradient-text>
            </h1>
            
            <p class="text-xl text-[var(--color-text-secondary)] max-w-2xl mx-auto">
                Experience the most beautiful and interactive design system for modern web applications
            </p>
        </div>
        
        <!-- Stats Section -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-20">
            <x-stat-card 
                title="Total Users" 
                value="15000" 
                icon="👥" 
                color="cyan"
                trend="12"
                delay="1"
            />
            
            <x-stat-card 
                title="Active Listings" 
                value="3500" 
                icon="🏠" 
                color="purple"
                trend="8"
                delay="2"
            />
            
            <x-stat-card 
                title="Happy Customers" 
                value="9800" 
                icon="⭐" 
                color="pink"
                trend="15"
                delay="3"
            />
        </div>
        
        <!-- Button Showcase -->
        <div class="pr-glass p-10 rounded-3xl mb-20 pr-fade-up pr-delay-2">
            <h2 class="text-3xl font-bold mb-8 text-center">
                <span class="pr-gradient-text">Button Styles</span>
            </h2>
            
            <div class="flex flex-wrap gap-4 justify-center">
                <x-animated-button variant="primary" size="lg" icon="🚀" iconPosition="left">
                    Primary Large
                </x-animated-button>
                
                <x-animated-button variant="primary" size="md" icon="✨" iconPosition="right">
                    Primary Medium
                </x-animated-button>
                
                <x-animated-button variant="outline" size="md" icon="💎">
                    Outline Button
                </x-animated-button>
                
                <x-animated-button variant="primary" size="sm" :shimmer="true">
                    Shimmer Effect
                </x-animated-button>
                
                <x-animated-button variant="primary" size="md" :loading="true">
                    Loading
                </x-animated-button>
            </div>
        </div>
        
        <!-- Card Effects Showcase -->
        <div class="mb-20">
            <h2 class="text-3xl font-bold mb-8 text-center pr-fade-up">
                <span class="pr-gradient-text">Interactive Cards</span>
            </h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Magnetic Card -->
                <x-animated-card 
                    animation="fade-up" 
                    delay="1" 
                    hover="lift" 
                    :magnetic="true"
                    class="p-8 text-center"
                >
                    <div class="text-5xl mb-4">🧲</div>
                    <h3 class="text-xl font-bold mb-2">Magnetic Effect</h3>
                    <p class="text-[var(--color-text-secondary)] text-sm">
                        Follows your cursor movement
                    </p>
                </x-animated-card>
                
                <!-- Tilt Card -->
                <x-animated-card 
                    animation="fade-up" 
                    delay="2" 
                    hover="lift" 
                    :tilt="true"
                    class="p-8 text-center"
                >
                    <div class="text-5xl mb-4">🎭</div>
                    <h3 class="text-xl font-bold mb-2">3D Tilt Effect</h3>
                    <p class="text-[var(--color-text-secondary)] text-sm">
                        Tilts based on mouse position
                    </p>
                </x-animated-card>
                
                <!-- Glow Card -->
                <x-animated-card 
                    animation="fade-up" 
                    delay="3" 
                    hover="lift" 
                    :glow="true"
                    class="p-8 text-center"
                >
                    <div class="text-5xl mb-4">✨</div>
                    <h3 class="text-xl font-bold mb-2">Glow Effect</h3>
                    <p class="text-[var(--color-text-secondary)] text-sm">
                        Glowing border on hover
                    </p>
                </x-animated-card>
            </div>
        </div>
        
        <!-- Badge Showcase -->
        <div class="pr-glass p-10 rounded-3xl mb-20 pr-fade-up">
            <h2 class="text-3xl font-bold mb-8 text-center">
                <span class="pr-gradient-text">Animated Badges</span>
            </h2>
            
            <div class="flex flex-wrap gap-4 justify-center">
                <x-animated-badge :pulse="true" color="cyan" icon="🔥">
                    Hot Deal
                </x-animated-badge>
                
                <x-animated-badge color="purple" icon="⭐">
                    Featured
                </x-animated-badge>
                
                <x-animated-badge color="pink" icon="💎">
                    Premium
                </x-animated-badge>
                
                <x-animated-badge color="green" icon="✓">
                    Verified
                </x-animated-badge>
                
                <x-animated-badge color="red" icon="🚨">
                    Urgent
                </x-animated-badge>
                
                <x-animated-badge color="yellow" icon="⚡">
                    Fast
                </x-animated-badge>
            </div>
        </div>
        
        <!-- Animation Types -->
        <div class="mb-20">
            <h2 class="text-3xl font-bold mb-8 text-center pr-fade-up">
                <span class="pr-gradient-text">Entrance Animations</span>
            </h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="pr-glass p-6 rounded-2xl pr-fade-up pr-delay-1">
                    <div class="text-3xl mb-3">↑</div>
                    <h3 class="font-bold mb-2">Fade Up</h3>
                    <p class="text-sm text-[var(--color-text-secondary)]">Smooth upward fade</p>
                </div>
                
                <div class="pr-glass p-6 rounded-2xl pr-slide-left pr-delay-2">
                    <div class="text-3xl mb-3">←</div>
                    <h3 class="font-bold mb-2">Slide Left</h3>
                    <p class="text-sm text-[var(--color-text-secondary)]">Slides from left</p>
                </div>
                
                <div class="pr-glass p-6 rounded-2xl pr-slide-right pr-delay-3">
                    <div class="text-3xl mb-3">→</div>
                    <h3 class="font-bold mb-2">Slide Right</h3>
                    <p class="text-sm text-[var(--color-text-secondary)]">Slides from right</p>
                </div>
                
                <div class="pr-glass p-6 rounded-2xl pr-zoom-in pr-delay-1">
                    <div class="text-3xl mb-3">⊕</div>
                    <h3 class="font-bold mb-2">Zoom In</h3>
                    <p class="text-sm text-[var(--color-text-secondary)]">Scales up smoothly</p>
                </div>
                
                <div class="pr-glass p-6 rounded-2xl pr-bounce-in pr-delay-2">
                    <div class="text-3xl mb-3">🎾</div>
                    <h3 class="font-bold mb-2">Bounce In</h3>
                    <p class="text-sm text-[var(--color-text-secondary)]">Bouncy entrance</p>
                </div>
                
                <div class="pr-glass p-6 rounded-2xl pr-rotate-in pr-delay-3">
                    <div class="text-3xl mb-3">🔄</div>
                    <h3 class="font-bold mb-2">Rotate In</h3>
                    <p class="text-sm text-[var(--color-text-secondary)]">Rotates while fading</p>
                </div>
            </div>
        </div>
        
        <!-- Continuous Animations -->
        <div class="mb-20">
            <h2 class="text-3xl font-bold mb-8 text-center pr-fade-up">
                <span class="pr-gradient-text">Continuous Animations</span>
            </h2>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div class="pr-glass p-6 rounded-2xl text-center pr-float">
                    <div class="text-4xl mb-3">🎈</div>
                    <h3 class="font-bold text-sm">Float</h3>
                </div>
                
                <div class="pr-glass p-6 rounded-2xl text-center pr-pulse">
                    <div class="text-4xl mb-3">💓</div>
                    <h3 class="font-bold text-sm">Pulse</h3>
                </div>
                
                <div class="pr-glass p-6 rounded-2xl text-center pr-wiggle">
                    <div class="text-4xl mb-3">🎵</div>
                    <h3 class="font-bold text-sm">Wiggle</h3>
                </div>
                
                <div class="pr-glass p-6 rounded-2xl text-center pr-heartbeat">
                    <div class="text-4xl mb-3">❤️</div>
                    <h3 class="font-bold text-sm">Heartbeat</h3>
                </div>
            </div>
        </div>
        
        <!-- Loading States -->
        <div class="pr-glass p-10 rounded-3xl mb-20 pr-fade-up">
            <h2 class="text-3xl font-bold mb-8 text-center">
                <span class="pr-gradient-text">Loading States</span>
            </h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center">
                    <div class="flex justify-center mb-4">
                        <div class="pr-spinner"></div>
                    </div>
                    <h3 class="font-bold mb-2">Spinner</h3>
                    <p class="text-sm text-[var(--color-text-secondary)]">Loading indicator</p>
                </div>
                
                <div>
                    <h3 class="font-bold mb-4 text-center">Skeleton</h3>
                    <x-loading-skeleton type="text" :count="3" />
                </div>
                
                <div>
                    <h3 class="font-bold mb-4 text-center">Progress</h3>
                    <div class="pr-progress"></div>
                </div>
            </div>
        </div>
        
        <!-- Text Effects -->
        <div class="text-center mb-20 pr-fade-up">
            <h2 class="text-3xl font-bold mb-8">
                <span class="pr-gradient-text">Text Effects</span>
            </h2>
            
            <div class="space-y-6">
                <div class="text-4xl font-bold">
                    <x-gradient-text>Static Gradient Text</x-gradient-text>
                </div>
                
                <div class="text-4xl font-bold">
                    <x-gradient-text :animated="true">Animated Gradient Text</x-gradient-text>
                </div>
            </div>
        </div>
        
        <!-- Interactive Features -->
        <div class="pr-glass p-10 rounded-3xl mb-20 pr-fade-up">
            <h2 class="text-3xl font-bold mb-8 text-center">
                <span class="pr-gradient-text">Interactive Features</span>
            </h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="text-center">
                    <button data-copy="Hello from Pak Rentals!" class="pr-btn pr-btn-primary">
                        📋 Copy to Clipboard
                    </button>
                    <p class="text-sm text-[var(--color-text-secondary)] mt-2">Click to copy text</p>
                </div>
                
                <div class="text-center">
                    <button onclick="showToast('This is a success message!', 'success')" class="pr-btn pr-btn-primary">
                        🎉 Show Toast
                    </button>
                    <p class="text-sm text-[var(--color-text-secondary)] mt-2">Display notification</p>
                </div>
            </div>
        </div>
        
        <!-- Scroll Animation Demo -->
        <div class="mb-20">
            <h2 class="text-3xl font-bold mb-8 text-center">
                <span class="pr-gradient-text">Scroll Animations</span>
            </h2>
            
            <div class="space-y-6">
                <div data-animate class="pr-glass p-6 rounded-2xl">
                    <h3 class="font-bold mb-2">Scroll to reveal</h3>
                    <p class="text-[var(--color-text-secondary)]">This element animates when scrolled into view</p>
                </div>
                
                <div data-animate class="pr-glass p-6 rounded-2xl">
                    <h3 class="font-bold mb-2">Another element</h3>
                    <p class="text-[var(--color-text-secondary)]">Each element animates independently</p>
                </div>
                
                <div data-animate class="pr-glass p-6 rounded-2xl">
                    <h3 class="font-bold mb-2">Final element</h3>
                    <p class="text-[var(--color-text-secondary)]">Smooth and performant animations</p>
                </div>
            </div>
        </div>
        
        <!-- Call to Action -->
        <div class="text-center pr-fade-up">
            <div class="pr-glass p-12 rounded-3xl inline-block">
                <h2 class="text-4xl font-bold mb-4">
                    Ready to <x-gradient-text :animated="true">Get Started?</x-gradient-text>
                </h2>
                <p class="text-[var(--color-text-secondary)] mb-8 max-w-md">
                    Experience the most beautiful rental marketplace in Pakistan
                </p>
                <div class="flex gap-4 justify-center">
                    <x-animated-button variant="primary" size="lg" icon="🚀" :shimmer="true">
                        Start Renting
                    </x-animated-button>
                    <x-animated-button variant="outline" size="lg" icon="📚">
                        View Docs
                    </x-animated-button>
                </div>
            </div>
        </div>
        
    </div>
</x-app-layout>
