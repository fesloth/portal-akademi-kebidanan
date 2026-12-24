@if (session('success'))
  <div id="notif-success" role="status" x-data="{ show: true }" x-show="show" class="rounded-lg px-gutter-md py-gutter-sm bg-light-secondary-container border border-light-outline-variant flex items-start sm:items-center justify-between gap-gutter-md">
    <div class="flex items-start sm:items-center gap-gutter-sm min-w-0">
      <div class="w-8 h-8 rounded-full bg-light-secondary text-light-on-secondary flex items-center justify-center shrink-0"><i data-lucide="circle-check" class="icon icon-button"></i></div>
      <div class="flex flex-col sm:flex-row sm:items-center gap-2 min-w-0">
        <span class="font-body text-label-lg text-light-secondary shrink-0">Berhasil:</span>
        <span id="notif-success-text" class="font-body text-body-md text-light-on-secondary-container">{{ session('success') }}</span>
      </div>
    </div>
    <button type="button" @click="show = false" aria-label="Tutup notifikasi berhasil" class="w-8 h-8 rounded-md inline-flex items-center justify-center text-light-secondary hover:bg-light-surface/60 transition-colors shrink-0"><i data-lucide="x" class="icon icon-button"></i></button>
  </div>
@endif

@if (session('error'))
  <div id="notif-error" role="alert" x-data="{ show: true }" x-show="show" class="rounded-lg px-gutter-md py-gutter-sm bg-terracotta-soft border border-light-primary-container flex items-start sm:items-center justify-between gap-gutter-md">
    <div class="flex items-start sm:items-center gap-gutter-sm min-w-0">
      <div class="w-8 h-8 rounded-full bg-light-primary text-light-on-primary flex items-center justify-center shrink-0"><i data-lucide="circle-alert" class="icon icon-button"></i></div>
      <div class="flex flex-col sm:flex-row sm:items-center gap-2 min-w-0">
        <span class="font-body text-label-lg text-light-primary shrink-0">Gagal Memproses:</span>
        <span id="notif-error-text" class="font-body text-body-md text-light-on-primary-container">{{ session('error') }}</span>
      </div>
    </div>
    <button type="button" @click="show = false" aria-label="Tutup notifikasi gagal" class="w-8 h-8 rounded-md inline-flex items-center justify-center text-light-primary hover:bg-light-surface/60 transition-colors shrink-0"><i data-lucide="x" class="icon icon-button"></i></button>
  </div>
@endif
