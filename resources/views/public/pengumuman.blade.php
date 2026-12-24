@extends('layouts.public')

@section('title', 'Pengumuman — Akademi Kebidanan Bina Sehat (AKBIS)')

@section('content')
<!-- BREADCRUMB -->
      <div class="bg-light-surface border-b border-light-outline-variant">
        <div class="max-w-[1240px] mx-auto px-gutter-lg lg:px-page-margin py-gutter-md">
          <nav aria-label="Breadcrumb" class="flex items-center gap-2 flex-wrap">
            <a href="{{ route('home') }}" class="font-body text-label-sm text-light-on-surface-variant hover:text-light-primary transition-colors duration-state-change">Beranda</a>
            <span class="font-body text-label-sm text-light-outline" aria-hidden="true">/</span>
            <span aria-current="page" class="font-body text-label-sm text-light-primary">Pengumuman</span>
          </nav>
        </div>
      </div>

      <!-- PAGE HERO -->
      <section class="bg-peach-soft py-section-sm lg:py-section-md border-b border-light-outline-variant">
        <div class="max-w-[1240px] mx-auto px-gutter-lg lg:px-page-margin grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-center">
          <div class="lg:col-span-8 flex flex-col gap-gutter-md">
            <span class="self-start inline-flex items-center gap-2 px-gutter-md py-gutter-xs rounded-full bg-light-surface-container border border-light-outline-variant text-light-primary font-body text-label-sm">
              <i data-lucide="megaphone" class="icon icon-button"></i>
              <span>Papan Informasi</span>
            </span>
            <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-light-on-surface text-balance">Pengumuman</h1>
            <p class="font-body text-body-lg text-light-on-surface-variant max-w-prose text-pretty leading-relaxed">Informasi akademik dan nonakademik terbaru bagi mahasiswi, calon mahasiswa, dan masyarakat Akademi Kebidanan Bina Sehat.</p>
            <div class="flex flex-wrap items-center gap-gutter-sm pt-gutter-xs">
              <span class="inline-flex items-center gap-2 px-gutter-md py-gutter-xs rounded-full bg-light-surface-container border border-light-outline-variant text-light-primary font-body text-label-sm">
                <i data-lucide="megaphone" class="icon icon-button"></i>
                <span>Diperbarui Desember 2026</span>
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

      <!-- DAFTAR PENGUMUMAN -->
      <section class="bg-light-surface py-section-md lg:py-section-lg">
        <div class="max-w-[1240px] mx-auto px-gutter-lg lg:px-page-margin flex flex-col gap-gutter-xl" x-data="announcementList({{ Js::from($announcements) }})" x-cloak>

          <!-- PENCARIAN & FILTER -->
          <form class="bg-light-surface-container rounded-xl p-gutter-md lg:p-gutter-lg border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col gap-gutter-md" @submit.prevent>
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-md items-end">
              <div class="lg:col-span-6 flex flex-col gap-2">
                <label for="announcement-search" class="font-body text-label-sm text-light-on-surface-variant">Cari Pengumuman</label>
                <div class="relative">
                  <i data-lucide="search" class="icon icon-card"></i>
                  <input id="announcement-search" type="search" x-model="search" placeholder="Cari judul pengumuman..." class="w-full min-h-[44px] pl-10 pr-gutter-md py-gutter-sm rounded border border-light-outline bg-light-surface text-light-on-surface placeholder:text-light-on-surface-variant font-body text-body-md focus:border-light-primary focus:ring-2 focus:ring-light-primary-container">
                </div>
              </div>
              <div class="lg:col-span-4 flex flex-col gap-2">
                <label for="announcement-category" class="font-body text-label-sm text-light-on-surface-variant">Kategori Pengumuman</label>
                <select id="announcement-category" x-model="category" class="w-full min-h-[44px] px-gutter-md py-gutter-sm rounded border border-light-outline bg-light-surface text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-2 focus:ring-light-primary-container">
                  <option value="all">Semua Kategori</option>
                  <template x-for="cat in categories" :key="cat">
                    <option :value="cat" x-text="cat"></option>
                  </template>
                </select>
              </div>
              <div class="lg:col-span-2 flex flex-col gap-2">
                <span class="font-body text-label-sm text-light-on-surface-variant invisible hidden lg:block" aria-hidden="true">Aksi</span>
                <button type="button" @click="search = ''; category = 'all'; openId = null" class="w-full min-h-[44px] inline-flex items-center justify-center gap-2 px-gutter-md py-gutter-sm rounded border border-light-secondary bg-light-surface text-light-secondary font-body text-label-lg hover:bg-light-secondary-container transition-colors duration-state-change">
                  <i data-lucide="rotate-ccw" class="icon icon-button"></i>
                  <span>Reset Filter</span>
                </button>
              </div>
            </div>
            <div class="flex flex-wrap items-center justify-between gap-gutter-sm pt-gutter-sm border-t border-light-outline-variant">
              <p class="font-body text-body-md text-light-on-surface-variant" aria-live="polite">
                Menampilkan <span class="text-light-on-surface tabular-nums" x-text="filtered.length"></span> pengumuman
              </p>
              <span class="font-body text-label-sm text-light-primary">Papan Informasi AKBIS</span>
            </div>
          </form>

          <!-- EMPTY STATE -->
          <div x-show="filtered.length === 0" class="bg-light-surface-container rounded-xl p-gutter-xl border border-light-outline-variant text-center flex flex-col items-center gap-gutter-md">
            <div class="w-12 h-12 rounded-full bg-light-secondary-container text-light-primary flex items-center justify-center">
              <i data-lucide="search-x" class="icon icon-feature"></i>
            </div>
            <h2 class="font-headline text-title-lg text-light-on-surface">Pengumuman Tidak Ditemukan</h2>
            <p class="font-body text-body-md text-light-on-surface-variant max-w-md">Tidak ada pengumuman yang sesuai dengan kata kunci atau kategori yang dipilih.</p>
            <button type="button" @click="search = ''; category = 'all'" class="min-h-[44px] inline-flex items-center justify-center gap-2 px-gutter-lg py-gutter-sm rounded bg-light-primary text-light-on-primary font-body text-label-lg hover:bg-light-secondary transition-colors duration-state-change">
              <i data-lucide="rotate-ccw" class="icon icon-button"></i>
              <span>Reset Filter</span>
            </button>
          </div>

          <!-- DAFTAR KARTU PENGUMUMAN -->
          <div class="flex flex-col gap-gutter-md" x-show="filtered.length > 0">
            <template x-for="item in filtered" :key="item.id">
              <article :id="item.id" class="bg-light-surface-container rounded-xl border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] p-gutter-lg flex flex-col gap-gutter-sm scroll-mt-32">
                <div class="flex flex-wrap items-center gap-gutter-sm">
                  <span class="inline-flex items-center gap-2 font-body text-label-sm text-light-primary tabular-nums">
                    <i data-lucide="calendar-days" class="icon icon-button"></i>
                    <span x-text="item.date"></span>
                  </span>
                  <span class="inline-flex items-center px-gutter-md py-gutter-xs rounded-full bg-light-primary-container text-light-on-primary-container font-body text-label-sm" x-text="item.category"></span>
                  <span x-show="item.pinned" class="inline-flex items-center gap-2 px-gutter-md py-gutter-xs rounded-full bg-light-secondary-container text-light-secondary font-body text-label-sm">
                    <i data-lucide="pin" class="icon icon-button"></i>
                    <span>Terbaru</span>
                  </span>
                </div>
                <h2 class="font-headline text-title-lg lg:text-headline-md text-light-on-surface" x-text="item.title"></h2>
                <p class="font-body text-body-md text-light-on-surface-variant text-pretty" x-text="item.excerpt"></p>
                <div x-show="openId === item.id" x-transition.origin.top class="pt-gutter-sm border-t border-light-outline-variant">
                  <p class="font-body text-body-md text-light-on-surface text-pretty leading-relaxed" x-text="item.content"></p>
                </div>
                <div class="pt-gutter-xs flex flex-wrap items-center justify-between gap-gutter-sm">
                  <button type="button" @click="toggle(item.id)" :aria-expanded="(openId === item.id).toString()" :aria-controls="'isi-' + item.id" class="min-h-[44px] inline-flex items-center gap-2 text-light-primary font-body text-label-lg hover:text-light-secondary transition-colors duration-state-change">
                    <span x-text="openId === item.id ? 'Tutup Detail' : 'Baca Selengkapnya'"></span>
                    <span class="inline-flex items-center justify-center transition-transform" :class="openId === item.id ? 'rotate-180' : ''"><i data-lucide="chevron-down" class="icon icon-button"></i></span>
                  </button>
                  <span class="font-body text-label-sm text-light-on-surface-variant">Humas AKBIS</span>
                </div>
              </article>
            </template>
          </div>

        </div>
      </section>
@endsection
