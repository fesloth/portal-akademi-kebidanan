@extends('layouts.public')

@php
    $mainFacility = $facilities->first();
@endphp

@section('title', 'Fasilitas Kampus — Akademi Kebidanan Bina Sehat (AKBIS)')

@section('content')
<!-- BREADCRUMB -->
      <div class="bg-light-surface border-b border-light-outline-variant">
        <div class="max-w-[1240px] mx-auto px-gutter-lg lg:px-page-margin py-gutter-md">
          <nav aria-label="Breadcrumb" class="flex items-center gap-2 flex-wrap">
            <a href="{{ route('home') }}" class="font-body text-label-sm text-light-on-surface-variant hover:text-light-primary transition-colors duration-state-change">Beranda</a>
            <span class="font-body text-label-sm text-light-outline" aria-hidden="true">/</span>
            <span aria-current="page" class="font-body text-label-sm text-light-primary">Fasilitas</span>
          </nav>
        </div>
      </div>

      <!-- PAGE HERO -->
      <section class="bg-peach-soft py-section-sm lg:py-section-md border-b border-light-outline-variant">
        <div class="max-w-[1240px] mx-auto px-gutter-lg lg:px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-center">
          <div class="lg:col-span-7 flex flex-col gap-gutter-md">
            <span class="self-start inline-flex items-center gap-2 px-gutter-md py-gutter-xs rounded-full bg-light-surface-container border border-light-outline-variant text-light-primary font-body text-label-sm">
              <i data-lucide="building-2" class="icon icon-button"></i>
              <span>Sarana Pembelajaran</span>
            </span>
            <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-light-on-surface text-balance">Fasilitas Kampus Terpadu</h1>
            <p class="font-body text-body-lg text-light-on-surface-variant max-w-prose text-pretty leading-relaxed">Lingkungan belajar yang tenang, bersih, dan dilengkapi perangkat simulasi klinis sesuai standar pelayanan kebidanan nasional untuk mendukung pengalaman belajar mahasiswi AKBIS.</p>
            <div class="grid grid-cols-3 gap-gutter-md pt-gutter-sm border-t border-light-outline-variant max-w-lg">
              <div class="flex flex-col">
                <span class="font-headline text-title-lg text-light-primary tabular-nums">{{ $facilities->count() }}</span>
                <span class="font-body text-label-sm text-light-on-surface-variant">Fasilitas Terdaftar</span>
              </div>
              <div class="flex flex-col">
                <span class="font-headline text-title-lg text-light-primary">Simulasi</span>
                <span class="font-body text-label-sm text-light-on-surface-variant">Berstandar Klinik</span>
              </div>
              <div class="flex flex-col">
                <span class="font-headline text-title-lg text-light-primary">24/7</span>
                <span class="font-body text-label-sm text-light-on-surface-variant">Akses Referensi Digital</span>
              </div>
            </div>
          </div>
          <div class="lg:col-span-5">
            <div class="bg-light-surface-container p-gutter-sm lg:p-gutter-md rounded-xl border border-light-outline-variant shadow-[0_14px_40px_rgba(48,37,32,0.08)] flex flex-col gap-2">
              <img src="{{ $mainFacility ? $mainFacility->imageUrl() : asset('assets/images/fasilitas-lab.png') }}" alt="{{ $mainFacility ? $mainFacility->name.' — AKBIS' : 'Fasilitas AKBIS' }}" class="w-full h-[220px] lg:h-[300px] object-cover rounded-lg">
              <div class="px-gutter-xs py-gutter-xs flex items-center justify-between gap-gutter-sm">
                <span class="font-body text-label-sm text-light-on-surface-variant">{{ $mainFacility ? $mainFacility->name : 'Fasilitas AKBIS' }}</span>
                <span class="font-body text-label-sm text-light-primary shrink-0">Sarana Praktik</span>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- DAFTAR FASILITAS -->
      <section class="bg-light-surface py-section-md lg:py-section-lg">
        <div class="max-w-[1240px] mx-auto px-gutter-lg lg:px-page-margin flex flex-col gap-gutter-xl">
          <div class="flex flex-col gap-gutter-sm max-w-prose">
            <span class="font-body text-label-lg text-light-primary">Fasilitas Utama</span>
            <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">Sarana Pendukung Pembelajaran Kebidanan</h2>
          </div>

          @if ($facilities->isEmpty())
            <div class="bg-light-surface-container rounded-xl p-gutter-xl border border-light-outline-variant text-center flex flex-col items-center gap-gutter-md">
              <div class="w-12 h-12 rounded-full bg-light-secondary-container text-light-primary flex items-center justify-center">
                <i data-lucide="building-2" class="icon icon-feature"></i>
              </div>
              <h2 class="font-headline text-title-lg text-light-on-surface">Belum ada data fasilitas</h2>
              <p class="font-body text-body-md text-light-on-surface-variant max-w-md">Data fasilitas kampus akan tampil di halaman ini setelah ditambahkan oleh administrator.</p>
            </div>
          @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg items-stretch">
              @foreach ($facilities as $facility)
                <article class="bg-light-surface-container rounded-xl border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] overflow-hidden flex flex-col h-full">
                  <img src="{{ $facility->imageUrl() }}" alt="{{ $facility->name }} — Akademi Kebidanan Bina Sehat" class="w-full h-56 object-cover" loading="lazy">
                  <div class="p-gutter-lg flex flex-col gap-gutter-md flex-1">
                    <span class="self-start inline-flex items-center px-gutter-md py-gutter-xs rounded-full bg-light-primary-container text-light-on-primary-container font-body text-label-sm">{{ $facility->category }}</span>
                    <h2 class="font-headline text-headline-md text-light-on-surface">{{ $facility->name }}</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $facility->description }}</p>
                  </div>
                </article>
              @endforeach
            </div>
          @endif
        </div>
      </section>

      <!-- FASILITAS PENDUKUNG -->
      <section class="bg-light-surface-container py-section-md border-y border-light-outline-variant">
        <div class="max-w-[1240px] mx-auto px-gutter-lg lg:px-page-margin flex flex-col gap-gutter-xl">
          <div class="flex flex-col gap-gutter-sm max-w-prose">
            <span class="font-body text-label-lg text-light-primary">Fasilitas Pendukung</span>
            <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">Lingkungan Belajar yang Kondusif</h2>
          </div>
          <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
            <div class="bg-light-surface rounded-lg p-gutter-lg border border-light-outline-variant flex items-start gap-gutter-md">
              <div class="w-11 h-11 rounded-md bg-light-primary-container text-light-on-primary-container flex items-center justify-center shrink-0">
                <i data-lucide="wifi" class="icon icon-feature"></i>
              </div>
              <div class="flex flex-col gap-2">
                <h3 class="font-headline text-title-md text-light-on-surface">Area Belajar &amp; Diskusi</h3>
                <p class="font-body text-body-md text-light-on-surface-variant text-pretty">Ruang diskusi kelompok dan akses internet kampus untuk mendukung pembelajaran mandiri.</p>
              </div>
            </div>
            <div class="bg-light-surface rounded-lg p-gutter-lg border border-light-outline-variant flex items-start gap-gutter-md">
              <div class="w-11 h-11 rounded-md bg-light-primary-container text-light-on-primary-container flex items-center justify-center shrink-0">
                <i data-lucide="briefcase-medical" class="icon icon-feature"></i>
              </div>
              <div class="flex flex-col gap-2">
                <h3 class="font-headline text-title-md text-light-on-surface">Peralatan Simulasi Klinis</h3>
                <p class="font-body text-body-md text-light-on-surface-variant text-pretty">Perangkat simulasi pemeriksaan dan asuhan kebidanan sesuai standar praktik.</p>
              </div>
            </div>
            <div class="bg-light-surface rounded-lg p-gutter-lg border border-light-outline-variant flex items-start gap-gutter-md">
              <div class="w-11 h-11 rounded-md bg-light-primary-container text-light-on-primary-container flex items-center justify-center shrink-0">
                <i data-lucide="book-open" class="icon icon-feature"></i>
              </div>
              <div class="flex flex-col gap-2">
                <h3 class="font-headline text-title-md text-light-on-surface">Koleksi Referensi Digital</h3>
                <p class="font-body text-body-md text-light-on-surface-variant text-pretty">Akses referensi dan jurnal ilmiah untuk menunjang tugas serta penelitian mahasiswi.</p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="bg-peach-soft py-section-md border-t border-light-outline-variant">
        <div class="max-w-[1240px] mx-auto px-gutter-lg lg:px-page-margin">
          <div class="bg-light-surface-container rounded-xl border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] p-gutter-lg lg:p-gutter-xl flex flex-col lg:flex-row lg:items-center justify-between gap-gutter-lg">
            <div class="flex flex-col gap-gutter-sm max-w-2xl">
              <h2 class="font-headline text-headline-lg-mobile lg:text-headline-md text-light-on-surface text-balance">Ingin Melihat Fasilitas Kampus Langsung?</h2>
              <p class="font-body text-body-md text-light-on-surface-variant text-pretty">Kunjungi kampus AKBIS atau hubungi kami untuk informasi kunjungan dan pendaftaran mahasiswa baru.</p>
            </div>
            <div class="flex flex-wrap items-center gap-gutter-md shrink-0">
              <a href="{{ route('kontak') }}" class="inline-flex items-center justify-center gap-gutter-sm min-h-[44px] px-gutter-xl py-gutter-md rounded bg-light-primary text-light-on-primary font-body text-label-lg shadow-[0_6px_20px_rgba(153,68,53,0.22)] hover:bg-light-secondary transition-colors duration-state-change">
                <span>Hubungi Kami</span>
                <i data-lucide="arrow-right" class="icon icon-button"></i>
              </a>
              <a href="{{ route('program-studi') }}" class="inline-flex items-center justify-center gap-gutter-sm min-h-[44px] px-gutter-lg py-gutter-md rounded border-2 border-light-secondary bg-light-surface-container text-light-secondary font-body text-label-lg hover:bg-light-secondary-container transition-colors duration-state-change">Lihat Program Studi</a>
            </div>
          </div>
        </div>
      </section>
@endsection
