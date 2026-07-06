// =============================
// HueCarTour - Main JavaScript
// =============================

// Alpine.js
import Alpine from 'alpinejs';
import intersect from '@alpinejs/intersect';


// GSAP
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { TextPlugin } from 'gsap/TextPlugin';

// Swiper
import Swiper from 'swiper';
import { Navigation, Pagination, Autoplay, EffectFade, Thumbs, FreeMode, Zoom } from 'swiper/modules';
import 'swiper/css';
import 'swiper/css/navigation';
import 'swiper/css/pagination';
import 'swiper/css/effect-fade';
import 'swiper/css/thumbs';
import 'swiper/css/zoom';

// AOS
import AOS from 'aos';

// ===========================
// GSAP Setup
// ===========================
gsap.registerPlugin(ScrollTrigger, TextPlugin);
window.gsap = gsap;
window.ScrollTrigger = ScrollTrigger;

// ===========================
// Alpine.js Setup
// ===========================
Alpine.plugin(intersect);

// Currency Store
Alpine.store('currency', {
    current: localStorage.getItem('hct_currency') || 'VND',
    rates: JSON.parse(localStorage.getItem('hct_rates') || 'null'),
    lastFetched: localStorage.getItem('hct_rates_ts') || 0,

    symbols: {
        VND: '₫', USD: '$', EUR: '€', JPY: '¥', KRW: '₩', CNY: '¥', THB: '฿'
    },

    async init() {
        const now = Date.now();
        const oneDay = 24 * 60 * 60 * 1000;
        if (!this.rates || (now - this.lastFetched) > oneDay) {
            try {
                const res = await fetch('/api/exchange-rates');
                const data = await res.json();
                this.rates = data.rates;
                localStorage.setItem('hct_rates', JSON.stringify(data.rates));
                localStorage.setItem('hct_rates_ts', now);
            } catch (e) {
                console.warn('Exchange rate fetch failed, using VND only');
            }
        }
    },

    set(currency) {
        this.current = currency;
        localStorage.setItem('hct_currency', currency);
    },

    convert(vndAmount) {
        if (this.current === 'VND' || !this.rates) return this.format(vndAmount, 'VND');
        const converted = vndAmount * (this.rates[this.current] || 1);
        return this.format(converted, this.current);
    },

    format(amount, currency) {
        const sym = this.symbols[currency] || currency;
        if (currency === 'VND') {
            return new Intl.NumberFormat('vi-VN').format(Math.round(amount)) + ' ₫';
        }
        if (currency === 'JPY' || currency === 'KRW') {
            return sym + new Intl.NumberFormat().format(Math.round(amount));
        }
        return sym + new Intl.NumberFormat('en-US', { minimumFractionDigits: 0, maximumFractionDigits: 2 }).format(amount);
    },
});

// Mobile Menu Store
Alpine.store('mobileMenu', {
    open: false,
    toggle() { this.open = !this.open; },
    close() { this.open = false; },
});

// Lightbox Store
Alpine.store('lightbox', {
    open: false,
    images: [],
    current: 0,
    show(images, index = 0) {
        this.images = images;
        this.current = index;
        this.open = true;
        document.body.style.overflow = 'hidden';
    },
    close() {
        this.open = false;
        document.body.style.overflow = '';
    },
    prev() {
        this.current = this.current > 0 ? this.current - 1 : this.images.length - 1;
    },
    next() {
        this.current = this.current < this.images.length - 1 ? this.current + 1 : 0;
    },
});

// Contact Modal Store
Alpine.store('contactModal', {
    open: false,
    subject: '',
    show(subject = '') {
        this.subject = subject;
        this.open = true;
        document.body.style.overflow = 'hidden';
    },
    // Alias: open() can be called as contactModal.open(subject)
    close() {
        this.open = false;
        document.body.style.overflow = '';
    },
});
// Allow calling $store.contactModal.open(subject) like a function
Object.defineProperty(Alpine.store('contactModal'), 'open', {
    get() { return this._open; },
    set(val) {
        if (typeof val === 'boolean') { this._open = val; }
        else { this.show(val); } // called as open(subject)
    },
    configurable: true,
});

window.Alpine = Alpine;
Alpine.start();


// ===========================
// AOS Animation Init
// ===========================
AOS.init({
    duration: 700,
    once: true,
    offset: 60,
    easing: 'ease-out-cubic',
});

// ===========================
// Swiper Instances
// ===========================
window.Swiper = Swiper;
window.SwiperModules = { Navigation, Pagination, Autoplay, EffectFade, Thumbs, FreeMode, Zoom };

