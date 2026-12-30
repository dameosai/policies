/* ============================================================
 * Dameosai Policies - Interaction & AOS Animation Script
 * ============================================================ */
document.addEventListener('DOMContentLoaded', () => {
    // 1. Mobile Navigation Drawer Toggle
    const menuBtn = document.querySelector('.policies-mobile-btn');
    const mobileNav = document.getElementById('site-mobile-nav');
    if (menuBtn && mobileNav) {
        menuBtn.addEventListener('click', () => {
            const isHidden = mobileNav.hidden;
            mobileNav.hidden = !isHidden;
            menuBtn.setAttribute('aria-expanded', String(isHidden));
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !mobileNav.hidden) {
                mobileNav.hidden = true;
                menuBtn.setAttribute('aria-expanded', 'false');
                menuBtn.focus();
            }
        });

        document.addEventListener('click', (e) => {
            if (!mobileNav.hidden && !mobileNav.contains(e.target) && !menuBtn.contains(e.target)) {
                mobileNav.hidden = true;
                menuBtn.setAttribute('aria-expanded', 'false');
            }
        });
    }

    // 2. Dynamic Copyright Year
    const yearEl = document.getElementById('policies-year');
    if (yearEl) {
        yearEl.textContent = String(new Date().getFullYear());
    }

    // 3. AOS (Animate On Scroll) Initialization
    const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const initAos = () => {
        if (prefersReduced || typeof window.AOS === 'undefined') {
            document.documentElement.classList.add('aos-fallback');
            return;
        }

        window.AOS.init({
            duration: 550,
            easing: 'ease-out-cubic',
            once: true,
            offset: 40,
            disable: () => prefersReduced,
        });

        window.addEventListener('load', () => {
            if (typeof window.AOS.refreshHard === 'function') {
                window.AOS.refreshHard();
            }
        }, { once: true });
    };

    initAos();
});
