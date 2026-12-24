import Alpine from 'alpinejs';
import { initLucideIcons, refreshLucideIcons } from './icons';

/*
 * Alpine.js — interaksi antarmuka AKBIS.
 * Komponen didaftarkan sebelum Alpine.start() dipanggil.
 */
window.Alpine = Alpine;

/* ---------- Komponen: daftar berita (cari, filter, muat lebih banyak) ---------- */
Alpine.data('newsList', (items = []) => ({
    items,
    search: '',
    category: 'all',
    visibleCount: 3,
    get categories() {
        return [...new Set(this.items.map((item) => item.category))];
    },
    get filtered() {
        const keyword = this.search.toLowerCase().trim();
        return this.items.filter((item) => {
            const matchTitle = !keyword || item.title.toLowerCase().includes(keyword);
            const matchCategory = this.category === 'all' || item.category === this.category;
            return matchTitle && matchCategory;
        });
    },
    get visibleItems() {
        return this.filtered.slice(0, this.visibleCount);
    },
    reset() {
        this.search = '';
        this.category = 'all';
        this.visibleCount = 3;
    },
}));

/* ---------- Komponen: daftar pengumuman (cari, filter, buka/tutup detail) ---------- */
Alpine.data('announcementList', (items = []) => ({
    items,
    search: '',
    category: 'all',
    openId: null,
    init() {
        // Buka pengumuman otomatis bila halaman diakses dengan #pengumuman-N
        const openFromHash = () => {
            const hash = window.location.hash;
            if (hash && this.items.some((item) => '#'.$item.id === hash)) {
                this.openId = hash.slice(1);
                this.$nextTick(() => {
                    const el = document.getElementById(this.openId);
                    if (el) el.scrollIntoView({ behavior: 'smooth', block: 'center' });
                });
            }
        };
        openFromHash();
        window.addEventListener('hashchange', openFromHash);
    },
    get categories() {
        return [...new Set(this.items.map((item) => item.category))];
    },
    get filtered() {
        const keyword = this.search.toLowerCase().trim();
        return this.items.filter((item) => {
            const matchTitle = !keyword || item.title.toLowerCase().includes(keyword);
            const matchCategory = this.category === 'all' || item.category === this.category;
            return matchTitle && matchCategory;
        });
    },
    toggle(id) {
        this.openId = this.openId === id ? null : id;
    },
}));

/* ---------- Komponen: formulir kontak (validasi lalu diteruskan ke aplikasi email) ---------- */
Alpine.data('contactForm', (institutionEmail = '') => ({
    name: '',
    email: '',
    subject: '',
    message: '',
    errors: {},
    submitted: false,
    validate() {
        const errors = {};
        if (!this.name.trim()) errors.name = 'Nama lengkap wajib diisi.';
        if (!this.email.trim()) {
            errors.email = 'Alamat email wajib diisi.';
        } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.email.trim())) {
            errors.email = 'Format alamat email tidak valid.';
        }
        if (!this.subject.trim()) errors.subject = 'Subjek pesan wajib diisi.';
        if (this.message.trim().length < 10) {
            errors.message = 'Pesan minimal 10 karakter.';
        }
        this.errors = errors;
        return Object.keys(errors).length === 0;
    },
    submit() {
        this.submitted = false;
        if (!this.validate()) return;
        const body = 'Nama: ' + this.name.trim() + '\nEmail: ' + this.email.trim() + '\n\n' + this.message.trim();
        const mailto = 'mailto:' + institutionEmail + '?subject=' + encodeURIComponent(this.subject.trim()) + '&body=' + encodeURIComponent(body);
        this.submitted = true;
        window.location.href = mailto;
    },
}));

/* ---------- Scrollspy navigasi beranda (mengikuti prototipe) ---------- */
function initScrollSpy() {
    const spySections = Array.from(document.querySelectorAll('[data-spy-target]'));
    const header = document.querySelector('[data-site-header]');

    if (spySections.length === 0) return;

    const navLinks = Array.from(document.querySelectorAll('[data-nav-target]'));
    let ticking = false;

    function setActive(targetId) {
        navLinks.forEach((link) => {
            const match = link.dataset.navTarget === targetId;
            link.classList.toggle('is-active', match);
            if (match) {
                link.setAttribute('aria-current', 'page');
            } else {
                link.removeAttribute('aria-current');
            }
        });
    }

    function updateSpy() {
        ticking = false;
        const headerHeight = header ? header.getBoundingClientRect().height : 80;
        const trigger = headerHeight + 48;
        let current = spySections[0].dataset.spyTarget;

        for (const section of spySections) {
            if (section.getBoundingClientRect().top <= trigger) {
                current = section.dataset.spyTarget;
            } else {
                break;
            }
        }

        const nearBottom = window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 48;
        if (nearBottom) {
            current = spySections[spySections.length - 1].dataset.spyTarget;
        }
        setActive(current);
    }

    window.addEventListener('scroll', () => {
        if (!ticking) {
            ticking = true;
            window.requestAnimationFrame(updateSpy);
        }
    }, { passive: true });
    window.addEventListener('resize', updateSpy);
    window.addEventListener('load', updateSpy);
    updateSpy();

    // Saat tautan navigasi di beranda diklik, tandai aktif segera
    navLinks.forEach((link) => {
        link.addEventListener('click', () => setActive(link.dataset.navTarget));
    });
}

// Render ikon Lucide setelah Alpine selesai memproses DOM awal (termasuk x-for).
document.addEventListener('alpine:initialized', () => {
    initLucideIcons();
});

Alpine.start();
initScrollSpy();

// Tersedia untuk konten yang dirender dinamis oleh Alpine/Blade.
window.refreshLucideIcons = refreshLucideIcons;
