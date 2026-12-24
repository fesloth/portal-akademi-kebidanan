@php
    $menu = [
        ['label' => 'Dashboard', 'icon' => 'layout-dashboard', 'route' => 'admin.dashboard', 'active' => request()->routeIs('admin.dashboard')],
        ['label' => 'Profil Institusi', 'icon' => 'building-2', 'route' => 'admin.profil', 'active' => request()->routeIs('admin.profil')],
        ['label' => 'Sambutan Direktur', 'icon' => 'message-square-quote', 'route' => 'admin.sambutan', 'active' => request()->routeIs('admin.sambutan')],
        ['label' => 'Visi & Misi', 'icon' => 'target', 'route' => 'admin.visi-misi', 'active' => request()->routeIs('admin.visi-misi')],
        ['label' => 'Program Studi', 'icon' => 'graduation-cap', 'route' => 'admin.program-studi', 'active' => request()->routeIs('admin.program-studi')],
        ['label' => 'Fasilitas', 'icon' => 'library', 'route' => 'admin.fasilitas', 'active' => request()->routeIs('admin.fasilitas')],
        ['label' => 'Berita', 'icon' => 'newspaper', 'route' => 'admin.berita', 'active' => request()->routeIs('admin.berita')],
        ['label' => 'Pengumuman', 'icon' => 'megaphone', 'route' => 'admin.pengumuman', 'active' => request()->routeIs('admin.pengumuman')],
        ['label' => 'Pengabdian Masyarakat', 'icon' => 'heart-handshake', 'route' => 'admin.pengabdian.index', 'active' => request()->routeIs('admin.pengabdian.*')],
    ];
@endphp
<!-- SIDEBAR -->
<aside id="admin-sidebar" aria-label="Navigasi Panel Administrator" :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-50 w-[264px] shrink-0 bg-light-secondary text-light-on-secondary border-r border-light-outline flex flex-col justify-between transition-transform duration-200 ease-out lg:translate-x-0">
  <div class="flex flex-col">
    <div class="px-gutter-lg pt-gutter-lg pb-gutter-md flex items-start justify-between gap-gutter-sm">
      <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-gutter-md rounded focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary-container">
        <span class="w-11 h-11 rounded-md bg-light-surface flex items-center justify-center shrink-0">
          <svg class="w-7 h-7" viewBox="0 0 36 36" fill="none" aria-hidden="true">
            <path d="M18 4L6 9.5V17.5C6 25.1 11.1 31.8 18 33.5C24.9 31.8 30 25.1 30 17.5V9.5L18 4Z" stroke="#B85C4B" stroke-width="2" fill="#FFF5EB"></path>
            <path d="M18 11C15.8 11 14 12.8 14 15C14 17.5 18 22 18 22C18 22 22 17.5 22 15C22 12.8 20.2 11 18 11Z" fill="#B85C4B"></path>
            <path d="M12.5 24.5C14.2 26.2 16 27 18 27C20 27 21.8 26.2 23.5 24.5" stroke="#70483D" stroke-width="2" stroke-linecap="round"></path>
          </svg>
        </span>
        <span class="flex flex-col">
          <span class="font-headline text-title-md text-light-on-secondary leading-tight">AKBIS Bina Sehat</span>
          <span class="font-body text-label-sm text-light-primary-container">Panel Administrator</span>
        </span>
      </a>
      <button type="button" @click="sidebarOpen = false" aria-label="Tutup menu navigasi" class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded-md text-light-on-secondary hover:bg-light-surface/10 transition-colors duration-state-change">
        <i data-lucide="x" class="icon icon-nav"></i>
      </button>
    </div>

    <div class="h-px bg-light-on-secondary/15 mx-gutter-md" aria-hidden="true"></div>

    <nav aria-label="Menu Administrator" class="px-gutter-md py-gutter-md flex flex-col gap-gutter-xs">
      @foreach ($menu as $item)
        <a href="{{ route($item['route']) }}" @if ($item['active']) aria-current="page" @endif class="admin-nav-link @if ($item['active']) is-active @endif" @click="sidebarOpen = false">
          <i data-lucide="{{ $item['icon'] }}" class="icon icon-nav"></i><span>{{ $item['label'] }}</span>
        </a>
      @endforeach
    </nav>
  </div>

  <div class="px-gutter-md py-gutter-md border-t border-light-on-secondary/15 flex flex-col gap-gutter-xs">
    <a href="{{ route('home') }}" class="admin-nav-link" target="_blank" rel="noopener">
      <i data-lucide="external-link" class="icon icon-nav"></i><span>Lihat Website</span>
    </a>
    <button type="button" @click="openLogout()" class="admin-nav-link w-full text-left">
      <i data-lucide="log-out" class="icon icon-nav"></i><span>Keluar</span>
    </button>
  </div>
</aside>