// ===========================
// Hero Swiper
// ===========================
function initHeroSwiper() {
    const el = document.querySelector('.swiper-hero');
    if (!el) return;
    new Swiper('.swiper-hero', {
        modules: [Autoplay, Pagination, EffectFade],
        effect: 'fade',
        autoplay: { delay: 5000, disableOnInteraction: false },
        loop: true,
        pagination: { el: '.swiper-hero-pagination', clickable: true },
        speed: 1000,
    });
}

// ===========================
// Testimonials Swiper
// ===========================
function initTestimonialsSwiper() {
    const el = document.querySelector('.swiper-testimonials');
    if (!el) return;
    new Swiper('.swiper-testimonials', {
        modules: [Autoplay, Pagination, Navigation],
        slidesPerView: 1,
        spaceBetween: 24,
        autoplay: { delay: 4000, disableOnInteraction: false },
        loop: true,
        pagination: { el: '.swiper-testimonials-pagination', clickable: true },
        breakpoints: {
            640: { slidesPerView: 2 },
            1024: { slidesPerView: 3 },
        },
    });
}

// ===========================
// Tours Swiper
// ===========================
function initToursSwiper() {
    const el = document.querySelector('.swiper-tours');
    if (!el) return;
    new Swiper('.swiper-tours', {
        modules: [Autoplay, Pagination, Navigation],
        slidesPerView: 1,
        spaceBetween: 24,
        autoplay: { delay: 3500, disableOnInteraction: false },
        loop: true,
        pagination: { el: '.swiper-tours-pagination', clickable: true },
        breakpoints: {
            640: { slidesPerView: 2 },
            1024: { slidesPerView: 3 },
        },
    });
}

// ===========================
// Vehicle Detail Swiper
// ===========================
function initVehicleSwiper() {
    const thumbEl = document.querySelector('.swiper-vehicle-thumbs');
    const mainEl = document.querySelector('.swiper-vehicle-main');
    if (!mainEl) return;

    const thumbs = thumbEl ? new Swiper('.swiper-vehicle-thumbs', {
        modules: [FreeMode],
        slidesPerView: 4,
        spaceBetween: 8,
        freeMode: true,
        watchSlidesProgress: true,
    }) : null;

    new Swiper('.swiper-vehicle-main', {
        modules: [Zoom, Navigation, Thumbs],
        zoom: true,
        navigation: {
            nextEl: '.swiper-vehicle-next',
            prevEl: '.swiper-vehicle-prev',
        },
        thumbs: thumbs ? { swiper: thumbs } : null,
    });
}

// ===========================
// GSAP Hero Animations
// ===========================
function initHeroAnimations() {
    // New hero uses CSS animations (.hero-animate-1 through 5) — skip GSAP
    if (document.querySelector('.hero-animate-1')) return;

    // Legacy hero fallback (if any page still uses old hero-badge/hero-title classes)
    const tl = gsap.timeline({ delay: 0.3 });
    if (document.querySelector('.hero-badge')) {
        tl.fromTo('.hero-badge', { y: 30, opacity: 0 }, { y: 0, opacity: 1, duration: 0.6, ease: 'power3.out' })
          .fromTo('.hero-title', { y: 40, opacity: 0 }, { y: 0, opacity: 1, duration: 0.7, ease: 'power3.out' }, '-=0.3')
          .fromTo('.hero-subtitle', { y: 30, opacity: 0 }, { y: 0, opacity: 1, duration: 0.6, ease: 'power3.out' }, '-=0.3')
          .fromTo('.hero-cta', { y: 20, opacity: 0, scale: 0.95 }, { y: 0, opacity: 1, scale: 1, duration: 0.5, ease: 'back.out(1.5)' }, '-=0.2');
    }
}

// ===========================
// GSAP Stats Counter
// ===========================
function initCounters() {
    document.querySelectorAll('[data-counter]').forEach(el => {
        const target = parseInt(el.dataset.counter);
        ScrollTrigger.create({
            trigger: el,
            start: 'top 80%',
            once: true,
            onEnter: () => {
                gsap.fromTo(el, { textContent: 0 }, {
                    textContent: target,
                    duration: 2,
                    ease: 'power2.out',
                    snap: { textContent: 1 },
                    onUpdate: function() {
                        el.textContent = Math.round(el.textContent).toLocaleString('vi-VN');
                    }
                });
            }
        });
    });
}

