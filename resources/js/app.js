import './bootstrap';

// ==========================================================================
// INTERACTIVE ANIMATIONS & EFFECTS
// ==========================================================================

document.addEventListener('DOMContentLoaded', () => {
    
    // ===== Magnetic Card Effect =====
    const magneticCards = document.querySelectorAll('.pr-magnetic');
    
    magneticCards.forEach(card => {
        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            
            const centerX = rect.width / 2;
            const centerY = rect.height / 2;
            
            const deltaX = (x - centerX) / centerX;
            const deltaY = (y - centerY) / centerY;
            
            const moveX = deltaX * 10;
            const moveY = deltaY * 10;
            
            card.style.transform = `translate(${moveX}px, ${moveY}px)`;
        });
        
        card.addEventListener('mouseleave', () => {
            card.style.transform = 'translate(0, 0)';
        });
    });
    
    // ===== 3D Tilt Effect =====
    const tiltCards = document.querySelectorAll('.pr-tilt');
    
    tiltCards.forEach(card => {
        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            
            const centerX = rect.width / 2;
            const centerY = rect.height / 2;
            
            const rotateX = ((y - centerY) / centerY) * -10;
            const rotateY = ((x - centerX) / centerX) * 10;
            
            card.style.setProperty('--rotate-x', `${rotateX}deg`);
            card.style.setProperty('--rotate-y', `${rotateY}deg`);
        });
        
        card.addEventListener('mouseleave', () => {
            card.style.setProperty('--rotate-x', '0deg');
            card.style.setProperty('--rotate-y', '0deg');
        });
    });
    
    // ===== Magnetic Button Effect =====
    function initMagneticButtons() {
        document.querySelectorAll('.pr-btn-primary').forEach(btn => {
            if (btn.dataset.magnetic) return; // skip already-init'd
            btn.dataset.magnetic = '1';

            btn.addEventListener('mousemove', (e) => {
                const rect = btn.getBoundingClientRect();
                const x = e.clientX - rect.left - rect.width  / 2;
                const y = e.clientY - rect.top  - rect.height / 2;
                btn.style.transform = `translate(${x * 0.25}px, ${y * 0.25}px)`;
            });

            btn.addEventListener('mouseleave', () => {
                btn.style.transform = 'translate(0, 0)';
                btn.style.transition = 'transform 0.4s var(--ease-smooth)';
            });

            btn.addEventListener('mouseenter', () => {
                btn.style.transition = 'transform 0.1s ease';
            });
        });
    }

    initMagneticButtons();

    // Re-init after Livewire updates (stagger reset + magnetic re-bind)
    document.addEventListener('livewire:navigated', initMagneticButtons);
    if (window.Livewire) {
        Livewire.hook('commit', ({ component, commit, respond, succeed, fail }) => {
            succeed(({ snapshot, effect }) => {
                window.dispatchEvent(new CustomEvent('listing-updated'));
                requestAnimationFrame(initMagneticButtons);
            });
        });
    }
    const glassCards = document.querySelectorAll('.pr-glass-card');
    
    glassCards.forEach(card => {
        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            
            const percentX = (x / rect.width) * 100;
            const percentY = (y / rect.height) * 100;
            
            card.style.setProperty('--mouse-x', `${percentX}%`);
            card.style.setProperty('--mouse-y', `${percentY}%`);
        });
    });
    
    // ===== Smooth Scroll with Offset =====
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            if (href !== '#' && href !== '') {
                e.preventDefault();
                const target = document.querySelector(href);
                if (target) {
                    const offset = 80;
                    const targetPosition = target.offsetTop - offset;
                    window.scrollTo({
                        top: targetPosition,
                        behavior: 'smooth'
                    });
                }
            }
        });
    });
    
    // ===== Intersection Observer for Scroll Animations =====
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('pr-fade-up');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);
    
    // Observe elements with data-animate attribute
    document.querySelectorAll('[data-animate]').forEach(el => {
        observer.observe(el);
    });
    
    // ===== Parallax Effect =====
    const parallaxElements = document.querySelectorAll('[data-parallax]');
    
    if (parallaxElements.length > 0) {
        window.addEventListener('scroll', () => {
            const scrolled = window.pageYOffset;
            
            parallaxElements.forEach(el => {
                const speed = el.dataset.parallax || 0.5;
                const yPos = -(scrolled * speed);
                el.style.transform = `translateY(${yPos}px)`;
            });
        });
    }
    
    // ===== Navbar Scroll Effect =====
    const navbar = document.querySelector('.pr-navbar');
    
    if (navbar) {
        let lastScroll = 0;
        
        window.addEventListener('scroll', () => {
            const currentScroll = window.pageYOffset;
            
            if (currentScroll > 100) {
                navbar.style.background = 'rgba(3, 7, 18, 0.95)';
                navbar.style.boxShadow = '0 10px 30px rgba(0, 0, 0, 0.5)';
            } else {
                navbar.style.background = 'rgba(3, 7, 18, 0.7)';
                navbar.style.boxShadow = 'none';
            }
            
            // Hide/show navbar on scroll
            if (currentScroll > lastScroll && currentScroll > 500) {
                navbar.style.transform = 'translateY(-100%)';
            } else {
                navbar.style.transform = 'translateY(0)';
            }
            
            lastScroll = currentScroll;
        });
    }
    
    // ===== Floating Particles Generator =====
    function createParticles() {
        const particlesContainer = document.querySelector('.pr-particles');
        
        if (!particlesContainer) return;
        
        const particleCount = 20;
        
        for (let i = 0; i < particleCount; i++) {
            const particle = document.createElement('div');
            particle.classList.add('pr-particle');
            
            // Random position
            particle.style.left = `${Math.random() * 100}%`;
            particle.style.top = `${Math.random() * 100}%`;
            
            // Random animation delay
            particle.style.animationDelay = `${Math.random() * 10}s`;
            
            // Random animation duration
            particle.style.animationDuration = `${10 + Math.random() * 10}s`;
            
            particlesContainer.appendChild(particle);
        }
    }
    
    // Create particles if container exists
    if (document.querySelector('.pr-particles')) {
        createParticles();
    }
    
    // ===== Copy to Clipboard with Animation =====
    document.querySelectorAll('[data-copy]').forEach(button => {
        button.addEventListener('click', async () => {
            const text = button.dataset.copy;
            
            try {
                await navigator.clipboard.writeText(text);
                
                // Show success feedback
                const originalText = button.innerHTML;
                button.innerHTML = '✓ Copied!';
                button.classList.add('pr-pulse');
                
                setTimeout(() => {
                    button.innerHTML = originalText;
                    button.classList.remove('pr-pulse');
                }, 2000);
            } catch (err) {
                console.error('Failed to copy:', err);
            }
        });
    });
    
    // ===== Image Lazy Loading with Fade In =====
    const lazyImages = document.querySelectorAll('img[data-src]');
    
    const imageObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.classList.add('pr-fade-in');
                imageObserver.unobserve(img);
            }
        });
    });
    
    lazyImages.forEach(img => imageObserver.observe(img));
    
    // ===== Form Input Focus Effects =====
    const inputs = document.querySelectorAll('.pr-input');
    
    inputs.forEach(input => {
        input.addEventListener('focus', () => {
            input.parentElement?.classList.add('pr-input-focused');
        });
        
        input.addEventListener('blur', () => {
            input.parentElement?.classList.remove('pr-input-focused');
        });
    });
    
    // ===== Button Ripple Effect =====
    document.querySelectorAll('.pr-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            const ripple = document.createElement('span');
            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const x = e.clientX - rect.left - size / 2;
            const y = e.clientY - rect.top - size / 2;
            
            ripple.style.width = ripple.style.height = size + 'px';
            ripple.style.left = x + 'px';
            ripple.style.top = y + 'px';
            ripple.classList.add('pr-ripple');
            
            this.appendChild(ripple);
            
            setTimeout(() => ripple.remove(), 600);
        });
    });
    
    // ===== Unified Toast Notifications via Browser Events =====
    window.showToast = (message, type = 'success') => {
        window.dispatchEvent(new CustomEvent('toast-notify', {
            detail: { message, type }
        }));
    };
    
    // ===== Number Counter Animation =====
    const counters = document.querySelectorAll('[data-count]');
    
    const counterObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const counter = entry.target;
                const target = parseInt(counter.dataset.count);
                const duration = 2000;
                const step = target / (duration / 16);
                let current = 0;
                
                const updateCounter = () => {
                    current += step;
                    if (current < target) {
                        counter.textContent = Math.floor(current);
                        requestAnimationFrame(updateCounter);
                    } else {
                        counter.textContent = target;
                    }
                };
                
                updateCounter();
                counterObserver.unobserve(counter);
            }
        });
    });
    
    counters.forEach(counter => counterObserver.observe(counter));
    
    // ===== Cursor Trail Effect (Optional - can be enabled) =====
    let cursorTrailEnabled = false;
    
    if (cursorTrailEnabled) {
        const trail = [];
        const trailLength = 10;
        
        document.addEventListener('mousemove', (e) => {
            const dot = document.createElement('div');
            dot.className = 'cursor-trail';
            dot.style.left = e.pageX + 'px';
            dot.style.top = e.pageY + 'px';
            
            document.body.appendChild(dot);
            trail.push(dot);
            
            if (trail.length > trailLength) {
                trail.shift().remove();
            }
            
            setTimeout(() => dot.remove(), 500);
        });
    }
    
    // Console Welcome Message
    console.log(
        '%c🔮 Pak Rentals',
        'font-size: 24px; font-weight: bold; background: linear-gradient(90deg, #00f2fe, #a18cd1); -webkit-background-clip: text; color: transparent;'
    );
});


