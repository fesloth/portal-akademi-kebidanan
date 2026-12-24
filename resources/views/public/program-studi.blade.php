@extends('layouts.public')

@php
    $mainProgram = $programs->first();
@endphp

@section('title', ($mainProgram ? $mainProgram->name.' — ' : 'Program Studi — ').'Akademi Kebidanan Bina Sehat (AKBIS)')

@section('content')
<!-- BREADCRUMB -->
      <div class="bg-light-surface border-b border-light-outline-variant">
        <div class="max-w-[1240px] mx-auto px-gutter-lg lg:px-page-margin py-gutter-md">
          <nav aria-label="Breadcrumb" class="flex items-center gap-2 flex-wrap">
            <a href="{{ route('home') }}" class="font-body text-label-sm text-light-on-surface-variant hover:text-light-primary transition-colors duration-state-change">Beranda</a>
            <span class="font-body text-label-sm text-light-outline" aria-hidden="true">/</span>
            <span aria-current="page" class="font-body text-label-sm text-light-primary">Program Studi</span>
          </nav>
        </div>
      </div>

      <!-- PAGE HERO -->
      <section class="bg-peach-soft py-section-sm lg:py-section-md border-b border-light-outline-variant">
        <div class="max-w-[1240px] mx-auto px-gutter-lg lg:px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-center">
          <div class="lg:col-span-7 flex flex-col gap-gutter-md">
            <span class="self-start inline-flex items-center gap-2 px-gutter-md py-gutter-xs rounded-full bg-light-surface-container border border-light-outline-variant text-light-primary font-body text-label-sm">
              <i data-lucide="graduation-cap" class="icon icon-button"></i>
              <span>Program Pendidikan Vokasi</span>
            </span>
            <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-light-on-surface text-balance">
              {{ $mainProgram ? $mainProgram->name : 'Program Studi AKBIS' }}
            </h1>
            <p class="font-body text-body-lg text-light-on-surface-variant max-w-prose text-pretty leading-relaxed">
              {{ $mainProgram ? $mainProgram->description : 'Informasi program studi AKBIS akan segera tersedia.' }}
            </p>
            @if ($mainProgram)
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-gutter-md pt-gutter-sm border-t border-light-outline-variant">
              <div class="flex flex-col">
                <span class="font-headline text-title-lg text-light-primary">{{ $mainProgram->duration }}</span>
                <span class="font-body text-label-sm text-light-on-surface-variant">Masa Studi</span>
              </div>
              <div class="flex flex-col">
                <span class="font-headline text-title-lg text-light-primary">{{ $mainProgram->degree }}</span>
                <span class="font-body text-label-sm text-light-on-surface-variant">Gelar Lulusan</span>
              </div>
              <div class="flex flex-col">
                <span class="font-headline text-title-lg text-light-primary">{{ $mainProgram->level }}</span>
                <span class="font-body text-label-sm text-light-on-surface-variant">Jenjang</span>
              </div>
              <div class="flex flex-col">
                <span class="font-headline text-title-lg text-light-primary">{{ $mainProgram->accreditation ?: '-' }}</span>
                <span class="font-body text-label-sm text-light-on-surface-variant">Akreditasi</span>
              </div>
            </div>
            @endif
          </div>
          <div class="lg:col-span-5">
            <div class="bg-light-surface-container p-gutter-sm lg:p-gutter-md rounded-xl border border-light-outline-variant shadow-[0_14px_40px_rgba(48,37,32,0.08)] flex flex-col gap-2">
              <img src="{{ $mainProgram ? $mainProgram->imageUrl() : asset('assets/images/prodi-praktik.png') }}" alt="Pembelajaran praktik {{ $mainProgram ? $mainProgram->name : 'Program Studi' }} AKBIS" class="w-full h-[220px] lg:h-[300px] object-cover rounded-lg">
              <div class="px-gutter-xs py-gutter-xs flex items-center justify-between gap-gutter-sm">
                <span class="font-body text-label-sm text-light-on-surface-variant">Praktik klinik di laboratorium dan lahan mitra</span>
                <span class="font-body text-label-sm text-light-primary shrink-0">{{ $mainProgram ? $mainProgram->name : 'Program Studi' }}</span>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- DAFTAR PROGRAM STUDI -->
      <section class="bg-light-surface py-section-md lg:py-section-lg">
        <div class="max-w-[1240px] mx-auto px-gutter-lg lg:px-page-margin flex flex-col gap-gutter-xl">
          <div class="flex flex-col gap-gutter-sm max-w-prose">
            <span class="font-body text-label-lg text-light-primary">Program Kami</span>
            <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">Daftar Program Studi</h2>
          </div>

          @if ($programs->isEmpty())
            <div class="bg-light-surface-container rounded-xl p-gutter-xl border border-light-outline-variant text-center flex flex-col items-center gap-gutter-md">
              <div class="w-12 h-12 rounded-full bg-light-secondary-container text-light-primary flex items-center justify-center">
                <i data-lucide="graduation-cap" class="icon icon-feature"></i>
              </div>
              <h2 class="font-headline text-title-lg text-light-on-surface">Belum ada program studi</h2>
              <p class="font-body text-body-md text-light-on-surface-variant max-w-md">Informasi program studi akan tampil di halaman ini setelah ditambahkan oleh administrator.</p>
            </div>
          @else
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-gutter-lg items-stretch">
              @foreach ($programs as $program)
                <article class="bg-light-surface-container rounded-xl border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] overflow-hidden flex flex-col h-full">
                  <img src="{{ $program->imageUrl() }}" alt="Pembelajaran {{ $program->name }} AKBIS" class="w-full h-56 object-cover" loading="lazy">
                  <div class="p-gutter-lg flex flex-col gap-gutter-md flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                      <span class="inline-flex items-center px-gutter-md py-gutter-xs rounded-full bg-light-primary-container text-light-on-primary-container font-body text-label-sm">{{ $program->level }}</span>
                      @if ($program->accreditation)
                        <span class="inline-flex items-center px-gutter-md py-gutter-xs rounded-full bg-light-secondary-container text-light-secondary font-body text-label-sm">Akreditasi {{ $program->accreditation }}</span>
                      @endif
                    </div>
                    <h3 class="font-headline text-headline-md text-light-on-surface">{{ $program->name }}</h3>
                    <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $program->description }}</p>
                    <dl class="grid grid-cols-3 gap-gutter-md mt-auto pt-gutter-sm border-t border-light-outline-variant">
                      <div class="flex flex-col">
                        <dt class="font-body text-label-sm text-light-on-surface-variant">Jenjang</dt>
                        <dd class="font-body text-label-lg text-light-on-surface">{{ $program->level }}</dd>
                      </div>
                      <div class="flex flex-col">
                        <dt class="font-body text-label-sm text-light-on-surface-variant">Masa Studi</dt>
                        <dd class="font-body text-label-lg text-light-on-surface">{{ $program->duration }}</dd>
                      </div>
                      <div class="flex flex-col">
                        <dt class="font-body text-label-sm text-light-on-surface-variant">Gelar Lulusan</dt>
                        <dd class="font-body text-label-lg text-light-on-surface">{{ $program->degree }}</dd>
                      </div>
                    </dl>
                  </div>
                </article>
              @endforeach
            </div>
          @endif
        </div>
      </section>

      <!-- KEUNGGULAN -->
      <section class="bg-light-surface-container py-section-md lg:py-section-lg border-y border-light-outline-variant">
        <div class="max-w-[1240px] mx-auto px-gutter-lg lg:px-page-margin flex flex-col gap-gutter-xl">
          <div class="flex flex-col gap-gutter-sm max-w-prose">
            <span class="font-body text-label-lg text-light-primary">Keunggulan Pembelajaran</span>
            <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">Belajar dengan Praktik, Mengabdi dengan Ilmu</h2>
          </div>
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-lg items-stretch">
            <article class="bg-light-surface rounded-lg p-gutter-lg border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col gap-gutter-md h-full">
              <div class="w-11 h-11 rounded-md bg-light-primary-container text-light-on-primary-container flex items-center justify-center">
                <i data-lucide="stethoscope" class="icon icon-feature"></i>
              </div>
              <h3 class="font-headline text-title-lg text-light-on-surface">Praktik Klinik Terbimbing</h3>
              <p class="font-body text-body-md text-light-on-surface-variant text-pretty">Praktik di lahan mitra rumah sakit, puskesmas, dan posyandu bersama bidan pembimbing lapangan.</p>
            </article>
            <article class="bg-light-surface rounded-lg p-gutter-lg border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col gap-gutter-md h-full">
              <div class="w-11 h-11 rounded-md bg-light-primary-container text-light-on-primary-container flex items-center justify-center">
                <i data-lucide="microscope" class="icon icon-feature"></i>
              </div>
              <h3 class="font-headline text-title-lg text-light-on-surface">Pembelajaran Berbasis Bukti</h3>
              <p class="font-body text-body-md text-light-on-surface-variant text-pretty">Materi asuhan kebidanan mengacu pada perkembangan ilmu kesehatan maternal dan neonatal terkini.</p>
            </article>
            <article class="bg-light-surface rounded-lg p-gutter-lg border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col gap-gutter-md h-full">
              <div class="w-11 h-11 rounded-md bg-light-primary-container text-light-on-primary-container flex items-center justify-center">
                <i data-lucide="users" class="icon icon-feature"></i>
              </div>
              <h3 class="font-headline text-title-lg text-light-on-surface">Komunikasi &amp; Konseling</h3>
              <p class="font-body text-body-md text-light-on-surface-variant text-pretty">Melatih kemampuan komunikasi terapeutik serta konseling ibu, keluarga, dan masyarakat.</p>
            </article>
            <article class="bg-light-surface rounded-lg p-gutter-lg border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col gap-gutter-md h-full">
              <div class="w-11 h-11 rounded-md bg-light-primary-container text-light-on-primary-container flex items-center justify-center">
                <i data-lucide="heart-handshake" class="icon icon-feature"></i>
              </div>
              <h3 class="font-headline text-title-lg text-light-on-surface">Riset &amp; Pengabdian</h3>
              <p class="font-body text-body-md text-light-on-surface-variant text-pretty">Mahasiswi dilibatkan dalam penelitian terapan dan kegiatan pengabdian masyarakat berkelanjutan.</p>
            </article>
          </div>
        </div>
      </section>

      <!-- PROSPEK KARIER -->
      <section class="bg-peach-soft py-section-md lg:py-section-lg border-b border-light-outline-variant">
        <div class="max-w-[1240px] mx-auto px-gutter-lg lg:px-page-margin flex flex-col gap-gutter-xl">
          <div class="flex flex-col gap-gutter-sm max-w-prose">
            <span class="font-body text-label-lg text-light-primary">Setelah Lulus</span>
            <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">Prospek Karier Lulusan</h2>
          </div>
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md">
            <div class="bg-light-surface-container rounded-lg p-gutter-lg border border-light-outline-variant flex items-center gap-gutter-md"><i data-lucide="stethoscope" class="icon icon-button shrink-0"></i><span class="font-body text-label-lg text-light-on-surface">Bidan di Rumah Sakit &amp; Puskesmas</span></div>
            <div class="bg-light-surface-container rounded-lg p-gutter-lg border border-light-outline-variant flex items-center gap-gutter-md"><i data-lucide="heart-pulse" class="icon icon-button shrink-0"></i><span class="font-body text-label-lg text-light-on-surface">Bidan Praktik Mandiri</span></div>
            <div class="bg-light-surface-container rounded-lg p-gutter-lg border border-light-outline-variant flex items-center gap-gutter-md"><i data-lucide="users" class="icon icon-button shrink-0"></i><span class="font-body text-label-lg text-light-on-surface">Kader &amp; Pengelola Posyandu</span></div>
            <div class="bg-light-surface-container rounded-lg p-gutter-lg border border-light-outline-variant flex items-center gap-gutter-md"><i data-lucide="graduation-cap" class="icon icon-button shrink-0"></i><span class="font-body text-label-lg text-light-on-surface">Melanjutkan Pendidikan Lanjut</span></div>
          </div>
        </div>
      </section>

      <section class="bg-peach-soft py-section-md">
        <div class="max-w-[1240px] mx-auto px-gutter-lg lg:px-page-margin">
          <div class="bg-light-surface-container rounded-xl border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] p-gutter-lg lg:p-gutter-xl flex flex-col lg:flex-row lg:items-center justify-between gap-gutter-lg">
            <div class="flex flex-col gap-gutter-sm max-w-2xl">
              <h2 class="font-headline text-headline-lg-mobile lg:text-headline-md text-light-on-surface text-balance">Siap Bergabung Menjadi Bidan Profesional?</h2>
              <p class="font-body text-body-md text-light-on-surface-variant text-pretty">Hubungi kami untuk informasi pendaftaran, beasiswa, dan jadwal seleksi mahasiswa baru.</p>
            </div>
            <div class="flex flex-wrap items-center gap-gutter-md shrink-0">
              <a href="{{ route('kontak') }}" class="inline-flex items-center justify-center gap-gutter-sm min-h-[44px] px-gutter-xl py-gutter-md rounded bg-light-primary text-light-on-primary font-body text-label-lg shadow-[0_6px_20px_rgba(153,68,53,0.22)] hover:bg-light-secondary transition-colors duration-state-change">
                <span>Hubungi Kami</span>
                <i data-lucide="arrow-right" class="icon icon-button"></i>
              </a>
              <a href="{{ route('pengabdian.index') }}" class="inline-flex items-center justify-center gap-gutter-sm min-h-[44px] px-gutter-lg py-gutter-md rounded border-2 border-light-secondary bg-light-surface-container text-light-secondary font-body text-label-lg hover:bg-light-secondary-container transition-colors duration-state-change">Lihat Pengabdian</a>
            </div>
          </div>
        </div>
      </section>
@endsection
