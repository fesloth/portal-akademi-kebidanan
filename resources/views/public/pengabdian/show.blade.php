@extends('layouts.public')

@section('title', $item->title.' — Pengabdian Masyarakat AKBIS')
@section('meta_description', $item->excerpt(155))

@section('content')
      <!-- BREADCRUMB -->
      <div class="bg-light-surface border-b border-light-outline-variant">
        <div class="max-w-[1240px] mx-auto px-gutter-lg lg:px-page-margin py-gutter-md">
          <nav aria-label="Breadcrumb" class="flex items-center gap-2 flex-wrap">
            <a href="{{ route('home') }}" class="font-body text-label-sm text-light-on-surface-variant hover:text-light-primary transition-colors duration-state-change">Beranda</a>
            <span class="font-body text-label-sm text-light-outline" aria-hidden="true">/</span>
            <a href="{{ route('pengabdian.index') }}" class="font-body text-label-sm text-light-on-surface-variant hover:text-light-primary transition-colors duration-state-change">Pengabdian Masyarakat</a>
            <span class="font-body text-label-sm text-light-outline" aria-hidden="true">/</span>
            <span aria-current="page" class="font-body text-label-sm text-light-primary">Detail Kegiatan</span>
          </nav>
        </div>
      </div>

      <section class="bg-light-surface py-section-sm lg:py-section-md">
        <div class="max-w-[1240px] mx-auto px-gutter-lg lg:px-page-margin flex flex-col gap-gutter-xl">

          <!-- HEADER KEGIATAN -->
          <div class="flex flex-col gap-gutter-md">
            <div class="flex flex-wrap items-center gap-gutter-sm">
              <span class="inline-flex items-center px-gutter-md py-gutter-xs rounded-full bg-light-primary-container text-light-on-primary-container font-body text-label-sm">{{ $item->category }}</span>
              <span class="inline-flex items-center gap-2 px-gutter-md py-gutter-xs rounded-full bg-light-secondary-container text-light-secondary font-body text-label-sm">
                <i data-lucide="circle-check" class="icon icon-button"></i>
                <span>{{ $item->statusLabel() }}</span>
              </span>
            </div>

            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-gutter-md">
              <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-light-on-surface text-balance">{{ $item->title }}</h1>

              <a href="{{ route('pengabdian.index') }}" class="self-start lg:self-auto min-h-[44px] inline-flex items-center justify-center gap-2 px-gutter-lg py-gutter-sm rounded border border-light-secondary bg-light-surface-container text-light-secondary font-body text-label-lg hover:bg-light-secondary-container transition-colors duration-state-change shrink-0">
                <i data-lucide="arrow-left" class="icon icon-button"></i>
                <span>Kembali ke Daftar Kegiatan</span>
              </a>
            </div>
          </div>

          <!-- KONTEN DUA KOLOM -->
          <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
            <div class="lg:col-span-8 flex flex-col gap-gutter-xl">

              <!-- FOTO UTAMA -->
              <figure class="bg-light-surface-container p-gutter-sm lg:p-gutter-md rounded-xl border border-light-outline-variant shadow-[0_14px_40px_rgba(48,37,32,0.08)] flex flex-col gap-2">
                <img src="{{ $item->imageUrl() }}" alt="Kegiatan {{ $item->title }} — AKBIS Bina Sehat" class="w-full h-[240px] lg:h-[440px] object-cover rounded-lg">
                <figcaption class="px-gutter-xs py-gutter-xs flex flex-wrap items-center justify-between gap-gutter-sm">
                  <span class="font-body text-label-sm text-light-on-surface-variant">Dokumentasi kegiatan {{ $item->title }} — {{ $item->location }}</span>
                  <span class="font-body text-label-sm text-light-primary tabular-nums">{{ $item->formattedEventDate() }}</span>
                </figcaption>
              </figure>

              <!-- DESKRIPSI -->
              <article class="bg-light-surface-container rounded-xl p-gutter-lg lg:p-gutter-xl border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col gap-gutter-md">
                <h2 class="font-headline text-headline-lg-mobile lg:text-headline-md text-light-on-surface">Tentang Kegiatan</h2>

                @foreach ($item->descriptionParagraphs() as $paragraph)
                  <p class="font-body text-body-md lg:text-body-lg text-light-on-surface-variant text-pretty leading-relaxed">{{ $paragraph }}</p>
                @endforeach
              </article>
            </div>

            <!-- KARTU INFORMASI -->
            <div class="lg:col-span-4 lg:sticky lg:top-28 flex flex-col gap-gutter-lg">
              <div class="bg-light-surface-container rounded-xl p-gutter-lg border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col gap-gutter-md">
                <div class="pb-gutter-sm border-b border-light-outline-variant">
                  <h2 class="font-headline text-title-lg text-light-on-surface">Informasi Kegiatan</h2>
                </div>

                <div class="flex flex-col gap-gutter-md">
                  <div class="flex items-start gap-gutter-sm">
                    <div class="w-9 h-9 rounded-md bg-light-secondary-container text-light-primary flex items-center justify-center shrink-0">
                      <i data-lucide="calendar-days" class="icon icon-button"></i>
                    </div>
                    <div class="flex flex-col">
                      <span class="font-body text-label-sm text-light-on-surface-variant">Tanggal Pelaksanaan</span>
                      <span class="font-body text-body-md text-light-on-surface tabular-nums">{{ $item->formattedEventDate() }}</span>
                    </div>
                  </div>

                  <div class="flex items-start gap-gutter-sm">
                    <div class="w-9 h-9 rounded-md bg-light-secondary-container text-light-primary flex items-center justify-center shrink-0">
                      <i data-lucide="map-pin" class="icon icon-button"></i>
                    </div>
                    <div class="flex flex-col">
                      <span class="font-body text-label-sm text-light-on-surface-variant">Lokasi Kegiatan</span>
                      <span class="font-body text-body-md text-light-on-surface">{{ $item->location }}</span>
                    </div>
                  </div>

                  <div class="flex items-start gap-gutter-sm">
                    <div class="w-9 h-9 rounded-md bg-light-secondary-container text-light-primary flex items-center justify-center shrink-0">
                      <i data-lucide="graduation-cap" class="icon icon-button"></i>
                    </div>
                    <div class="flex flex-col">
                      <span class="font-body text-label-sm text-light-on-surface-variant">Penyelenggara</span>
                      <span class="font-body text-body-md text-light-on-surface">{{ $item->organizer }}</span>
                    </div>
                  </div>

                  <div class="flex items-start gap-gutter-sm">
                    <div class="w-9 h-9 rounded-md bg-light-secondary-container text-light-primary flex items-center justify-center shrink-0">
                      <i data-lucide="tag" class="icon icon-button"></i>
                    </div>
                    <div class="flex flex-col">
                      <span class="font-body text-label-sm text-light-on-surface-variant">Kategori</span>
                      <span class="font-body text-body-md text-light-on-surface">{{ $item->category }}</span>
                    </div>
                  </div>

                  <div class="flex items-start gap-gutter-sm">
                    <div class="w-9 h-9 rounded-md bg-light-secondary-container text-light-secondary flex items-center justify-center shrink-0">
                      <i data-lucide="circle-check" class="icon icon-button"></i>
                    </div>
                    <div class="flex flex-col">
                      <span class="font-body text-label-sm text-light-on-surface-variant">Status Kegiatan</span>
                      <span class="font-body text-body-md text-light-on-surface">{{ $item->statusLabel() }}</span>
                    </div>
                  </div>
                </div>

                <div class="pt-gutter-sm border-t border-light-outline-variant">
                  <a href="{{ route('pengabdian.index') }}" class="w-full min-h-[44px] inline-flex items-center justify-center gap-2 px-gutter-lg py-gutter-sm rounded bg-light-primary text-light-on-primary font-body text-label-lg hover:bg-light-secondary transition-colors duration-state-change">
                    <i data-lucide="arrow-left" class="icon icon-button"></i>
                    <span>Kembali ke Daftar Kegiatan</span>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      @if ($related->isNotEmpty())
        <!-- KEGIATAN LAINNYA -->
        <section aria-labelledby="related-heading" class="bg-peach-soft py-section-sm lg:py-section-lg border-y border-light-outline-variant">
          <div class="max-w-[1240px] mx-auto px-gutter-lg lg:px-page-margin flex flex-col gap-gutter-xl">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md">
              <div class="flex flex-col gap-2">
                <span class="font-body text-label-lg text-light-primary">Program Pengabdian AKBIS</span>
                <h2 id="related-heading" class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">Kegiatan Lainnya</h2>
              </div>

              <a href="{{ route('pengabdian.index') }}" class="self-start sm:self-auto inline-flex items-center gap-2 font-body text-label-lg text-light-primary hover:text-light-secondary transition-colors duration-state-change">
                <span>Lihat Semua Kegiatan</span>
                <i data-lucide="arrow-right" class="icon icon-button"></i>
              </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
              @foreach ($related as $other)
                <article class="bg-light-surface-container rounded-xl overflow-hidden border border-light-outline-variant shadow-[0_10px_30px_rgba(48,37,32,0.07)] flex flex-col justify-between h-full transition-transform duration-state-change ease-state-change hover:-translate-y-0.5">
                  <div>
                    <img src="{{ $other->imageUrl() }}" alt="Kegiatan {{ $other->title }} AKBIS" class="w-full h-48 object-cover" loading="lazy">
                    <div class="p-gutter-lg flex flex-col gap-gutter-sm">
                      <span class="self-start inline-flex items-center px-gutter-md py-gutter-xs rounded-full bg-light-primary-container text-light-on-primary-container font-body text-label-sm">{{ $other->category }}</span>
                      <h3 class="font-headline text-title-lg text-light-on-surface">{{ $other->title }}</h3>
                      <span class="font-body text-label-sm text-light-on-surface-variant tabular-nums">{{ $other->formattedEventDate() }}</span>
                    </div>
                  </div>
                  <footer class="px-gutter-lg pb-gutter-lg pt-gutter-sm border-t border-light-outline-variant flex items-center justify-end">
                    <a href="{{ route('pengabdian.show', $other->slug) }}" class="min-h-[44px] inline-flex items-center gap-2 text-light-primary font-body text-label-lg hover:text-light-secondary transition-colors duration-state-change">
                      <span>Lihat Detail</span>
                      <i data-lucide="arrow-right" class="icon icon-button"></i>
                    </a>
                  </footer>
                </article>
              @endforeach
            </div>
          </div>
        </section>
      @endif
@endsection