// ==========================================================================
// GSAP ANIMATIONS (Mind-Blowing Enhancements)
// ==========================================================================

// Wait for GSAP to load
window.addEventListener('load', () => {
    if (typeof gsap === 'undefined') return;

    // ===== Mouse-Follow Orbs =====
    document.addEventListener('mousemove', (e) => {
        const { clientX, clientY } = e;
        
        // Purple orb moves slowly
        gsap.to(".purple-orb", {
            duration: 2,
            x: clientX / 20,
            y: clientY / 20,
            ease: "power2.out"
        });
        
        // Cyan orb moves opposite direction
        gsap.to(".cyan-orb", {
            duration: 3,
            x: -clientX / 30,
            y: -clientY / 30,
            ease: "power2.out"
        });
    });

    // ===== Staggered Card Entrance =====
    if (document.querySelector('.rental-card')) {
        gsap.from(".rental-card", {
            duration: 0.8,
            y: 60,
            ease: "back.out(1.7)",
            delay: 0.1
        });
    }

    // ===== Hero Text Reveal =====
    if (document.querySelector('h1')) {
        const heroTitle = document.querySelector('h1');
        if (heroTitle && !heroTitle.dataset.animated) {
            heroTitle.dataset.animated = 'true';
            gsap.from(heroTitle, {
                duration: 1.2,
                y: 50,
                opacity: 0,
                scale: 0.9,
                ease: "power4.out"
            });
        }
    }

    // ===== Category Cards 3D Tilt with GSAP =====
    document.querySelectorAll('.pr-glass-card').forEach(card => {
        card.addEventListener('mouseenter', () => {
            gsap.to(card, {
                duration: 0.3,
                scale: 1.05,
                rotationY: 5,
                rotationX: 5,
                ease: "power2.out"
            });
        });
        
        card.addEventListener('mouseleave', () => {
            gsap.to(card, {
                duration: 0.5,
                scale: 1,
                rotationY: 0,
                rotationX: 0,
                ease: "elastic.out(1, 0.3)"
            });
        });
    });

    // ===== Scroll-Triggered Animations =====
    const scrollElements = document.querySelectorAll('[data-animate]');
    scrollElements.forEach(el => {
        gsap.from(el, {
            scrollTrigger: {
                trigger: el,
                start: "top 80%",
                toggleActions: "play none none none"
            },
            duration: 0.8,
            y: 50,
            opacity: 0,
            ease: "power3.out"
        });
    });
});

// ===== Livewire Page Transitions =====
document.addEventListener('livewire:initialized', () => {
    if (typeof gsap === 'undefined') return;

    // Animate cards when Livewire updates
    Livewire.hook('commit', ({ component, commit, respond, succeed, fail }) => {
        succeed(({ snapshot, effect }) => {
            requestAnimationFrame(() => {
                const cards = document.querySelectorAll('.rental-card');
                if (cards.length > 0) {
                    gsap.from(cards, {
                        duration: 0.6,
                        y: 40,
                        ease: "power2.out"
                    });
                }
            });
        });
    });
});
