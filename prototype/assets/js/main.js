/* Interaksi prototipe AKBIS: scrollspy navigasi + komponen Alpine.js */
(function () {
  'use strict';

  /* ---------- Scrollspy beranda (vanilla JS, mengikuti desain Stitch) ---------- */
  const spySections = Array.from(document.querySelectorAll('[data-spy-target]'));
  const header = document.querySelector('[data-site-header]');

  if (spySections.length > 0) {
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

    /* Saat tautan navigasi di beranda diklik, tandai aktif segera */
    navLinks.forEach((link) => {
      link.addEventListener('click', () => setActive(link.dataset.navTarget));
    });
  }

  /* ---------- Registrasi komponen Alpine.js ---------- */
  document.addEventListener('alpine:init', () => {
    const DATA = window.AKBIS_DATA || { communityServices: [], news: [], announcements: [] };

    function readSlug(fallback) {
      const params = new URLSearchParams(window.location.search);
      return params.get('slug') || fallback;
    }

    /* Filter & pencarian kegiatan pengabdian masyarakat */
    Alpine.data('communityList', () => ({
      activities: DATA.communityServices,
      search: '',
      category: 'all',
      page: 1,
      perPage: 3,
      get categories() {
        return [...new Set(this.activities.map((item) => item.category))];
      },
      get filtered() {
        const keyword = this.search.toLowerCase().trim();
        return this.activities.filter((item) => {
          const matchTitle = !keyword || item.title.toLowerCase().includes(keyword);
          const matchCategory = this.category === 'all' || item.category === this.category;
          return matchTitle && matchCategory;
        });
      },
      get totalPages() {
        return Math.max(1, Math.ceil(this.filtered.length / this.perPage));
      },
      get pages() {
        return Array.from({ length: this.totalPages }, (_, i) => i + 1);
      },
      get paginated() {
        const start = (this.page - 1) * this.perPage;
        return this.filtered.slice(start, start + this.perPage);
      },
      reset() {
        this.search = '';
        this.category = 'all';
        this.page = 1;
      },
      goTo(page) {
        this.page = Math.min(Math.max(1, page), this.totalPages);
      }
    }));

    /* Daftar berita dengan pencarian, kategori, dan tombol muat lebih banyak */
    Alpine.data('newsList', () => ({
      items: DATA.news,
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
      }
    }));

    /* Daftar pengumuman dengan filter kategori dan buka/tutup detail */
    Alpine.data('announcementList', () => ({
      items: DATA.announcements,
      search: '',
      category: 'all',
      openId: null,
      init() {
        // Buka pengumuman otomatis bila halaman diakses dengan #pengumuman-N
        const openFromHash = () => {
          const hash = window.location.hash;
          if (hash && this.items.some((item) => '#' + item.id === hash)) {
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
      }
    }));

    /* Detail berita berdasarkan parameter ?slug= */
    Alpine.data('newsDetail', () => ({
      item: null,
      related: [],
      init() {
        const slug = readSlug(DATA.news[0] && DATA.news[0].slug);
        this.item = DATA.news.find((n) => n.slug === slug) || DATA.news[0];
        this.related = DATA.news.filter((n) => n.slug !== this.item.slug).slice(0, 3);
      }
    }));

    /* Detail pengabdian berdasarkan parameter ?slug= */
    Alpine.data('serviceDetail', () => ({
      item: null,
      related: [],
      init() {
        const slug = readSlug(DATA.communityServices[0] && DATA.communityServices[0].slug);
        this.item = DATA.communityServices.find((s) => s.slug === slug) || DATA.communityServices[0];
        this.related = DATA.communityServices.filter((s) => s.slug !== this.item.slug).slice(0, 3);
      }
    }));

    /* Formulir kontak statis dengan validasi sederhana */
    Alpine.data('contactForm', () => ({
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
        this.submitted = true;
        this.name = '';
        this.email = '';
        this.subject = '';
        this.message = '';
        this.errors = {};
      }
    }));
  });
})();
