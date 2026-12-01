
import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

/*
 * Interface behaviour. Progressive enhancement only: every page and form
 * works without JavaScript, and all validation happens in Laravel.
 */
const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

// Frosted navigation gets a hairline once the page scrolls.
const nav = document.querySelector('.nav');
if (nav) {
    const onScroll = () => nav.classList.toggle('is-scrolled', window.scrollY > 8);
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
}

// Reveal blocks and play illustrations when they scroll into view.
const watched = document.querySelectorAll('[data-reveal], [data-animate]');
if ('IntersectionObserver' in window && !reduceMotion) {
    const io = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-in');
                io.unobserve(entry.target);
            }
        });
    }, { threshold: 0.18, rootMargin: '0px 0px -40px 0px' });
    watched.forEach((el) => io.observe(el));
} else {
    watched.forEach((el) => el.classList.add('is-in'));
}

// Toast: dismiss after a few seconds or on tap.
const island = document.querySelector('[data-island]');
if (island) {
    const dismiss = () => {
        if (island.classList.contains('is-out')) return;
        island.classList.add('is-out');
        setTimeout(() => island.remove(), 550);
    };
    island.addEventListener('click', dismiss);
    setTimeout(dismiss, 4200);
}

// Ask before deleting a record.
document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!window.confirm(form.dataset.confirm)) event.preventDefault();
    });
});

// "Fill in" button for the demo account on the login page.
const demo = document.querySelector('[data-demo-fill]');
if (demo) {
    demo.addEventListener('click', () => {
        const email = document.getElementById('email');
        const password = document.getElementById('password');
        if (email && password) {
            email.value = demo.dataset.email;
            password.value = demo.dataset.password;
            password.focus();
        }
    });
}