// ===========================
// GSAP Scroll Animations
// ===========================
function initScrollAnimations() {
    // Floating header on scroll
    const header = document.querySelector('header');
    if (header) {
        ScrollTrigger.create({
            start: 'top -80',
            onUpdate: (self) => {
                header.classList.toggle('header-scrolled', self.scroll() > 80);
            }
        });
    }

    // Section reveals
    gsap.utils.toArray('.gsap-reveal').forEach(el => {
        gsap.fromTo(el, { y: 50, opacity: 0 }, {
            y: 0, opacity: 1, duration: 0.8, ease: 'power3.out',
            scrollTrigger: { trigger: el, start: 'top 85%', once: true }
        });
    });
}

// ===========================
// Sticky Bottom Nav Pulse
// ===========================
function initBottomNav() {
    const callBtn = document.querySelector('.mobile-call-pulse');
    if (callBtn) {
        gsap.to('.call-pulse-ring', {
            scale: 1.4, opacity: 0, duration: 1.2,
            repeat: -1, ease: 'power1.out'
        });
    }
}

// ===========================
// Navbar Scroll Behavior
// ===========================
function initNavbarScroll() {
    const nav = document.getElementById('main-header');
    if (!nav) return;

    const isHeroPage = document.querySelector('.hero-fullscreen') !== null;

    // Helper: apply "scrolled" dark-mode colors to nav
    function applyScrolledColors() {
        nav.classList.add('nav-scrolled');
        nav.querySelectorAll('.nav-glass-link').forEach(el => {
            el.style.color = '#64748B';
        });
        nav.querySelectorAll('.nav-glass-link.is-active').forEach(el => {
            el.style.color = '#0B5ED7';
        });
        const logoBlue = nav.querySelector('.logo-text-blue');
        const logoGold = nav.querySelector('.logo-text-gold');
        const logoSub  = nav.querySelector('.logo-text-sub');
        if (logoBlue) logoBlue.style.color = '#0B5ED7';
        if (logoGold) logoGold.style.color = '#FDBA12';
        if (logoSub)  logoSub.style.color  = '#64748B';
        // Nav CTA buttons
        nav.querySelectorAll('.nav-cta-invert').forEach(btn => {
            btn.style.background = '';
            btn.style.color = '';
            btn.style.borderColor = '';
        });
    }

    // Helper: apply "glass" hero-mode colors
    function applyGlassColors() {
        nav.classList.remove('nav-scrolled');
        nav.querySelectorAll('.nav-glass-link').forEach(el => {
            el.style.color = 'rgba(255,255,255,0.92)';
        });
        nav.querySelectorAll('.nav-glass-link.is-active').forEach(el => {
            el.style.color = '#FFFFFF';
        });
        const logoBlue = nav.querySelector('.logo-text-blue');
        const logoGold = nav.querySelector('.logo-text-gold');
        const logoSub  = nav.querySelector('.logo-text-sub');
        if (logoBlue) logoBlue.style.color = '#FFFFFF';
        if (logoGold) logoGold.style.color = 'rgba(255,220,80,1)';
        if (logoSub)  logoSub.style.color  = 'rgba(255,255,255,0.70)';
    }

    if (!isHeroPage) {
        // NON-HERO pages: always solid white navbar with dark text
        applyScrolledColors();
        return; // no scroll listener needed
    }

    // HERO pages: toggle glass ↔ scrolled
    const updateNav = () => {
        if (window.scrollY > 60) {
            applyScrolledColors();
        } else {
            applyGlassColors();
        }
    };

    updateNav();
    window.addEventListener('scroll', updateNav, { passive: true });
}

// ===========================
// Image Lazy Loading
// ===========================
function initLazyImages() {
    if ('loading' in HTMLImageElement.prototype) return; // native support
    const imgs = document.querySelectorAll('img[loading="lazy"]');
    const io = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src || img.src;
                io.unobserve(img);
            }
        });
    });
    imgs.forEach(img => io.observe(img));
}

// ===========================
// Page-specific keyboard nav for lightbox
// ===========================
document.addEventListener('keydown', (e) => {
    const lb = Alpine.store('lightbox');
    if (!lb.open) return;
    if (e.key === 'ArrowLeft') lb.prev();
    if (e.key === 'ArrowRight') lb.next();
    if (e.key === 'Escape') lb.close();
});

// ===========================
// Initialize Everything
// ===========================
document.addEventListener('DOMContentLoaded', () => {
    initHeroSwiper();
    initTestimonialsSwiper();
    initToursSwiper();
    initVehicleSwiper();
    initHeroAnimations();
    initCounters();
    initScrollAnimations();
    initBottomNav();
    initNavbarScroll();
    initLazyImages();
});
