<!-- MODAL KONFIRMASI KELUAR -->
<x-admin.modal show="logoutOpen" max-width="max-w-md" labelled-by="logout-modal-title">
  <div class="flex items-start gap-gutter-md">
    <span class="w-12 h-12 rounded-full bg-light-secondary-container text-light-primary flex items-center justify-center shrink-0">
      <i data-lucide="log-out" class="icon icon-card"></i>
    </span>
    <div class="flex flex-col gap-gutter-xs">
      <h2 id="logout-modal-title" class="font-headline text-title-lg text-light-on-surface">Konfirmasi Keluar</h2>
      <p class="font-body text-body-md text-light-on-surface-variant">Anda yakin ingin keluar dari panel administrator AKBIS? Anda perlu masuk kembali untuk mengelola konten website.</p>
    </div>
  </div>
  <div class="flex flex-wrap items-center justify-end gap-gutter-sm">
    <button type="button" @click="logoutOpen = false" class="btn btn-ghost">Batal</button>
    <form method="POST" action="{{ route('admin.logout') }}" class="inline-flex">
      @csrf
      <button type="submit" class="btn btn-primary">
        <i data-lucide="log-out" class="icon icon-button"></i><span>Ya, Keluar</span>
      </button>
    </form>
  </div>
</x-admin.modal>
