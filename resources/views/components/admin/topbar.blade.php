@props(['breadcrumb' => 'Dashboard'])
@php
    // Data pengguna diambil dari sesi autentikasi Laravel yang sedang aktif.
    $user = auth()->user();
    $userName = $user?->name ?? 'Administrator';
    $userEmail = $user?->email ?? '';
    $userInitials = $user?->initials() ?? 'AD';
@endphp
<!-- TOPBAR -->
<header class="sticky top-0 z-30 bg-light-surface-container border-b border-light-outline-variant shadow-[0_4px_20px_rgba(48,37,32,0.04)]">
  <div class="px-gutter-md lg:px-gutter-xl py-gutter-md flex items-center justify-between gap-gutter-md">
    <div class="flex items-center gap-gutter-md min-w-0">
      <button
        type="button"
        @click="sidebarOpen = !sidebarOpen"
        aria-controls="admin-sidebar"
        :aria-expanded="sidebarOpen.toString()"
        aria-label="Buka menu navigasi"
        class="lg:hidden inline-flex items-center justify-center w-11 h-11 rounded-md bg-light-secondary-container text-light-primary border border-light-outline-variant hover:bg-light-primary-container transition-colors duration-state-change shrink-0"
      >
        <i data-lucide="menu" class="icon icon-nav"></i>
      </button>
      <x-admin.breadcrumb :current="$breadcrumb" />
    </div>

    <div class="relative shrink-0" x-data="{ open: false }" @click.outside="open = false" @keydown.escape="open = false">
      <button
        type="button"
        @click="open = !open"
        :aria-expanded="open.toString()"
        aria-haspopup="true"
        aria-label="Menu pengguna {{ $userName }}"
        class="inline-flex items-center gap-gutter-sm pl-2 pr-3 py-1.5 rounded-full border border-light-outline-variant bg-light-surface hover:bg-light-surface-container-low transition-colors duration-state-change"
      >
        <span class="w-9 h-9 rounded-full bg-light-primary text-light-on-primary font-body text-label-lg inline-flex items-center justify-center shrink-0" aria-hidden="true">{{ $userInitials }}</span>
        <span class="hidden md:flex flex-col text-left leading-tight">
          <span class="font-body text-label-lg text-light-on-surface">{{ $userName }}</span>
          <span class="font-body text-label-sm text-light-on-surface-variant">{{ $userEmail }}</span>
        </span>
        <span class="inline-flex items-center justify-center text-light-on-surface-variant transition-transform" :class="open ? 'rotate-180' : ''">
          <i data-lucide="chevron-down" class="icon icon-nav"></i>
        </span>
      </button>

      <div x-show="open" x-cloak x-transition.origin.top.right class="absolute right-0 top-full mt-2 w-56 rounded-xl border border-light-outline-variant bg-light-surface-container shadow-[0_14px_36px_rgba(48,37,32,0.16)] py-2 z-50">
        <div class="px-4 pb-2 pt-1 border-b border-light-outline-variant">
          <p class="font-body text-label-lg text-light-on-surface">{{ $userName }}</p>
          <p class="font-body text-label-sm text-light-on-surface-variant break-all">{{ $userEmail }}</p>
        </div>
        <a href="{{ route('home') }}" target="_blank" rel="noopener" class="mt-2 mx-2 px-3 py-2 rounded-lg inline-flex items-center gap-2 w-[calc(100%-16px)] font-body text-label-lg text-light-on-surface hover:bg-light-secondary-container hover:text-light-primary transition-colors">
          <i data-lucide="external-link" class="icon icon-button"></i><span>Lihat Website</span>
        </a>
        <button type="button" @click="openLogout()" class="mx-2 px-3 py-2 rounded-lg inline-flex items-center gap-2 w-[calc(100%-16px)] font-body text-label-lg text-light-primary hover:bg-light-secondary-container transition-colors">
          <i data-lucide="log-out" class="icon icon-button"></i><span>Keluar</span>
        </button>
      </div>
    </div>
  </div>
</header>
