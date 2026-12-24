@extends('layouts.public')

@section('title', $item->title.' — Akademi Kebidanan Bina Sehat (AKBIS)')
@section('meta_description', $item->excerptText(160))

@section('content')
      <!-- BREADCRUMB -->
      <div class="bg-light-surface border-b border-light-outline-variant">
        <div class="max-w-[1240px] mx-auto px-gutter-lg lg:px-page-margin py-gutter-md">
          <nav aria-label="Breadcrumb" class="flex items-center gap-2 flex-wrap">
            <a href="{{ route('home') }}" class="font-body text-label-sm text-light-on-surface-variant hover:text-light-primary transition-colors duration-state-change">Beranda</a>
            <span class="font-body text-label-sm text-light-outline" aria-hidden="true">/</span>
            <a href="{{ route('berita.index') }}" class="font-body text-label-sm text-light-on-surface-variant hover:text-light-primary transition-colors duration-state-change">Berita</a>
            <span class="font-body text-label-sm text-light-outline" aria-hidden="true">/</span>
            <span aria-current="page" class="font-body text-label-sm text-light-primary">Detail Berita</span>
          </nav>
        </div>
      </div>

      <section class="bg-light-surface py-section-md lg:py-section-lg">
        <div class="max-w-[1240px] mx-auto px-gutter-lg lg:px-page-margin">
          <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
            <!-- ARTIKEL -->
            <article class="lg:col-span-8 bg-light-surface-container rounded-xl border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] overflow-hidden">
              <div class="p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-md">
                <div class="flex flex-wrap items-center gap-gutter-sm">
                  <span class="inline-flex items-center px-gutter-md py-gutter-xs rounded-full bg-light-primary-container text-light-on-primary-container font-body text-label-sm">{{ $item->category }}</span>
                  <span class="inline-flex items-center gap-2 font-body text-label-sm text-light-on-surface-variant tabular-nums">
                    <i data-lucide="calendar-days" class="icon icon-button"></i>
                    <span>{{ $item->formattedDate('d F Y') }}</span>
                  </span>
                </div>

                <h1 class="font-display text-headline-lg-mobile lg:text-headline-lg text-light-on-surface text-balance">{{ $item->title }}</h1>

                <a href="{{ route('berita.index') }}" class="self-start min-h-[44px] inline-flex items-center gap-2 font-body text-label-lg text-light-primary hover:text-light-secondary transition-colors">
                  <i data-lucide="arrow-left" class="icon icon-button"></i>
                  <span>Kembali ke Daftar Berita</span>
                </a>
              </div>

              <figure class="px-gutter-lg lg:px-gutter-xl">
                <img src="{{ $item->imageUrl() }}" alt="{{ $item->imageAlt() }}" class="w-full h-[240px] lg:h-[420px] object-cover rounded-lg">
              </figure>

              <div class="p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-md">
                <p class="font-body text-body-lg text-light-on-surface-variant text-pretty leading-relaxed">{{ $item->excerptText(400) }}</p>
                <div class="article-body font-body text-body-lg text-light-on-surface-variant text-pretty leading-relaxed pt-gutter-sm border-t border-light-outline-variant flex flex-col gap-gutter-md">
                  @foreach ($item->paragraphs() as $paragraph)
                    <p>{{ $paragraph }}</p>
                  @endforeach
                </div>

                <div class="pt-gutter-md border-t border-light-outline-variant flex flex-wrap items-center justify-between gap-gutter-md">
                  <span class="font-body text-label-sm text-light-on-surface-variant">Sumber: Humas Akademi Kebidanan Bina Sehat</span>
                  <a href="{{ route('berita.index') }}" class="min-h-[44px] inline-flex items-center gap-2 px-gutter-lg py-gutter-sm rounded border border-light-secondary bg-light-surface text-light-secondary font-body text-label-lg hover:bg-light-secondary-container transition-colors duration-state-change">
                    <i data-lucide="arrow-left" class="icon icon-button"></i>
                    <span>Semua Berita</span>
                  </a>
                </div>
              </div>
            </article>

            <!-- BERITA LAINNYA -->
            <div class="lg:col-span-4 flex flex-col gap-gutter-lg">
              <div class="bg-light-surface-container rounded-xl p-gutter-lg border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col gap-gutter-md">
                <div class="pb-gutter-sm border-b border-light-outline-variant">
                  <h2 class="font-headline text-title-lg text-light-on-surface">Berita Lainnya</h2>
                </div>
                <div class="flex flex-col gap-gutter-md">
                  @forelse ($related as $other)
                    <a href="{{ route('berita.show', $other->slug) }}" class="group flex items-start gap-gutter-md">
                      <img src="{{ $other->imageUrl() }}" alt="{{ $other->imageAlt() }}" class="w-24 h-20 object-cover rounded-md shrink-0" loading="lazy">
                      <span class="flex flex-col gap-2">
                        <span class="font-body text-label-sm text-light-primary tabular-nums">{{ $other->formattedDate('d M Y') }}</span>
                        <span class="font-headline text-title-md text-light-on-surface group-hover:text-light-primary transition-colors leading-snug">{{ $other->title }}</span>
                      </span>
                    </a>
                  @empty
                    <p class="font-body text-body-md text-light-on-surface-variant">Belum ada berita lainnya.</p>
                  @endforelse
                </div>
                <a href="{{ route('berita.index') }}" class="self-start inline-flex items-center gap-2 font-body text-label-lg text-light-primary hover:text-light-secondary transition-colors duration-state-change">
                  <span>Lihat Semua Berita</span>
                  <i data-lucide="arrow-right" class="icon icon-button"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
      </section>
@endsection
