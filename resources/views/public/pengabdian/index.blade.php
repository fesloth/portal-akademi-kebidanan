@extends('layouts.public')

@section('title', 'Pengabdian Masyarakat — Akademi Kebidanan Bina Sehat (AKBIS)')

@section('content')
<!-- BREADCRUMB -->
      <div class="bg-light-surface border-b border-light-outline-variant">
        <div class="max-w-[1240px] mx-auto px-gutter-lg lg:px-page-margin py-gutter-md">
          <nav aria-label="Breadcrumb" class="flex items-center gap-2 flex-wrap">
            <a href="{{ route('home') }}" class="font-body text-label-sm text-light-on-surface-variant hover:text-light-primary transition-colors duration-state-change">Beranda</a>
            <span class="font-body text-label-sm text-light-outline" aria-hidden="true">/</span>
            <span aria-current="page" class="font-body text-label-sm text-light-primary">Pengabdian Masyarakat</span>
          </nav>
        </div>
      </div>

      <!-- PAGE HERO -->
      <section id="pengabdian-hero" class="bg-peach-soft py-section-sm lg:py-section-md border-b border-light-outline-variant">
        <div class="max-w-[1240px] mx-auto px-gutter-lg lg:px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-center">
          <div class="lg:col-span-6 flex flex-col gap-gutter-md">
            <span class="self-start inline-flex items-center gap-2 px-gutter-md py-gutter-xs rounded-full bg-light-surface-container border border-light-outline-variant text-light-primary font-body text-label-sm">
              <i data-lucide="heart-handshake" class="icon icon-button"></i>
              <span>Tridharma Perguruan Tinggi • AKBIS</span>
            </span>

            <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-light-on-surface text-balance">Pengabdian Masyarakat</h1>

            <p class="font-body text-body-lg text-light-on-surface-variant max-w-prose text-pretty leading-relaxed">
              Wujud nyata kepedulian Akademi Kebidanan Bina Sehat dalam meningkatkan kualitas kesehatan masyarakat.
            </p>

            <div class="grid grid-cols-3 gap-gutter-sm lg:gap-gutter-md pt-gutter-sm border-t border-light-outline-variant">
              <div class="flex flex-col">
                <span class="font-headline text-title-lg text-light-primary tabular-nums">24+</span>
                <span class="font-body text-label-sm text-light-on-surface-variant">Desa Binaan</span>
              </div>
              <div class="flex flex-col">
                <span class="font-headline text-title-lg text-light-primary tabular-nums">1.450+</span>
                <span class="font-body text-label-sm text-light-on-surface-variant">Warga Terlayani</span>
              </div>
              <div class="flex flex-col">
                <span class="font-headline text-title-lg text-light-primary tabular-nums">18</span>
                <span class="font-body text-label-sm text-light-on-surface-variant">Program Tahunan</span>
              </div>
            </div>
          </div>

          <div class="lg:col-span-6">
            <div class="bg-light-surface-container p-gutter-sm lg:p-gutter-md rounded-xl border border-light-outline-variant shadow-[0_14px_40px_rgba(48,37,32,0.08)] flex flex-col gap-2">
              <img src="/assets/images/ks-hero.png" alt="Tim dosen dan mahasiswi AKBIS Bina Sehat melaksanakan pengabdian masyarakat bersama warga" class="w-full h-[220px] lg:h-[340px] object-cover rounded-lg">
              <div class="px-gutter-xs py-gutter-xs flex items-center justify-between gap-gutter-sm">
                <span class="font-body text-label-sm text-light-on-surface-variant">Pendampingan Kesehatan Ibu, Anak &amp; Keluarga</span>
                <span class="font-body text-label-sm text-light-primary tabular-nums shrink-0">DI Yogyakarta</span>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- SEARCH, FILTER & GRID -->
      <section id="daftar-kegiatan" class="bg-light-surface py-section-md lg:py-section-lg">
        <div class="max-w-[1240px] mx-auto px-gutter-lg lg:px-page-margin flex flex-col gap-gutter-xl">

          <!-- FORM PENCARIAN & FILTER -->
          <form method="GET" action="{{ route('pengabdian.index') }}" class="bg-light-surface-container rounded-xl p-gutter-md lg:p-gutter-lg border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col gap-gutter-md">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-md items-end">
              <div class="lg:col-span-5 flex flex-col gap-2">
                <label for="activity-search" class="font-body text-label-sm text-light-on-surface-variant">Pencarian Kegiatan</label>
                <div class="relative">
                  <i data-lucide="search" class="icon icon-card"></i>
                  <input id="activity-search" name="q" type="search" value="{{ $search }}" placeholder="Cari kegiatan..." class="w-full min-h-[44px] pl-10 pr-gutter-md py-gutter-sm rounded border border-light-outline bg-light-surface text-light-on-surface placeholder:text-light-on-surface-variant font-body text-body-md focus:border-light-primary focus:ring-2 focus:ring-light-primary-container">
                </div>
              </div>

              <div class="lg:col-span-4 flex flex-col gap-2">
                <label for="activity-category" class="font-body text-label-sm text-light-on-surface-variant">Kategori Kegiatan</label>
                <select id="activity-category" name="kategori" class="w-full min-h-[44px] px-gutter-md py-gutter-sm rounded border border-light-outline bg-light-surface text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-2 focus:ring-light-primary-container">
                  <option value="">Semua Kategori</option>
                  @foreach ($categories as $category)
                    <option value="{{ $category }}" @selected($categoryFilter === $category)>{{ $category }}</option>
                  @endforeach
                </select>
              </div>

              <div class="lg:col-span-3 flex flex-col sm:flex-row gap-gutter-sm">
                <button type="submit" class="flex-1 min-h-[44px] inline-flex items-center justify-center gap-2 px-gutter-lg py-gutter-sm rounded bg-light-primary text-light-on-primary font-body text-label-lg hover:bg-light-secondary transition-colors duration-state-change">
                  <i data-lucide="sliders-horizontal" class="icon icon-button"></i>
                  <span>Filter</span>
                </button>
                <a href="{{ route('pengabdian.index') }}" class="flex-1 min-h-[44px] inline-flex items-center justify-center gap-2 px-gutter-md py-gutter-sm rounded border border-light-secondary bg-light-surface text-light-secondary font-body text-label-lg hover:bg-light-secondary-container transition-colors duration-state-change">
                  <span>Reset Filter</span>
                </a>
              </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-gutter-sm pt-gutter-sm border-t border-light-outline-variant">
              <p class="font-body text-body-md text-light-on-surface-variant" aria-live="polite">
                @if ($activities->total() > 0)
                  Menampilkan <span class="text-light-on-surface tabular-nums">{{ $activities->firstItem() }}–{{ $activities->lastItem() }}</span> dari <span class="text-light-on-surface tabular-nums">{{ $activities->total() }}</span> kegiatan pengabdian masyarakat
                @else
                  Menampilkan <span class="text-light-on-surface tabular-nums">0</span> kegiatan pengabdian masyarakat
                @endif
              </p>
              <span class="font-body text-label-sm text-light-primary">Periode Akademik 2026</span>
            </div>
          </form>

          <!-- EMPTY STATE -->
          @if ($activities->isEmpty())
            <div id="kegiatan-kosong" class="bg-light-surface-container rounded-xl p-gutter-xl border border-light-outline-variant text-center flex flex-col items-center gap-gutter-md">
              <div class="w-12 h-12 rounded-full bg-light-secondary-container text-light-primary flex items-center justify-center">
                <i data-lucide="search-x" class="icon icon-feature"></i>
              </div>
              @if ($search !== '' || $categoryFilter !== '')
                <h2 class="font-headline text-title-lg text-light-on-surface">Kegiatan Tidak Ditemukan</h2>
                <p class="font-body text-body-md text-light-on-surface-variant max-w-md">Tidak ada kegiatan yang sesuai dengan kata kunci atau kategori yang dipilih. Silakan atur ulang filter untuk melihat seluruh kegiatan.</p>
                <a href="{{ route('pengabdian.index') }}" class="min-h-[44px] inline-flex items-center justify-center gap-2 px-gutter-lg py-gutter-sm rounded bg-light-primary text-light-on-primary font-body text-label-lg hover:bg-light-secondary transition-colors duration-state-change">
                  <i data-lucide="rotate-ccw" class="icon icon-button"></i>
                  <span>Reset Filter</span>
                </a>
              @else
                <h2 class="font-headline text-title-lg text-light-on-surface">Belum Ada Kegiatan</h2>
                <p class="font-body text-body-md text-light-on-surface-variant max-w-md">Belum ada kegiatan pengabdian masyarakat yang dipublikasikan. Silakan kembali lagi nanti.</p>
              @endif
            </div>
          @else
            <!-- GRID KEGIATAN -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
              @foreach ($activities as $activity)
                <article class="bg-light-surface-container rounded-xl overflow-hidden border border-light-outline-variant shadow-[0_10px_30px_rgba(48,37,32,0.07)] flex flex-col justify-between h-full transition-transform duration-state-change ease-state-change hover:-translate-y-0.5">
                  <div>
                    <img src="{{ $activity->imageUrl() }}" alt="{{ $activity->title }} — kegiatan pengabdian masyarakat AKBIS" class="w-full h-52 object-cover" loading="lazy">
                    <div class="p-gutter-lg flex flex-col gap-gutter-sm">
                      <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="inline-flex items-center px-gutter-md py-gutter-xs rounded-full bg-light-primary-container text-light-on-primary-container font-body text-label-sm">{{ $activity->category }}</span>
                      </div>
                      <h2 class="font-headline text-title-lg text-light-on-surface">{{ $activity->title }}</h2>
                      <div class="flex flex-col gap-2">
                        <div class="inline-flex items-center gap-2 text-light-on-surface-variant">
                          <i data-lucide="calendar-days" class="icon icon-button"></i>
                          <span class="font-body text-label-sm tabular-nums">{{ $activity->formattedEventDate() }}</span>
                        </div>
                        <div class="inline-flex items-center gap-2 text-light-secondary">
                          <i data-lucide="map-pin" class="icon icon-button"></i>
                          <span class="font-body text-label-sm">{{ $activity->location }}</span>
                        </div>
                      </div>
                      <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $activity->excerpt() }}</p>
                    </div>
                  </div>
                  <footer class="px-gutter-lg pb-gutter-lg pt-gutter-sm border-t border-light-outline-variant flex items-center justify-between gap-gutter-sm">
                    <span class="font-body text-label-sm text-light-on-surface-variant">{{ $activity->organizer }}</span>
                    <a href="{{ route('pengabdian.show', $activity->slug) }}" class="min-h-[44px] inline-flex items-center gap-2 text-light-primary font-body text-label-lg hover:text-light-secondary transition-colors duration-state-change shrink-0">
                      <span>Lihat Detail</span>
                      <i data-lucide="arrow-right" class="icon icon-button"></i>
                    </a>
                  </footer>
                </article>
              @endforeach
            </div>

            <!-- PAGINATION -->
            @if ($activities->hasPages())
              <div class="pt-gutter-sm">
                {{ $activities->links('partials.pagination') }}
              </div>
            @endif
          @endif

        </div>
      </section>
@endsection
