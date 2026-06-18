// =============================================================================
// VIVEK | ABHISHEK — main JS
// =============================================================================

// Mobile nav toggle
const navToggle = document.querySelector('.nav-toggle');
const siteNav   = document.querySelector('.site-nav');

if (navToggle && siteNav) {
    navToggle.addEventListener('click', () => {
        const open = navToggle.classList.toggle('is-active');
        siteNav.classList.toggle('is-open', open);
        document.body.style.overflow = open ? 'hidden' : '';
    });

    // Close on nav link click
    siteNav.querySelectorAll('.nav-link').forEach(link => {
        link.addEventListener('click', () => {
            navToggle.classList.remove('is-active');
            siteNav.classList.remove('is-open');
            document.body.style.overflow = '';
        });
    });
}

// Scroll-triggered fade-in via Intersection Observer
const observer = new IntersectionObserver(
    (entries) => {
        entries.forEach(entry => {
            if (!entry.isIntersecting) return;

            const target = entry.target;

            if (target.classList.contains('js-fade-children')) {
                target.querySelectorAll(':scope > *').forEach(child => {
                    child.classList.add('is-visible');
                });
            } else {
                target.classList.add('is-visible');
            }

            observer.unobserve(target);
        });
    },
    { threshold: 0.12, rootMargin: '0px 0px -40px 0px' }
);

document.querySelectorAll('.js-fade, .js-fade-children').forEach(el => {
    observer.observe(el);
});
