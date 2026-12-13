/**
 * Valencia CleanTrack — Fluid Scroll-Morph & Reveal Engine
 * Zero-dependency, 60fps GPU-accelerated scroll animations.
 */
(function () {
    'use strict';

    const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReduced) return;

    // Enable progressive enhancement class on <html>
    document.documentElement.classList.add('morph-ready');

    let observer = null;
    let progressBar = null;

    function ensureProgressBar() {
        if (document.getElementById('scroll-morph-progress')) {
            progressBar = document.getElementById('scroll-morph-progress');
            return;
        }
        progressBar = document.createElement('div');
        progressBar.id = 'scroll-morph-progress';
        progressBar.setAttribute('aria-hidden', 'true');
        document.body.appendChild(progressBar);
    }

    function applyStaggerDelays() {
        document.querySelectorAll('[data-morph="stagger"]').forEach((container) => {
            const step = parseInt(container.getAttribute('data-stagger-step') || '65', 10);
            const maxDelay = parseInt(container.getAttribute('data-stagger-max') || '420', 10);
            Array.from(container.children).forEach((child, idx) => {
                if (child.tagName === 'TEMPLATE') return;
                const delay = Math.min(idx * step, maxDelay);
                child.style.setProperty('--stagger-delay', delay + 'ms');
            });
        });

        // Custom per-element delay
        document.querySelectorAll('[data-morph-delay]').forEach((el) => {
            const d = el.getAttribute('data-morph-delay');
            if (d) el.style.transitionDelay = d + 'ms';
        });
    }

    function setupObserver(scrollRoot) {
        if (observer) {
            observer.disconnect();
        }

        const options = {
            root: scrollRoot || null,
            rootMargin: '0px 0px -36px 0px',
            threshold: [0, 0.08, 0.15]
        };

        observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                const el = entry.target;
                const once = el.hasAttribute('data-morph-once') || el.querySelector('.leaflet-container');

                if (entry.isIntersecting && entry.intersectionRatio >= 0.06) {
                    el.classList.add('is-visible');
                    if (once) {
                        observer.unobserve(el);
                    }
                } else if (!entry.isIntersecting && entry.intersectionRatio === 0 && !once) {
                    // Only reset when completely outside viewport so scrolling back up re-morphs smoothly with zero flicker
                    el.classList.remove('is-visible');
                }
            });
        }, options);

        document.querySelectorAll('[data-morph]').forEach((el) => {
            observer.observe(el);
        });
    }

    function updateScrollEffects(scrollContainer) {
        const isWindow = !scrollContainer || scrollContainer === window;
        const scrollTop = isWindow
            ? (window.scrollY || document.documentElement.scrollTop)
            : scrollContainer.scrollTop;
        const maxScroll = isWindow
            ? (document.documentElement.scrollHeight - window.innerHeight)
            : (scrollContainer.scrollHeight - scrollContainer.clientHeight);

        // 1. Update top morph progress bar
        if (progressBar) {
            const pct = maxScroll > 20 ? Math.min(100, Math.max(0, (scrollTop / maxScroll) * 100)) : 0;
            progressBar.style.width = pct.toFixed(2) + '%';
            progressBar.style.opacity = pct > 0.5 ? '1' : '0';
        }

        // 2. Morph sticky header on scroll
        const header = document.querySelector('header[data-scroll-header]');
        if (header) {
            if (scrollTop > 36) {
                header.classList.add('header-morphed');
            } else {
                header.classList.remove('header-morphed');
            }
        }

        // 3. Subtle GPU parallax drift for decorative elements
        if (isWindow) {
            document.querySelectorAll('[data-parallax]').forEach((el) => {
                const speed = parseFloat(el.getAttribute('data-parallax') || '0.15');
                const offset = Math.min(180, scrollTop * speed);
                el.style.transform = `translate3d(0, ${offset.toFixed(1)}px, 0)`;
            });
        }
    }

    function initScrollMorph() {
        ensureProgressBar();
        applyStaggerDelays();

        // Check if page uses an internal scrollable main container (like Admin / Barangay Portals)
        const internalScroll = document.querySelector('[data-scroll-container]');
        const target = internalScroll || window;

        setupObserver(internalScroll || null);

        let ticking = false;
        const onScroll = () => {
            if (!ticking) {
                window.requestAnimationFrame(() => {
                    updateScrollEffects(internalScroll || window);
                    ticking = false;
                });
                ticking = true;
            }
        };

        target.addEventListener('scroll', onScroll, { passive: true });
        if (internalScroll) {
            window.addEventListener('scroll', onScroll, { passive: true });
        }

        // Initial reveal pass for elements already above the fold
        updateScrollEffects(internalScroll || window);
        requestAnimationFrame(() => {
            document.querySelectorAll('[data-morph]').forEach((el) => {
                const rect = el.getBoundingClientRect();
                if (rect.top < window.innerHeight * 0.96 && rect.bottom > 0) {
                    el.classList.add('is-visible');
                }
            });
        });
    }

    // Re-trigger stagger & morph when Alpine dynamically switches tabs or renders lists
    window.refreshScrollMorph = function () {
        requestAnimationFrame(() => {
            applyStaggerDelays();
            const internalScroll = document.querySelector('[data-scroll-container]');
            setupObserver(internalScroll || null);
            document.querySelectorAll('[data-morph]').forEach((el) => {
                const rect = el.getBoundingClientRect();
                if (rect.width > 0 && rect.height > 0 && rect.top < window.innerHeight * 0.96 && rect.bottom > 0) {
                    el.classList.add('is-visible');
                }
            });
        });
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initScrollMorph);
    } else {
        initScrollMorph();
    }
})();
