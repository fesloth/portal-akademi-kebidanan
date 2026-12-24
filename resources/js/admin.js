import Alpine from 'alpinejs';
import { initLucideIcons, refreshLucideIcons } from './icons';

/*
 * Panel Administrator AKBIS — Alpine.js.
 * Seluruh penyimpanan data diproses oleh Laravel (formulir server-side).
 * Alpine hanya dipakai untuk interaksi kecil: sidebar, konfirmasi hapus,
 * pratinjau foto/formulir, dan penambah poin dinamis.
 */
window.Alpine = Alpine;

/* ---------- Ikon SVG untuk toast ---------- */
const TOAST_ICONS = {
    success: '<path d="M21.801 10A10 10 0 1 1 17 3.335"/><path d="m9 11 3 3L22 4"/>',
    error: '<circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/>',
};

function svgToast(type) {
    return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-button" aria-hidden="true" focusable="false">' + (TOAST_ICONS[type] || TOAST_ICONS.success) + '</svg>';
}

/* ---------- Notifikasi toast global ---------- */
window.showToast = function (message, type) {
    const container = document.getElementById('toast-container');
    if (!container) return;
    const kind = type === 'error' ? 'error' : 'success';
    const el = document.createElement('div');
    el.className = 'admin-toast is-' + kind;
    el.setAttribute('role', kind === 'error' ? 'alert' : 'status');
    el.innerHTML = svgToast(kind) + '<span>' + message + '</span>' +
        '<button type="button" aria-label="Tutup notifikasi"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-button" aria-hidden="true" focusable="false"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg></button>';
    el.querySelector('button').addEventListener('click', () => el.remove());
    container.appendChild(el);
    window.setTimeout(() => { if (el.parentNode) el.remove(); }, 4500);
};

/* ---------- Kerangka admin: sidebar, menu pengguna, modal logout ---------- */
Alpine.data('adminShell', () => ({
    sidebarOpen: false,
    userOpen: false,
    logoutOpen: false,
    openLogout() {
        this.userOpen = false;
        this.logoutOpen = true;
    },
}));

/* ---------- Konfirmasi hapus: menyimpan judul dan action formulir DELETE ---------- */
function deleteConfirmState() {
    return {
        deleteOpen: false,
        deleteTargetTitle: '',
        deleteAction: '',
        askDelete(title, action) {
            this.deleteTargetTitle = title;
            this.deleteAction = action;
            this.deleteOpen = true;
        },
    };
}

Alpine.data('deleteConfirm', deleteConfirmState);
Alpine.data('serviceIndex', deleteConfirmState);

/* ---------- Formulir tambah/edit pengabdian: pratinjau foto sebelum diunggah ---------- */
Alpine.data('serviceForm', (initial = {}) => ({
    savedPreview: initial.image || '',
    preview: initial.image || '',
    photoName: initial.image ? 'Foto tersimpan' : '',
    dragOver: false,
    fileError: '',
    allowedTypes: ['image/jpeg', 'image/png', 'image/webp'],
    handleFile(file) {
        if (!file) return;
        this.fileError = '';
        if (this.allowedTypes.indexOf(file.type) === -1) {
            this.fileError = 'Format foto tidak didukung. Gunakan JPG, PNG, atau WEBP.';
            window.showToast('Gagal Memproses: Format berkas tidak didukung. Gunakan JPG, PNG, atau WEBP.', 'error');
            this.clearInput();
            return;
        }
        if (file.size > 2 * 1024 * 1024) {
            this.fileError = 'Ukuran foto melebihi batas maksimal 2 MB.';
            window.showToast('Gagal Memproses: Ukuran foto melebihi batas maksimal 2 MB.', 'error');
            this.clearInput();
            return;
        }
        const reader = new FileReader();
        reader.onload = (e) => {
            this.preview = e.target.result;
            this.photoName = file.name;
        };
        reader.readAsDataURL(file);
    },
    clearInput() {
        const input = document.getElementById('foto-kegiatan');
        if (input) input.value = '';
    },
    restoreSaved() {
        this.preview = this.savedPreview;
        this.photoName = this.savedPreview ? 'Foto tersimpan' : '';
        this.clearInput();
    },
    onFile(event) {
        const file = event.target.files[0];
        if (file) {
            this.handleFile(file);
        } else {
            this.restoreSaved();
        }
    },
    onDrop(event) {
        this.dragOver = false;
        const file = event.dataTransfer.files[0];
        if (!file) return;
        // Teruskan berkas ke input file agar ikut terkirim saat formulir disubmit.
        const input = document.getElementById('foto-kegiatan');
        if (input) {
            const transfer = new DataTransfer();
            transfer.items.add(file);
            input.files = transfer.files;
        }
        this.handleFile(file);
    },
    removePhoto() {
        this.fileError = '';
        this.restoreSaved();
    },
}));

/* ---------- Pratinjau langsung pada formulir profil institusi ---------- */
Alpine.data('profilePreview', (initial = {}) => ({
    form: { ...initial },
}));

/* ---------- Formulir visi & misi: tambah/hapus poin sebelum disimpan ---------- */
Alpine.data('visionMissionForm', (initialVM = { vision: '', missions: [], values: [] }) => {
    const vm = JSON.parse(JSON.stringify(initialVM));
    return {
        form: {
            vision: vm.vision || '',
            missions: Array.isArray(vm.missions) && vm.missions.length ? vm.missions : [''],
            values: Array.isArray(vm.values) ? vm.values : [],
        },
        newMission: '',
        newValue: { title: '', description: '' },
        addMission() {
            const text = this.newMission.trim();
            if (!text) return;
            this.form.missions.push(text);
            this.newMission = '';
        },
        removeMission(index) {
            if (this.form.missions.length <= 1) {
                window.showToast('Misi institusi minimal berisi satu poin.', 'error');
                return;
            }
            this.form.missions.splice(index, 1);
        },
        addValue() {
            if (!this.newValue.title.trim() || !this.newValue.description.trim()) {
                window.showToast('Nama dan deskripsi nilai institusi wajib diisi.', 'error');
                return;
            }
            this.form.values.push({ title: this.newValue.title.trim(), description: this.newValue.description.trim() });
            this.newValue = { title: '', description: '' };
        },
        removeValue(index) {
            this.form.values.splice(index, 1);
        },
    };
});

/* ---------- Render ikon & pantau konten dinamis Alpine ---------- */
function refreshIconsDebounced() {
    if (refreshIconsDebounced.pending) return;
    refreshIconsDebounced.pending = true;
    window.requestAnimationFrame(() => {
        refreshIconsDebounced.pending = false;
        if (document.querySelector('[data-lucide]')) refreshLucideIcons();
    });
}

Alpine.start();
initLucideIcons();

const observer = new MutationObserver((mutations) => {
    for (const mutation of mutations) {
        for (const node of mutation.addedNodes) {
            if (node.nodeType === 1 && (node.matches('[data-lucide]') || node.querySelector('[data-lucide]'))) {
                refreshIconsDebounced();
                return;
            }
        }
    }
});
observer.observe(document.body, { childList: true, subtree: true });

window.refreshLucideIcons = refreshLucideIcons;
