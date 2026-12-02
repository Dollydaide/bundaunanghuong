// Bật khúc xạ SVG cho trình duyệt Chromium (Chrome, Edge, Brave...)
if (window.chrome) document.documentElement.classList.add('refract');

// Menu di động
const toggle = document.querySelector('.nav-toggle');
const links = document.getElementById('nav-links');
toggle?.addEventListener('click', () => {
    const open = toggle.getAttribute('aria-expanded') === 'true';
    toggle.setAttribute('aria-expanded', String(!open));
    links.classList.toggle('open', !open);
});

// Vệt sáng theo con trỏ trên kính
document.querySelectorAll('.glass').forEach((el) => {
    el.addEventListener('pointermove', (e) => {
        const r = el.getBoundingClientRect();
        el.style.setProperty('--mx', `${e.clientX - r.left}px`);
        el.style.setProperty('--my', `${e.clientY - r.top}px`);
    });
});

// Hiện dần khi cuộn tới
const io = new IntersectionObserver((entries) => {
    entries.forEach((en) => {
        if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); }
    });
}, { threshold: 0.12 });
document.querySelectorAll('.reveal').forEach((el) => io.observe(el));
