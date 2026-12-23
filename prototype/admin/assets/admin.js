/* Interaksi prototipe panel administrator AKBIS (Alpine.js, simulasi frontend) */
(function () {
  'use strict';

  var DATA = window.AKBIS_ADMIN || {};

  /* ---------- Ikos SVG untuk toast ---------- */
  var TOAST_ICONS = {
    success: '<path d="M21.801 10A10 10 0 1 1 17 3.335"/><path d="m9 11 3 3L22 4"/>',
    error: '<circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/>'
  };

  function svgToast(type) {
    return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-button" aria-hidden="true" focusable="false">' + (TOAST_ICONS[type] || TOAST_ICONS.success) + '</svg>';
  }

  /* ---------- Notifikasi toast global ---------- */
  window.showToast = function (message, type) {
    var container = document.getElementById('toast-container');
    if (!container) return;
    var kind = type === 'error' ? 'error' : 'success';
    var el = document.createElement('div');
    el.className = 'admin-toast is-' + kind;
    el.setAttribute('role', kind === 'error' ? 'alert' : 'status');
    el.innerHTML = svgToast(kind) + '<span>' + message + '</span>' +
      '<button type="button" aria-label="Tutup notifikasi"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-button" aria-hidden="true" focusable="false"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg></button>';
    el.querySelector('button').addEventListener('click', function () { el.remove(); });
    container.appendChild(el);
    window.setTimeout(function () { if (el.parentNode) el.remove(); }, 4500);
  };

  /* Kelas badge status publikasi (dipakai di template Alpine) */
  window.badgeClass = function (status) {
    if (status === 'Dipublikasikan' || status === 'Terbit' || status === 'Aktif') return 'badge-published';
    if (status === 'Draft') return 'badge-draft';
    return 'badge-neutral';
  };

  function fieldValue(item, field) {
    var value = item[field];
    return value == null ? '' : String(value);
  }

  function searchable(item, fields) {
    return fields.map(function (f) { return fieldValue(item, f); }).join(' ').replace(/&amp;/g, '&').toLowerCase();
  }

  function formatToday() {
    var d = new Date();
    var bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    var day = String(d.getDate()).padStart(2, '0');
    return day + ' ' + bulan[d.getMonth()] + ' ' + d.getFullYear();
  }

  function slugify(text) {
    return String(text).toLowerCase().replace(/&amp;/g, 'dan').replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
  }

  document.addEventListener('alpine:init', function () {
    /* ---------- Kerangka admin: sidebar, menu pengguna, logout ---------- */
    Alpine.data('adminShell', function () {
      return {
        sidebarOpen: false,
        userOpen: false,
        logoutOpen: false,
        openLogout: function () { this.userOpen = false; this.logoutOpen = true; },
        confirmLogout: function () { window.location.href = 'login.html'; }
      };
    });

    /* ---------- Halaman login ---------- */
    Alpine.data('loginForm', function () {
      return {
        email: 'admin@akbisbinasehat.ac.id',
        password: '',
        showPassword: false,
        remember: true,
        error: '',
        submitting: false,
        submit: function () {
          this.error = '';
          var email = this.email.trim().toLowerCase();
          if (!email || !this.password) {
            this.error = 'Email atau kata sandi yang Anda masukkan tidak sesuai. Silakan periksa kembali.';
            return;
          }
          if (email !== 'admin@akbisbinasehat.ac.id' || this.password !== 'admin123') {
            this.error = 'Email atau kata sandi yang Anda masukkan tidak sesuai. Silakan periksa kembali.';
            return;
          }
          this.submitting = true;
          window.location.href = 'index.html';
        }
      };
    });

    /* ---------- Manajer CRUD generik (tabel + filter + pencarian + pagination + modal) ---------- */
    function makeCrud(config) {
      return {
        items: config.items,
        categories: config.categories || [],
        statuses: config.statuses || [],
        searchFields: config.searchFields || ['name', 'title'],
        perPage: config.perPage || 5,
        labels: config.labels || {},
        required: config.required || [],
        badgeClass: window.badgeClass,
        init: function () {
          var self = this;
          ['search', 'category', 'status'].forEach(function (key) {
            self.$watch(key, function () { self.page = 1; });
          });
          if (new URLSearchParams(window.location.search).get('tambah') === '1' && config.emptyForm) this.openAdd();
        },
        search: '',
        category: 'all',
        status: 'all',
        page: 1,
        modalOpen: false,
        modalMode: 'add',
        deleteOpen: false,
        deleteTarget: null,
        form: {},
        errors: {},
        get filtered() {
          var self = this;
          var keyword = this.search.toLowerCase().trim();
          return this.items.filter(function (item) {
            var matchSearch = !keyword || searchable(item, self.searchFields).indexOf(keyword) !== -1;
            var matchCategory = self.category === 'all' || item.category === self.category;
            var matchStatus = self.status === 'all' || item.status === self.status;
            return matchSearch && matchCategory && matchStatus;
          });
        },
        get totalPages() {
          return Math.max(1, Math.ceil(this.filtered.length / this.perPage));
        },
        get pages() {
          var total = this.totalPages;
          return Array.from({ length: total }, function (_, i) { return i + 1; });
        },
        get paginated() {
          var start = (this.page - 1) * this.perPage;
          return this.filtered.slice(start, start + this.perPage);
        },
        resetFilters: function () {
          this.search = '';
          this.category = 'all';
          this.status = 'all';
          this.page = 1;
        },
        goTo: function (p) {
          this.page = Math.min(Math.max(1, p), this.totalPages);
        },
        openAdd: function () {
          this.form = JSON.parse(JSON.stringify(config.emptyForm));
          this.errors = {};
          this.modalMode = 'add';
          this.modalOpen = true;
        },
        openEdit: function (item) {
          this.form = JSON.parse(JSON.stringify(item));
          this.errors = {};
          this.modalMode = 'edit';
          this.modalOpen = true;
        },
        validate: function () {
          var self = this;
          var errors = {};
          this.required.forEach(function (field) {
            if (!String(self.form[field] == null ? '' : self.form[field]).trim()) {
              errors[field] = (self.labels[field] || field) + ' wajib diisi.';
            }
          });
          if (config.customValidate) config.customValidate(this.form, errors);
          this.errors = errors;
          return Object.keys(errors).length === 0;
        },
        save: function () {
          if (!this.validate()) return;
          var copy = JSON.parse(JSON.stringify(this.form));
          if (this.modalMode === 'add') {
            copy.id = (config.idPrefix || 'item') + '-' + Date.now();
            if (config.onAdd) config.onAdd(copy);
            this.items.unshift(copy);
            window.showToast(config.toastAdd || 'Data berhasil ditambahkan.', 'success');
          } else {
            var idx = this.items.findIndex(function (i) { return i.id === copy.id; });
            if (idx !== -1) this.items[idx] = copy;
            window.showToast(config.toastEdit || 'Data berhasil diperbarui.', 'success');
          }
          this.modalOpen = false;
        },
        askDelete: function (item) {
          this.deleteTarget = item;
          this.deleteOpen = true;
        },
        confirmDelete: function () {
          var id = this.deleteTarget ? this.deleteTarget.id : null;
          this.items = this.items.filter(function (i) { return i.id !== id; });
          this.deleteOpen = false;
          this.deleteTarget = null;
          if (this.page > this.totalPages) this.page = this.totalPages;
          window.showToast(config.toastDelete || 'Data berhasil dihapus.', 'success');
        }
      };
    }

    /* Kelola Berita */
    Alpine.data('newsManager', function () {
      return makeCrud({
        items: JSON.parse(JSON.stringify(DATA.news || [])),
        categories: ['Akademik', 'Kemahasiswaan', 'Kerja Sama', 'Prestasi'],
        statuses: ['Terbit', 'Draft'],
        searchFields: ['title', 'category', 'excerpt'],
        perPage: 5,
        required: ['title', 'category', 'date', 'excerpt'],
        labels: { title: 'Judul berita', category: 'Kategori', date: 'Tanggal publikasi', excerpt: 'Ringkasan berita' },
        emptyForm: { id: '', title: '', category: 'Akademik', date: '', status: 'Terbit', excerpt: '', image: '../assets/images/hero-campus.png' },
        customValidate: function (form, errors) {
          if (String(form.title || '').trim().length > 0 && String(form.title).trim().length < 5) errors.title = 'Judul berita minimal 5 karakter.';
        },
        onAdd: function (item) { item.slug = slugify(item.title); if (!item.date) item.date = formatToday(); },
        idPrefix: 'news',
        toastAdd: 'Berita baru berhasil ditambahkan.',
        toastEdit: 'Berita berhasil diperbarui.',
        toastDelete: 'Berita berhasil dihapus.'
      });
    });

    /* Kelola Pengumuman */
    Alpine.data('announcementManager', function () {
      return makeCrud({
        items: JSON.parse(JSON.stringify(DATA.announcements || [])),
        categories: ['Akademik', 'Kemahasiswaan', 'Beasiswa', 'Umum'],
        statuses: ['Aktif', 'Draft'],
        searchFields: ['title', 'category', 'excerpt'],
        perPage: 5,
        required: ['title', 'category', 'date', 'excerpt'],
        labels: { title: 'Judul pengumuman', category: 'Kategori', date: 'Tanggal publikasi', excerpt: 'Ringkasan pengumuman' },
        emptyForm: { id: '', title: '', category: 'Akademik', date: '', status: 'Aktif', priority: false, excerpt: '', image: '../assets/images/hero-campus.png' },
        customValidate: function (form, errors) {
          if (String(form.title || '').trim().length > 0 && String(form.title).trim().length < 5) errors.title = 'Judul pengumuman minimal 5 karakter.';
        },
        idPrefix: 'ann',
        toastAdd: 'Pengumuman baru berhasil ditambahkan.',
        toastEdit: 'Pengumuman berhasil diperbarui.',
        toastDelete: 'Pengumuman berhasil dihapus.'
      });
    });

    /* Kelola Fasilitas */
    Alpine.data('facilityManager', function () {
      return makeCrud({
        items: JSON.parse(JSON.stringify(DATA.facilities || [])),
        categories: ['Laboratorium', 'Perpustakaan', 'Ruang Praktik', 'Ruang Kuliah'],
        statuses: [],
        searchFields: ['name', 'category', 'description'],
        perPage: 5,
        required: ['name', 'category', 'description'],
        labels: { name: 'Nama fasilitas', category: 'Kategori', description: 'Deskripsi fasilitas' },
        emptyForm: { id: '', name: '', category: 'Laboratorium', description: '', image: '../assets/images/fasilitas-lab.png' },
        idPrefix: 'fas',
        toastAdd: 'Fasilitas baru berhasil ditambahkan.',
        toastEdit: 'Fasilitas berhasil diperbarui.',
        toastDelete: 'Fasilitas berhasil dihapus.'
      });
    });

    /* Kelola Program Studi */
    Alpine.data('programManager', function () {
      return makeCrud({
        items: JSON.parse(JSON.stringify(DATA.programs || [])),
        categories: [],
        statuses: [],
        searchFields: ['name', 'level', 'degree', 'accreditation'],
        perPage: 5,
        required: ['name', 'level', 'degree', 'duration', 'accreditation', 'description'],
        labels: { name: 'Nama program studi', level: 'Jenjang', degree: 'Gelar lulusan', duration: 'Masa studi', accreditation: 'Akreditasi', description: 'Deskripsi program studi' },
        emptyForm: { id: '', name: '', level: 'Diploma III', degree: '', duration: '', accreditation: 'Baik Sekali', description: '' },
        idPrefix: 'prodi',
        toastAdd: 'Program studi baru berhasil ditambahkan.',
        toastEdit: 'Program studi berhasil diperbarui.',
        toastDelete: 'Program studi berhasil dihapus.'
      });
    });

    /* ---------- Kelola Pengabdian Masyarakat (daftar + filter + hapus) ---------- */
    Alpine.data('serviceManager', function () {
      var params = new URLSearchParams(window.location.search);
      var pesan = params.get('pesan');
      var messages = {
        ditambah: 'Berhasil: Data kegiatan pengabdian masyarakat berhasil ditambahkan.',
        diperbarui: 'Berhasil: Data kegiatan pengabdian masyarakat berhasil diperbarui dan dipublikasikan.',
        dihapus: 'Berhasil: Data kegiatan pengabdian masyarakat berhasil dihapus.'
      };
      return {
        items: JSON.parse(JSON.stringify(DATA.services || [])),
        successAlert: messages[pesan] || 'Berhasil: Data kegiatan pengabdian masyarakat berhasil diperbarui dan dipublikasikan.',
        errorAlert: 'Gagal Memproses: Gagal mengunggah berkas dokumentasi. Ukuran file melebihi batas maksimal 2 MB.',
        showSuccess: true,
        showError: true,
        badgeClass: window.badgeClass,
        init: function () {
          var self = this;
          ['search', 'category', 'status'].forEach(function (key) {
            self.$watch(key, function () { self.page = 1; });
          });
        },
        search: '',
        category: 'all',
        status: 'all',
        page: 1,
        perPage: 6,
        deleteOpen: false,
        deleteTarget: null,
        get categories() {
          return Array.from(new Set(this.items.map(function (i) { return i.category; })));
        },
        get filtered() {
          var self = this;
          var keyword = this.search.toLowerCase().trim();
          return this.items.filter(function (item) {
            var matchSearch = !keyword || searchable(item, ['title', 'location', 'category']).indexOf(keyword) !== -1;
            var matchCategory = self.category === 'all' || item.category === self.category;
            var matchStatus = self.status === 'all' || item.status === self.status;
            return matchSearch && matchCategory && matchStatus;
          });
        },
        get totalPages() { return Math.max(1, Math.ceil(this.filtered.length / this.perPage)); },
        get pages() {
          var total = this.totalPages;
          return Array.from({ length: total }, function (_, i) { return i + 1; });
        },
        get paginated() {
          var start = (this.page - 1) * this.perPage;
          return this.filtered.slice(start, start + this.perPage);
        },
        resetFilters: function () {
          this.search = '';
          this.category = 'all';
          this.status = 'all';
          this.page = 1;
        },
        goTo: function (p) { this.page = Math.min(Math.max(1, p), this.totalPages); },
        askDelete: function (item) { this.deleteTarget = item; this.deleteOpen = true; },
        confirmDelete: function () {
          var id = this.deleteTarget ? this.deleteTarget.id : null;
          this.items = this.items.filter(function (i) { return i.id !== id; });
          this.deleteOpen = false;
          this.deleteTarget = null;
          if (this.page > this.totalPages) this.page = this.totalPages;
          this.showSuccess = true;
          this.successAlert = 'Berhasil: Data kegiatan pengabdian masyarakat berhasil dihapus.';
          window.showToast('Kegiatan pengabdian masyarakat berhasil dihapus.', 'success');
        }
      };
    });

    /* ---------- Formulir Tambah / Edit Pengabdian Masyarakat ---------- */
    Alpine.data('serviceForm', function (mode) {
      var services = DATA.services || [];
      var empty = {
        id: '', slug: '', title: '', category: '', date: '', location: '', organizer: '',
        description: '', status: 'Draft', image: '', participants: ''
      };
      var form = JSON.parse(JSON.stringify(empty));
      var photoName = '';
      if (mode === 'edit' && services.length > 0) {
        var slug = new URLSearchParams(window.location.search).get('slug');
        var found = services.find(function (s) { return s.slug === slug; }) || services[0];
        form = {
          id: found.id, slug: found.slug, title: found.title, category: found.category,
          date: found.dateISO || '', location: found.location, organizer: found.organizer,
          description: found.description, status: found.status, image: found.image, participants: found.participants || ''
        };
        photoName = 'Foto tersimpan';
      }
      return {
        mode: mode,
        form: form,
        errors: {},
        photoName: photoName,
        dragOver: false,
        saving: false,
        handleFile: function (file) {
          if (!file) return;
          var allowed = ['image/jpeg', 'image/png', 'image/webp'];
          if (allowed.indexOf(file.type) === -1) {
            this.errors.image = 'Format foto tidak didukung. Gunakan JPG, PNG, atau WEBP.';
            window.showToast('Gagal Memproses: Format berkas tidak didukung. Gunakan JPG, PNG, atau WEBP.', 'error');
            return;
          }
          if (file.size > 2 * 1024 * 1024) {
            this.errors.image = 'Ukuran foto melebihi batas maksimal 2 MB.';
            window.showToast('Gagal Memproses: Gagal mengunggah berkas dokumentasi. Ukuran file melebihi batas maksimal 2 MB.', 'error');
            return;
          }
          var self = this;
          var reader = new FileReader();
          reader.onload = function (e) {
            self.form.image = e.target.result;
            self.photoName = file.name;
            delete self.errors.image;
          };
          reader.readAsDataURL(file);
        },
        onFile: function (event) {
          this.handleFile(event.target.files[0]);
          event.target.value = '';
        },
        onDrop: function (event) {
          this.dragOver = false;
          this.handleFile(event.dataTransfer.files[0]);
        },
        removePhoto: function () {
          this.form.image = '';
          this.photoName = '';
        },
        validate: function () {
          var f = this.form;
          var errors = {};
          if (f.title.trim().length === 0) errors.title = 'Judul kegiatan wajib diisi.';
          else if (f.title.trim().length < 5) errors.title = 'Judul kegiatan wajib diisi (minimal 5 karakter).';
          if (!f.category) errors.category = 'Kategori kegiatan wajib dipilih.';
          if (!f.date) errors.date = 'Tanggal pelaksanaan wajib diisi.';
          if (!f.location.trim()) errors.location = 'Lokasi kegiatan wajib diisi.';
          if (!f.organizer.trim()) errors.organizer = 'Penyelenggara wajib diisi.';
          if (f.description.trim().length === 0) errors.description = 'Deskripsi kegiatan wajib diisi.';
          else if (f.description.trim().length < 20) errors.description = 'Deskripsi kegiatan minimal 20 karakter.';
          if (!f.status) errors.status = 'Status publikasi wajib dipilih.';
          if (!f.image) errors.image = 'Foto kegiatan wajib diunggah.';
          this.errors = errors;
          return Object.keys(errors).length === 0;
        },
        submit: function () {
          if (!this.validate()) {
            window.showToast('Periksa kembali isian formulir yang ditandai.', 'error');
            var first = document.querySelector('.is-invalid');
            if (first) first.focus();
            return;
          }
          this.saving = true;
          var message = this.mode === 'edit'
            ? 'Data kegiatan pengabdian masyarakat berhasil diperbarui.'
            : 'Data kegiatan pengabdian masyarakat berhasil ditambahkan.';
          window.showToast(message, 'success');
          var target = 'pengabdian.html?pesan=' + (this.mode === 'edit' ? 'diperbarui' : 'ditambah');
          window.setTimeout(function () { window.location.href = target; }, 500);
        }
      };
    });

    /* ---------- Kelola Profil Institusi ---------- */
    Alpine.data('profileForm', function () {
      var initial = JSON.parse(JSON.stringify(DATA.profile || {}));
      return {
        form: JSON.parse(JSON.stringify(initial)),
        errors: {},
        saving: false,
        validate: function () {
          var errors = {};
          if (!this.form.name.trim()) errors.name = 'Nama institusi wajib diisi.';
          if (!this.form.shortName.trim()) errors.shortName = 'Nama singkat wajib diisi.';
          if (!this.form.address.trim()) errors.address = 'Alamat wajib diisi.';
          if (!this.form.phone.trim()) errors.phone = 'Nomor telepon wajib diisi.';
          if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.form.email.trim())) errors.email = 'Format email tidak valid.';
          if (!this.form.tagline.trim()) errors.tagline = 'Tagline wajib diisi.';
          if (!this.form.history.trim()) errors.history = 'Sejarah singkat wajib diisi.';
          this.errors = errors;
          return Object.keys(errors).length === 0;
        },
        save: function () {
          if (!this.validate()) {
            window.showToast('Periksa kembali isian formulir yang ditandai.', 'error');
            return;
          }
          var payload = JSON.parse(JSON.stringify(this.form));
          DATA.profile = payload;
          initial = JSON.parse(JSON.stringify(payload));
          window.showToast('Profil institusi berhasil disimpan.', 'success');
        },
        reset: function () {
          this.form = JSON.parse(JSON.stringify(initial));
          this.errors = {};
          window.showToast('Perubahan formulir dibatalkan.', 'success');
        }
      };
    });

    /* ---------- Kelola Sambutan Direktur ---------- */
    Alpine.data('greetingForm', function () {
      var initial = JSON.parse(JSON.stringify(DATA.greeting || {}));
      return {
        form: JSON.parse(JSON.stringify(initial)),
        errors: {},
        dragOver: false,
        handleFile: function (file) {
          if (!file) return;
          if (['image/jpeg', 'image/png', 'image/webp'].indexOf(file.type) === -1) {
            this.errors.image = 'Format foto tidak didukung. Gunakan JPG, PNG, atau WEBP.';
            window.showToast('Gagal Memproses: Format berkas tidak didukung.', 'error');
            return;
          }
          if (file.size > 2 * 1024 * 1024) {
            this.errors.image = 'Ukuran foto melebihi batas maksimal 2 MB.';
            window.showToast('Gagal Memproses: Ukuran file melebihi batas maksimal 2 MB.', 'error');
            return;
          }
          var self = this;
          var reader = new FileReader();
          reader.onload = function (e) { self.form.image = e.target.result; delete self.errors.image; };
          reader.readAsDataURL(file);
        },
        onFile: function (event) { this.handleFile(event.target.files[0]); event.target.value = ''; },
        onDrop: function (event) { this.dragOver = false; this.handleFile(event.dataTransfer.files[0]); },
        removePhoto: function () {
          this.form.image = '';
          delete this.errors.image;
        },
        validate: function () {
          var errors = {};
          if (!this.form.name.trim()) errors.name = 'Nama direktur wajib diisi.';
          if (!this.form.position.trim()) errors.position = 'Jabatan wajib diisi.';
          if (!this.form.title.trim()) errors.title = 'Judul sambutan wajib diisi.';
          if (this.form.body.trim().length < 30) errors.body = 'Isi sambutan minimal 30 karakter.';
          if (!this.form.image) errors.image = 'Foto direktur wajib tersedia.';
          this.errors = errors;
          return Object.keys(errors).length === 0;
        },
        save: function () {
          if (!this.validate()) {
            window.showToast('Periksa kembali isian formulir yang ditandai.', 'error');
            return;
          }
          DATA.greeting = JSON.parse(JSON.stringify(this.form));
          initial = JSON.parse(JSON.stringify(this.form));
          window.showToast('Sambutan direktur berhasil diperbarui.', 'success');
        },
        reset: function () {
          this.form = JSON.parse(JSON.stringify(initial));
          this.errors = {};
          window.showToast('Perubahan formulir dibatalkan.', 'success');
        }
      };
    });

    /* ---------- Kelola Visi dan Misi ---------- */
    Alpine.data('visionMissionForm', function () {
      var vm = DATA.visionMission || { vision: '', missions: [], values: [] };
      function makeForm() { return JSON.parse(JSON.stringify({ vision: vm.vision, missions: vm.missions, values: vm.values })); }
      return {
        form: makeForm(),
        errors: {},
        newMission: '',
        newValue: { title: '', description: '' },
        addMission: function () {
          var text = this.newMission.trim();
          if (!text) return;
          this.form.missions.push(text);
          this.newMission = '';
          delete this.errors.missions;
        },
        removeMission: function (index) {
          if (this.form.missions.length <= 1) {
            window.showToast('Misi institusi minimal berisi satu poin.', 'error');
            return;
          }
          this.form.missions.splice(index, 1);
        },
        addValue: function () {
          if (!this.newValue.title.trim() || !this.newValue.description.trim()) {
            window.showToast('Nama dan deskripsi nilai institusi wajib diisi.', 'error');
            return;
          }
          this.form.values.push({ title: this.newValue.title.trim(), description: this.newValue.description.trim() });
          this.newValue = { title: '', description: '' };
        },
        removeValue: function (index) { this.form.values.splice(index, 1); },
        validate: function () {
          var errors = {};
          if (this.form.vision.trim().length < 20) errors.vision = 'Visi institusi minimal 20 karakter.';
          if (!this.form.missions.length || this.form.missions.some(function (m) { return !m.trim(); })) {
            errors.missions = 'Setiap poin misi wajib berisi teks.';
          }
          this.errors = errors;
          return Object.keys(errors).length === 0;
        },
        save: function () {
          if (!this.validate()) {
            window.showToast('Periksa kembali isian visi dan misi.', 'error');
            return;
          }
          DATA.visionMission = JSON.parse(JSON.stringify(this.form));
          window.showToast('Visi dan misi berhasil diperbarui.', 'success');
        },
        reset: function () {
          this.form = makeForm();
          this.errors = {};
          window.showToast('Perubahan formulir dibatalkan.', 'success');
        }
      };
    });
  });
})();
