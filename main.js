// IBIS Institutional Interactions - Premium Animation Package

document.addEventListener('DOMContentLoaded', () => {

    // ============================================
    // 1. PAGE LOADER
    // ============================================
    const pageLoader = document.querySelector('.page-loader');
    if (pageLoader) {
        const dismissLoader = () => {
            setTimeout(() => {
                pageLoader.classList.add('loaded');
            }, 1000); // Reduced delay for better UX
        };

        if (document.readyState === 'complete') {
            dismissLoader();
        } else {
            window.addEventListener('load', dismissLoader);
        }
    }

    // ============================================
    // 2. SCROLL PROGRESS INDICATOR
    // ============================================
    const scrollProgress = document.querySelector('.scroll-progress');
    if (scrollProgress) {
        window.addEventListener('scroll', () => {
            const scrollTop = window.scrollY;
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            const scrollPercent = (scrollTop / docHeight) * 100;
            scrollProgress.style.width = scrollPercent + '%';
        });
    }

    // ============================================
    // 3. REVEAL ANIMATIONS ON SCROLL
    // ============================================
    const observerOptions = {
        threshold: 0.15,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('active');

                // Trigger background animations for specific sections
                if (entry.target.closest('.reasons-soar-section')) {
                    entry.target.closest('.reasons-soar-section').classList.add('animate-bg');
                }
                if (entry.target.closest('#admissions')) {
                    entry.target.closest('#admissions').classList.add('animate-bg');
                }
            }
        });
    }, observerOptions);

    document.querySelectorAll('.reveal, .reveal-stagger, .reveal-left, .reveal-right, .reveal-scale').forEach(el => {
        observer.observe(el);
    });

    // ============================================
    // 4. HEADER SCROLL EFFECT
    // ============================================
    const header = document.querySelector('.header-elite');
    let lastScroll = 0;

    window.addEventListener('scroll', () => {
        const currentScroll = window.scrollY;

        if (currentScroll > 50) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }

        lastScroll = currentScroll;
    });

    // ============================================
    // 4.5 NAVIGATION MENU OVERLAY
    // ============================================
    const menuToggle = document.getElementById('menu-toggle');
    const navOverlay = document.getElementById('nav-overlay');
    const navClose = document.getElementById('nav-close');
    const navLinks = document.querySelectorAll('.nav-link');

    function openMenu() {
        navOverlay.classList.add('active');
        menuToggle.classList.add('active');
        document.body.style.overflow = 'hidden'; // Prevent scrolling when menu is open
    }

    function closeMenu() {
        navOverlay.classList.remove('active');
        menuToggle.classList.remove('active');
        document.body.style.overflow = ''; // Re-enable scrolling
    }

    if (menuToggle && navOverlay) {
        menuToggle.addEventListener('click', () => {
            if (navOverlay.classList.contains('active')) {
                closeMenu();
            } else {
                openMenu();
            }
        });

        // Close button
        if (navClose) {
            navClose.addEventListener('click', closeMenu);
        }

        // Close when clicking on a nav link
        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                closeMenu();
            });
        });

        // Close on Escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && navOverlay.classList.contains('active')) {
                closeMenu();
            }
        });

        // Close when clicking outside menu content (on the overlay background)
        navOverlay.addEventListener('click', (e) => {
            if (e.target === navOverlay) {
                closeMenu();
            }
        });
    }

    // ============================================
    // 4.6 WHATSAPP BUTTON VISIBILITY
    // ============================================
    const whatsappFloat = document.getElementById('whatsapp-float');

    if (whatsappFloat) {
        // Show WhatsApp button after scrolling a bit
        window.addEventListener('scroll', () => {
            if (window.scrollY > 300) {
                whatsappFloat.style.opacity = '1';
                whatsappFloat.style.transform = 'scale(1)';
            } else {
                whatsappFloat.style.opacity = '0';
                whatsappFloat.style.transform = 'scale(0.5)';
            }
        });

        // Initial state (hidden)
        whatsappFloat.style.opacity = '0';
        whatsappFloat.style.transform = 'scale(0.5)';
        whatsappFloat.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
    }

    // ============================================
    // 5. SPLIT TEXT ANIMATION
    // ============================================
    function splitTextIntoChars(element) {
        const text = element.textContent;
        element.innerHTML = '';

        const words = text.split(' ');
        words.forEach((word, wordIndex) => {
            const wordSpan = document.createElement('span');
            wordSpan.className = 'word';

            word.split('').forEach((char, charIndex) => {
                const charSpan = document.createElement('span');
                charSpan.className = 'char';
                charSpan.textContent = char;
                charSpan.style.transitionDelay = `${(wordIndex * 5 + charIndex) * 0.03}s`;
                wordSpan.appendChild(charSpan);
            });

            element.appendChild(wordSpan);

            // Add space between words
            if (wordIndex < words.length - 1) {
                element.appendChild(document.createTextNode(' '));
            }
        });
    }

    document.querySelectorAll('.split-text').forEach(el => {
        splitTextIntoChars(el);
    });

    // Observe split text elements
    const splitTextObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate');
            }
        });
    }, { threshold: 0.5 });

    document.querySelectorAll('.split-text').forEach(el => {
        splitTextObserver.observe(el);
    });

    // ============================================
    // 6. 3D CARD TILT EFFECT
    // ============================================
    document.querySelectorAll('.tilt-card, .reason-card, .academy-card').forEach(card => {
        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;

            const centerX = rect.width / 2;
            const centerY = rect.height / 2;

            const rotateX = (y - centerY) / 10;
            const rotateY = (centerX - x) / 10;

            card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale3d(1.02, 1.02, 1.02)`;
        });

        card.addEventListener('mouseleave', () => {
            card.style.transform = 'perspective(1000px) rotateX(0) rotateY(0) scale3d(1, 1, 1)';
        });
    });

    // ============================================
    // 7. MAGNETIC BUTTON EFFECT
    // ============================================
    document.querySelectorAll('.btn-imperial, .btn-magnetic').forEach(btn => {
        btn.addEventListener('mousemove', (e) => {
            const rect = btn.getBoundingClientRect();
            const x = e.clientX - rect.left - rect.width / 2;
            const y = e.clientY - rect.top - rect.height / 2;

            btn.style.setProperty('--mouse-x', `${x * 0.3}px`);
            btn.style.setProperty('--mouse-y', `${y * 0.3}px`);
            btn.style.transform = `translate(${x * 0.1}px, ${y * 0.1}px)`;
        });

        btn.addEventListener('mouseleave', () => {
            btn.style.setProperty('--mouse-x', '0px');
            btn.style.setProperty('--mouse-y', '0px');
            btn.style.transform = 'translate(0, 0)';
        });
    });

    // ============================================
    // 8. RIPPLE EFFECT ON CLICK
    // ============================================
    document.querySelectorAll('.btn-imperial, .ripple').forEach(element => {
        element.addEventListener('click', function (e) {
            const rect = this.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;

            const ripple = document.createElement('span');
            ripple.className = 'ripple-effect';
            ripple.style.left = x + 'px';
            ripple.style.top = y + 'px';

            this.appendChild(ripple);

            setTimeout(() => ripple.remove(), 600);
        });
    });

    // ============================================
    // 9. PARALLAX SCROLLING
    // ============================================
    const parallaxElements = document.querySelectorAll('.parallax-bg, .hero-transformation');

    window.addEventListener('scroll', () => {
        const scrolled = window.scrollY;

        parallaxElements.forEach(el => {
            const speed = el.dataset.speed || 0.5;
            const yPos = -(scrolled * speed);

            if (el.classList.contains('hero-transformation')) {
                el.style.backgroundPositionY = `calc(-7rem + ${yPos * 0.3}px)`;
            } else {
                el.style.transform = `translateY(${yPos}px)`;
            }
        });
    });

    // ============================================
    // 10. SANCTUARY DUO-FRAME PAGINATED SLIDER
    // ============================================
    const duoTrack = document.getElementById('duo-track');
    const duoPrev = document.getElementById('duo-prev');
    const duoNext = document.getElementById('duo-next');

    if (duoTrack && duoPrev && duoNext) {
        let currentIndex = 0;
        const items = document.querySelectorAll('.gallery-duo-track .gallery-item');
        const totalSteps = Math.ceil(items.length / 2);

        const updateSlider = () => {
            duoTrack.style.transform = `translateX(-${currentIndex * 100}%)`;
        };

        duoNext.addEventListener('click', () => {
            if (currentIndex < totalSteps - 1) {
                currentIndex++;
            } else {
                currentIndex = 0;
            }
            updateSlider();
        });

        duoPrev.addEventListener('click', () => {
            if (currentIndex > 0) {
                currentIndex--;
            } else {
                currentIndex = totalSteps - 1;
            }
            updateSlider();
        });

        // Auto-advance slider
        setInterval(() => {
            if (currentIndex < totalSteps - 1) {
                currentIndex++;
            } else {
                currentIndex = 0;
            }
            updateSlider();
        }, 5000);

        updateSlider();
    }

    // ============================================
    // 11. FORM FIELD ANIMATIONS & VALIDATION
    // ============================================
    const formFields = document.querySelectorAll('.portal-form input, .portal-form select');

    formFields.forEach(field => {
        const wrapper = field.closest('.form-group');

        // Add floating label animation
        field.addEventListener('focus', () => {
            wrapper.classList.add('focused');
        });

        field.addEventListener('blur', () => {
            wrapper.classList.remove('focused');

            // Simple validation
            if (field.value.trim() !== '') {
                if (field.type === 'email' && !isValidEmail(field.value)) {
                    wrapper.classList.add('invalid');
                    wrapper.classList.remove('valid');
                } else if (field.type === 'tel' && !isValidPhone(field.value)) {
                    wrapper.classList.add('invalid');
                    wrapper.classList.remove('valid');
                } else {
                    wrapper.classList.add('valid');
                    wrapper.classList.remove('invalid');
                }
            } else {
                wrapper.classList.remove('valid', 'invalid');
            }
        });
    });

    function isValidEmail(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }

    function isValidPhone(phone) {
        return /^[\d\s\-\+\(\)]{7,}$/.test(phone);
    }

    // ============================================
    // 12. ADMISSIONS FORM FEEDBACK & LOGIN REDIRECT
    // ============================================
    const admissionForm = document.querySelector('.portal-form:not(#login-form)');
    const loginForm = document.getElementById('login-form');
    const admissionToast = document.getElementById('admissions-toast');

    if (loginForm) {
        loginForm.addEventListener('submit', (e) => {
            // We allow the form to submit naturally to PHP, but we add a nice loading state first
            const submitBtn = loginForm.querySelector('button');
            const originalText = submitBtn.innerText;

            submitBtn.innerHTML = '<span class="loader-spinner"></span> Authenticating...';
            submitBtn.disabled = true;

            // Short delay to show the "Authenticating" state for premium feel
            setTimeout(() => {
                loginForm.submit();
            }, 1000);

            e.preventDefault(); // Temporarily prevent to show animation
        });
    }

    if (admissionForm && admissionToast) {
        admissionForm.addEventListener('submit', (e) => {
            e.preventDefault();

            const submitBtn = admissionForm.querySelector('button');
            const originalText = submitBtn.innerText;

            // Add loading animation
            submitBtn.innerHTML = '<span class="loader-spinner"></span> Processing...';
            submitBtn.style.opacity = "0.7";
            submitBtn.disabled = true;

            setTimeout(() => {
                admissionForm.reset();
                submitBtn.innerText = originalText;
                submitBtn.style.opacity = "1";
                submitBtn.disabled = false;

                // Clear validation states
                document.querySelectorAll('.form-group').forEach(group => {
                    group.classList.remove('valid', 'invalid');
                });

                admissionToast.classList.add('active');

                setTimeout(() => {
                    admissionToast.classList.remove('active');
                }, 5000);
            }, 1500);
        });
    }

    // ============================================
    // 13. COUNT UP ANIMATION
    // ============================================
    function animateCountUp(element, target, duration = 2000) {
        let start = 0;
        const increment = target / (duration / 16);

        function updateCount() {
            start += increment;
            if (start < target) {
                element.textContent = Math.floor(start);
                requestAnimationFrame(updateCount);
            } else {
                element.textContent = target;
            }
        }

        updateCount();
    }

    // Observe stat values for count up
    const statObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting && !entry.target.classList.contains('counted')) {
                entry.target.classList.add('counted');
                const target = parseInt(entry.target.dataset.count);
                if (!isNaN(target)) {
                    animateCountUp(entry.target, target);
                }
            }
        });
    }, { threshold: 0.5 });

    document.querySelectorAll('[data-count]').forEach(el => {
        statObserver.observe(el);
    });

    // ============================================
    // 14. ICON HOVER ANIMATIONS
    // ============================================
    document.querySelectorAll('.heritage-icon, .reason-icon, .toast-icon').forEach(icon => {
        icon.classList.add('icon-pulse');
    });

    document.querySelectorAll('.step-marker .heritage-icon').forEach(icon => {
        icon.classList.add('icon-bounce');
    });

    // ============================================
    // 15. CURTAIN REVEAL FOR GALLERY IMAGES
    // ============================================
    const curtainObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('revealed');
            }
        });
    }, { threshold: 0.3 });

    document.querySelectorAll('.curtain-reveal').forEach(el => {
        curtainObserver.observe(el);
    });

    // ============================================
    // 16. HERO PARTICLES
    // ============================================
    const heroParticles = document.querySelector('.hero-particles');
    if (heroParticles) {
        for (let i = 0; i < 30; i++) {
            const particle = document.createElement('div');
            particle.className = 'particle';
            particle.style.left = Math.random() * 100 + '%';
            particle.style.animationDelay = Math.random() * 15 + 's';
            particle.style.animationDuration = (Math.random() * 10 + 10) + 's';
            heroParticles.appendChild(particle);
        }
    }

    // ============================================
    // 17. SMOOTH SCROLL FOR ANCHOR LINKS
    // ============================================
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                const headerHeight = header.offsetHeight;
                const targetPosition = target.offsetTop - headerHeight;

                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });
            }
        });
    });

    // ============================================
    // 18. ACTIVE SECTION HIGHLIGHTING
    // ============================================
    const sections = document.querySelectorAll('section[id]');
    const footerLinks = document.querySelectorAll('.footer-links a[href^="#"]');

    window.addEventListener('scroll', () => {
        let current = '';

        sections.forEach(section => {
            const sectionTop = section.offsetTop - 200;
            const sectionHeight = section.offsetHeight;

            if (window.scrollY >= sectionTop && window.scrollY < sectionTop + sectionHeight) {
                current = section.getAttribute('id');
            }
        });

        footerLinks.forEach(link => {
            link.classList.remove('active');
            if (link.getAttribute('href') === '#' + current) {
                link.classList.add('active');
            }
        });
    });

    // ============================================
    // 19. INTERSECTION-BASED IMAGE LAZY LOADING
    // ============================================
    const lazyImages = document.querySelectorAll('img[data-src]');

    const imageObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.classList.add('loaded');
                imageObserver.unobserve(img);
            }
        });
    }, { rootMargin: '100px' });

    lazyImages.forEach(img => {
        imageObserver.observe(img);
    });

    // ============================================
    // 20. KEYBOARD NAVIGATION SUPPORT
    // ============================================
    document.addEventListener('keydown', (e) => {
        // Gallery navigation with arrow keys
        if (e.key === 'ArrowRight' && duoNext) {
            duoNext.click();
        } else if (e.key === 'ArrowLeft' && duoPrev) {
            duoPrev.click();
        }
    });

    // ============================================
    // 21. PERFORMANCE: THROTTLE SCROLL EVENTS
    // ============================================
    function throttle(func, limit) {
        let inThrottle;
        return function () {
            const args = arguments;
            const context = this;
            if (!inThrottle) {
                func.apply(context, args);
                inThrottle = true;
                setTimeout(() => inThrottle = false, limit);
            }
        };
    }

    // Apply throttle to heavy scroll handlers
    const throttledParallax = throttle(() => {
        const scrolled = window.scrollY;
        parallaxElements.forEach(el => {
            const speed = el.dataset.speed || 0.5;
            const yPos = -(scrolled * speed);
            if (el.classList.contains('hero-transformation')) {
                el.style.backgroundPositionY = `calc(-7rem + ${yPos * 0.3}px)`;
            }
        });
    }, 16);

    window.addEventListener('scroll', throttledParallax);

    // ============================================
    // 22. CONSOLE EASTER EGG
    // ============================================
    console.log('%c🎓 IBIS - Aim to Rise', 'font-size: 24px; font-weight: bold; color: #C5A028;');
    console.log('%cWelcome to Islamabad Beans International School', 'font-size: 12px; color: #001A3D;');

});

// ============================================
// UTILITY: Add class when element is in view
// ============================================
function onElementInView(selector, callback, options = {}) {
    const elements = document.querySelectorAll(selector);
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                callback(entry.target);
                if (options.once !== false) {
                    observer.unobserve(entry.target);
                }
            }
        });
    }, { threshold: options.threshold || 0.1 });

    elements.forEach(el => observer.observe(el));
}
