@php
    $isHome = request()->routeIs('home');
    $activeBeranda = $isHome;
    $activeProfil = request()->routeIs('profil');
    $activeProdi = request()->routeIs('program-studi');
    $activeFasilitas = request()->routeIs('fasilitas');
    $activeInformasi = request()->routeIs('berita.*') || request()->routeIs('pengumuman');
    $activePengabdian = request()->routeIs('pengabdian.*');
    $activeKontak = request()->routeIs('kontak');
@endphp
<!-- NAVIGATION BAR -->
<header data-site-header class="sticky top-0 z-40 bg-light-surface-container border-b border-light-outline-variant shadow-[0_4px_20px_rgba(48,37,32,0.04)]" x-data="{ mobileOpen: false }" @keydown.escape.window="mobileOpen = false" @resize.window="if (window.innerWidth >= 1024) mobileOpen = false">
  <div class="max-w-[1240px] mx-auto px-gutter-lg lg:px-page-margin py-gutter-md lg:py-gutter-lg flex items-center justify-between gap-gutter-md lg:gap-gutter-lg">
    <a href="{{ $isHome ? '#beranda' : route('home') }}" class="flex items-center gap-gutter-md shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary rounded" aria-label="{{ $profile->short_name ?: $profile->name }} — Beranda">
      <div class="w-11 h-11 rounded-md bg-light-secondary-container border border-light-outline-variant flex items-center justify-center shrink-0">
        <svg class="w-7 h-7" viewBox="0 0 36 36" fill="none" aria-hidden="true">
          <path d="M18 4L6 9.5V17.5C6 25.1 11.1 31.8 18 33.5C24.9 31.8 30 25.1 30 17.5V9.5L18 4Z" stroke="#B85C4B" stroke-width="2" fill="#FFF5EB"></path>
          <path d="M18 11C15.8 11 14 12.8 14 15C14 17.5 18 22 18 22C18 22 22 17.5 22 15C22 12.8 20.2 11 18 11Z" fill="#B85C4B"></path>
          <path d="M12.5 24.5C14.2 26.2 16 27 18 27C20 27 21.8 26.2 23.5 24.5" stroke="#70483D" stroke-width="2" stroke-linecap="round"></path>
        </svg>
      </div>
      <div class="flex flex-col">
        <span class="font-headline text-title-md text-light-on-surface leading-tight">{{ $profile->short_name ?: $profile->name }}</span>
        <span class="hidden sm:block font-body text-label-sm text-light-on-surface-variant">{{ $profile->name }}</span>
      </div>
    </a>

    <nav aria-label="Navigasi Utama" class="hidden lg:flex items-center gap-gutter-md xl:gap-gutter-lg">
      @if ($isHome)
        <a href="#beranda" data-nav-target="beranda" class="nav-link font-body text-label-lg shrink-0">Beranda</a>
        <a href="#sambutan" data-nav-target="profil" class="nav-link font-body text-label-lg shrink-0">Profil</a>
        <a href="#program-studi" data-nav-target="program-studi" class="nav-link font-body text-label-lg shrink-0">Program Studi</a>
        <a href="#fasilitas" data-nav-target="fasilitas" class="nav-link font-body text-label-lg shrink-0">Fasilitas</a>
      @else
        <a href="{{ route('home') }}" class="nav-link font-body text-label-lg shrink-0">Beranda</a>
        <a href="{{ route('profil') }}" @if ($activeProfil) aria-current="page" @endif class="nav-link font-body text-label-lg shrink-0 @if ($activeProfil) is-active @endif">Profil</a>
        <a href="{{ route('program-studi') }}" @if ($activeProdi) aria-current="page" @endif class="nav-link font-body text-label-lg shrink-0 @if ($activeProdi) is-active @endif">Program Studi</a>
        <a href="{{ route('fasilitas') }}" @if ($activeFasilitas) aria-current="page" @endif class="nav-link font-body text-label-lg shrink-0 @if ($activeFasilitas) is-active @endif">Fasilitas</a>
      @endif

      <div class="relative flex items-center gap-2" x-data="{ open: false }" @click.outside="open = false" @keydown.escape="open = false">
        <a href="{{ $isHome ? '#berita' : route('berita.index') }}" @if ($isHome) data-nav-target="informasi" @endif @if (! $isHome && $activeInformasi) aria-current="page" @endif class="nav-link font-body text-label-lg shrink-0 @if (! $isHome && $activeInformasi) is-active @endif">Informasi</a>
        <button type="button" @click="open = !open" :aria-expanded="open.toString()" aria-haspopup="true" aria-label="Buka submenu Informasi" class="inline-flex items-center justify-center w-6 h-6 rounded text-light-on-surface-variant hover:text-light-primary hover:bg-light-secondary-container transition-colors">
          <span class="inline-flex items-center justify-center transition-transform" :class="open ? 'rotate-180' : ''"><i data-lucide="chevron-down" class="icon icon-nav"></i></span>
        </button>
        <div x-show="open" x-transition.origin.top.left x-cloak class="absolute left-0 top-full mt-2 w-52 rounded-lg border border-light-outline-variant bg-light-surface-container shadow-[0_10px_30px_rgba(48,37,32,0.12)] py-2 z-50">
          <a href="{{ route('berita.index') }}" class="block px-4 py-2 font-body text-label-lg text-light-on-surface hover:bg-light-secondary-container hover:text-light-primary transition-colors">Berita</a>
          <a href="{{ route('pengumuman') }}" class="block px-4 py-2 font-body text-label-lg text-light-on-surface hover:bg-light-secondary-container hover:text-light-primary transition-colors">Pengumuman</a>
        </div>
      </div>

      @if ($isHome)
        <a href="#pengabdian" data-nav-target="pengabdian" class="nav-link font-body text-label-lg shrink-0">Pengabdian Masyarakat</a>
        <a href="#kontak" data-nav-target="kontak" class="nav-link font-body text-label-lg shrink-0">Kontak</a>
      @else
        <a href="{{ route('pengabdian.index') }}" @if ($activePengabdian) aria-current="page" @endif class="nav-link font-body text-label-lg shrink-0 @if ($activePengabdian) is-active @endif">Pengabdian Masyarakat</a>
        <a href="{{ route('kontak') }}" @if ($activeKontak) aria-current="page" @endif class="nav-link font-body text-label-lg shrink-0 @if ($activeKontak) is-active @endif">Kontak</a>
      @endif
    </nav>

    <button type="button" @click="mobileOpen = !mobileOpen" :aria-expanded="mobileOpen.toString()" aria-controls="mobile-nav" :aria-label="mobileOpen ? 'Tutup menu navigasi' : 'Buka menu navigasi'" class="lg:hidden inline-flex items-center justify-center w-11 h-11 rounded-md border border-light-outline-variant bg-light-surface text-light-on-surface hover:bg-light-secondary-container transition-colors duration-state-change">
      <span x-show="!mobileOpen" class="inline-flex items-center justify-center"><i data-lucide="menu" class="icon icon-nav"></i></span>
      <span x-show="mobileOpen" x-cloak class="inline-flex items-center justify-center"><i data-lucide="x" class="icon icon-nav"></i></span>
    </button>
  </div>

  <nav id="mobile-nav" aria-label="Navigasi Mobile" x-show="mobileOpen" x-cloak x-transition.origin.top class="lg:hidden bg-light-surface-container border-t border-light-outline-variant px-gutter-lg py-gutter-md flex flex-col gap-2 max-h-[75vh] overflow-y-auto">
    @if ($isHome)
      <a href="#beranda" data-nav-target="beranda" @click="mobileOpen = false" class="nav-link-mobile font-body text-label-lg">Beranda</a>
      <a href="#sambutan" data-nav-target="profil" @click="mobileOpen = false" class="nav-link-mobile font-body text-label-lg">Profil</a>
      <a href="#program-studi" data-nav-target="program-studi" @click="mobileOpen = false" class="nav-link-mobile font-body text-label-lg">Program Studi</a>
      <a href="#fasilitas" data-nav-target="fasilitas" @click="mobileOpen = false" class="nav-link-mobile font-body text-label-lg">Fasilitas</a>
      <a href="#berita" data-nav-target="informasi" @click="mobileOpen = false" class="nav-link-mobile font-body text-label-lg">Informasi</a>
      <a href="#pengabdian" data-nav-target="pengabdian" @click="mobileOpen = false" class="nav-link-mobile font-body text-label-lg">Pengabdian Masyarakat</a>
      <a href="#kontak" data-nav-target="kontak" @click="mobileOpen = false" class="nav-link-mobile font-body text-label-lg">Kontak</a>
    @else
      <a href="{{ route('home') }}" @click="mobileOpen = false" class="nav-link-mobile font-body text-label-lg">Beranda</a>
      <a href="{{ route('profil') }}" @if ($activeProfil) aria-current="page" @endif @click="mobileOpen = false" class="nav-link-mobile font-body text-label-lg @if ($activeProfil) is-active @endif">Profil</a>
      <a href="{{ route('program-studi') }}" @if ($activeProdi) aria-current="page" @endif @click="mobileOpen = false" class="nav-link-mobile font-body text-label-lg @if ($activeProdi) is-active @endif">Program Studi</a>
      <a href="{{ route('fasilitas') }}" @if ($activeFasilitas) aria-current="page" @endif @click="mobileOpen = false" class="nav-link-mobile font-body text-label-lg @if ($activeFasilitas) is-active @endif">Fasilitas</a>
      <a href="{{ route('berita.index') }}" @if ($activeInformasi) aria-current="page" @endif @click="mobileOpen = false" class="nav-link-mobile font-body text-label-lg @if ($activeInformasi) is-active @endif">Informasi</a>
      <a href="{{ route('pengabdian.index') }}" @if ($activePengabdian) aria-current="page" @endif @click="mobileOpen = false" class="nav-link-mobile font-body text-label-lg @if ($activePengabdian) is-active @endif">Pengabdian Masyarakat</a>
      <a href="{{ route('kontak') }}" @if ($activeKontak) aria-current="page" @endif @click="mobileOpen = false" class="nav-link-mobile font-body text-label-lg @if ($activeKontak) is-active @endif">Kontak</a>
      <div class="mt-2 pt-2 border-t border-light-outline-variant flex flex-col gap-2">
        <span class="px-3 font-body text-label-sm text-light-on-surface-variant">Informasi</span>
        <a href="{{ route('berita.index') }}" @click="mobileOpen = false" class="nav-link-mobile font-body text-label-lg @if (request()->routeIs('berita.*')) is-active @endif" @if (request()->routeIs('berita.*')) aria-current="page" @endif>Berita</a>
        <a href="{{ route('pengumuman') }}" @click="mobileOpen = false" class="nav-link-mobile font-body text-label-lg @if (request()->routeIs('pengumuman')) is-active @endif" @if (request()->routeIs('pengumuman')) aria-current="page" @endif>Pengumuman</a>
      </div>
    @endif
  </nav>
</header>
