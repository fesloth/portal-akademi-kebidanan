@extends('layouts.public')

@section('title', 'Berita Terkini — Akademi Kebidanan Bina Sehat (AKBIS)')

@section('content')
<!-- BREADCRUMB -->
      <div class="bg-light-surface border-b border-light-outline-variant">
        <div class="max-w-[1240px] mx-auto px-gutter-lg lg:px-page-margin py-gutter-md">
          <nav aria-label="Breadcrumb" class="flex items-center gap-2 flex-wrap">
            <a href="{{ route('home') }}" class="font-body text-label-sm text-light-on-surface-variant hover:text-light-primary transition-colors duration-state-change">Beranda</a>
            <span class="font-body text-label-sm text-light-outline" aria-hidden="true">/</span>
            <span aria-current="page" class="font-body text-label-sm text-light-primary">Berita</span>
          </nav>
        </div>
      </div>

      <!-- PAGE HERO -->
      <section class="bg-peach-soft py-section-sm lg:py-section-md border-b border-light-outline-variant">
        <div class="max-w-[1240px] mx-auto px-gutter-lg lg:px-page-margin grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-center">
          <div class="lg:col-span-8 flex flex-col gap-gutter-md">
            <span class="self-start inline-flex items-center gap-2 px-gutter-md py-gutter-xs rounded-full bg-light-surface-container border border-light-outline-variant text-light-primary font-body text-label-sm">
              <i data-lucide="megaphone" class="icon icon-button"></i>
              <span>Kabar Kampus</span>
            </span>
            <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-light-on-surface text-balance">Berita Terkini</h1>
            <p class="font-body text-body-lg text-light-on-surface-variant max-w-prose text-pretty leading-relaxed">Ikuti kabar terbaru seputar kegiatan akademik, prestasi mahasiswi, kerja sama, dan aktivitas kampus Akademi Kebidanan Bina Sehat.</p>
            <div class="flex flex-wrap items-center gap-gutter-sm pt-gutter-xs">
              <span class="inline-flex items-center gap-2 px-gutter-md py-gutter-xs rounded-full bg-light-surface-container border border-light-outline-variant text-light-primary font-body text-label-sm">
                <i data-lucide="calendar-days" class="icon icon-button"></i>
                <span>Periode Akademik 2026/2027</span>
              </span>
            </div>
          </div>
          <div class="lg:col-span-4">
            <div class="bg-light-surface-container rounded-xl border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] p-gutter-lg flex flex-col gap-gutter-md">
              <div class="w-12 h-12 rounded-md bg-light-primary-container text-light-on-primary-container flex items-center justify-center">
                <i data-lucide="megaphone" class="icon icon-feature"></i>
              </div>
              <p class="font-headline text-title-lg text-light-on-surface leading-snug">Mewujudkan Bidan Profesional, Peduli, dan Berintegritas.</p>
              <p class="font-body text-body-md text-light-on-surface-variant">Akademi Kebidanan Bina Sehat (AKBIS) — Pendidikan vokasi kebidanan di Yogyakarta.</p>
            </div>
          </div>
        </div>
      </section>

      <!-- DAFTAR BERITA -->
      <section class="bg-light-surface py-section-md lg:py-section-lg">
        <div class="max-w-[1240px] mx-auto px-gutter-lg lg:px-page-margin flex flex-col gap-gutter-xl" x-data="newsList({{ Js::from($news) }})" x-cloak>

          <!-- PENCARIAN & FILTER -->
          <form class="bg-light-surface-container rounded-xl p-gutter-md lg:p-gutter-lg border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col gap-gutter-md" @submit.prevent>
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-md items-end">
              <div class="lg:col-span-6 flex flex-col gap-2">
                <label for="news-search" class="font-body text-label-sm text-light-on-surface-variant">Cari Berita</label>
                <div class="relative">
                  <i data-lucide="search" class="icon icon-card"></i>
                  <input id="news-search" type="search" x-model="search" @input="visibleCount = 3" placeholder="Cari judul berita..." class="w-full min-h-[44px] pl-10 pr-gutter-md py-gutter-sm rounded border border-light-outline bg-light-surface text-light-on-surface placeholder:text-light-on-surface-variant font-body text-body-md focus:border-light-primary focus:ring-2 focus:ring-light-primary-container">
                </div>
              </div>
              <div class="lg:col-span-4 flex flex-col gap-2">
                <label for="news-category" class="font-body text-label-sm text-light-on-surface-variant">Kategori Berita</label>
                <select id="news-category" x-model="category" @change="visibleCount = 3" class="w-full min-h-[44px] px-gutter-md py-gutter-sm rounded border border-light-outline bg-light-surface text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-2 focus:ring-light-primary-container">
                  <option value="all">Semua Kategori</option>
                  <template x-for="cat in categories" :key="cat">
                    <option :value="cat" x-text="cat"></option>
                  </template>
                </select>
              </div>
              <div class="lg:col-span-2 flex flex-col gap-2">
                <span class="font-body text-label-sm text-light-on-surface-variant invisible hidden lg:block" aria-hidden="true">Aksi</span>
                <button type="button" @click="reset()" class="w-full min-h-[44px] inline-flex items-center justify-center gap-2 px-gutter-md py-gutter-sm rounded border border-light-secondary bg-light-surface text-light-secondary font-body text-label-lg hover:bg-light-secondary-container transition-colors duration-state-change">
                  <i data-lucide="rotate-ccw" class="icon icon-button"></i>
                  <span>Reset Filter</span>
                </button>
              </div>
            </div>
            <div class="flex flex-wrap items-center justify-between gap-gutter-sm pt-gutter-sm border-t border-light-outline-variant">
              <p class="font-body text-body-md text-light-on-surface-variant" aria-live="polite">
                Menampilkan <span class="text-light-on-surface tabular-nums" x-text="visibleItems.length"></span> dari <span class="text-light-on-surface tabular-nums" x-text="filtered.length"></span> berita
              </p>
              <span class="font-body text-label-sm text-light-primary">Kabar Kampus AKBIS</span>
            </div>
          </form>

          <!-- EMPTY STATE -->
          <div x-show="filtered.length === 0" class="bg-light-surface-container rounded-xl p-gutter-xl border border-light-outline-variant text-center flex flex-col items-center gap-gutter-md">
            <div class="w-12 h-12 rounded-full bg-light-secondary-container text-light-primary flex items-center justify-center">
              <i data-lucide="search-x" class="icon icon-feature"></i>
            </div>
            <h2 class="font-headline text-title-lg text-light-on-surface">Berita Tidak Ditemukan</h2>
            <p class="font-body text-body-md text-light-on-surface-variant max-w-md">Tidak ada berita yang sesuai dengan kata kunci atau kategori yang dipilih. Silakan atur ulang filter untuk melihat seluruh berita.</p>
            <button type="button" @click="reset()" class="min-h-[44px] inline-flex items-center justify-center gap-2 px-gutter-lg py-gutter-sm rounded bg-light-primary text-light-on-primary font-body text-label-lg hover:bg-light-secondary transition-colors duration-state-change">
              <i data-lucide="rotate-ccw" class="icon icon-button"></i>
              <span>Reset Filter</span>
            </button>
          </div>

          <!-- GRID BERITA -->
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch" x-show="filtered.length > 0">
            <template x-for="item in visibleItems" :key="item.slug">
              <article class="bg-light-surface-container rounded-xl overflow-hidden border border-light-outline-variant shadow-[0_10px_30px_rgba(48,37,32,0.07)] flex flex-col justify-between h-full transition-transform duration-state-change ease-state-change hover:-translate-y-0.5">
                <div>
                  <a :href="'{{ url('/berita') }}/' + item.slug" class="block" tabindex="-1" aria-hidden="true">
                    <img :src="item.image" :alt="item.imageAlt" class="w-full h-52 object-cover" loading="lazy">
                  </a>
                  <div class="p-gutter-lg flex flex-col gap-gutter-sm">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                      <span class="inline-flex items-center px-gutter-md py-gutter-xs rounded-full bg-light-primary-container text-light-on-primary-container font-body text-label-sm" x-text="item.category"></span>
                      <span class="inline-flex items-center gap-2 font-body text-label-sm text-light-on-surface-variant tabular-nums">
                        <i data-lucide="calendar-days" class="icon icon-card"></i>
                        <span x-text="item.date"></span>
                      </span>
                    </div>
                    <h2 class="font-headline text-title-lg text-light-on-surface">
                      <a :href="'{{ url('/berita') }}/' + item.slug" class="hover:text-light-primary transition-colors" x-text="item.title"></a>
                    </h2>
                    <p class="font-body text-body-md text-light-on-surface-variant text-pretty" x-text="item.excerpt"></p>
                  </div>
                </div>
                <footer class="px-gutter-lg pb-gutter-lg pt-gutter-sm border-t border-light-outline-variant flex items-center justify-end">
                  <a :href="'{{ url('/berita') }}/' + item.slug" class="min-h-[44px] inline-flex items-center gap-2 text-light-primary font-body text-label-lg hover:text-light-secondary transition-colors duration-state-change">
                    <span>Baca Selengkapnya</span>
                    <i data-lucide="arrow-right" class="icon icon-button"></i>
                  </a>
                </footer>
              </article>
            </template>
          </div>

          <!-- MUAT LEBIH BANYAK -->
          <div class="flex justify-center" x-show="visibleCount < filtered.length">
            <button type="button" @click="visibleCount += 3" class="min-h-[44px] inline-flex items-center justify-center gap-gutter-sm px-gutter-xl py-gutter-md rounded border-2 border-light-secondary bg-light-surface-container text-light-secondary font-body text-label-lg hover:bg-light-secondary-container transition-colors duration-state-change">
              <i data-lucide="chevron-down" class="icon icon-button"></i>
              <span>Muat Lebih Banyak</span>
            </button>
          </div>

        </div>
      </section>
@endsection
