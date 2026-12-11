const nav = document.getElementById('mainNav');
const hero = document.querySelector('.hero');

let scrolled = false;
let ticking = false;

const update = () => {
    const y = window.scrollY;

    if (nav && nav.classList.contains('nav-transparent')) {
        if (!scrolled && y > 60) scrolled = true;
        else if (scrolled && y < 20) scrolled = false;
        nav.classList.toggle('nav-scrolled', scrolled);
    }

    if (hero) {
        const full = window.innerHeight;
        hero.style.height = Math.max(full * 0.5, full - y * 0.6) + 'px';
    }

    ticking = false;
};

const onScroll = () => {
    if (!ticking) {
        ticking = true;
        requestAnimationFrame(update);
    }
};

window.addEventListener('scroll', onScroll, { passive: true });
window.addEventListener('resize', onScroll);
update();