@extends('layouts.public')

@section('title', 'Beranda — '.$profile->name.' (AKBIS)')
@section('main_attrs', 'data-scrollspy="beranda"')

@section('content')
<!-- HERO -->
      <section id="beranda" data-spy-target="beranda" class="bg-light-surface py-section-md lg:py-section-lg">
        <div class="max-w-[1240px] mx-auto px-gutter-lg lg:px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
          <div class="lg:col-span-6 flex flex-col gap-gutter-lg pr-0 lg:pr-gutter-lg">
            <span class="self-start inline-flex items-center gap-2 px-gutter-md py-gutter-xs rounded-full bg-light-primary-container text-light-on-primary-container font-body text-label-sm">
              <i data-lucide="graduation-cap" class="icon icon-button"></i>
              <span>Akreditasi {{ $profile->accreditation ?: 'Baik Sekali' }} • Kampus Vokasi Kebidanan</span>
            </span>

            <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-light-on-surface text-balance">
              {{ $profile->tagline }}
            </h1>

            <p class="font-body text-body-lg text-light-on-surface-variant max-w-prose text-pretty leading-relaxed">
              Bersama membangun generasi tenaga kesehatan yang kompeten dan berdedikasi untuk masyarakat.
            </p>

            <div class="flex flex-wrap items-center gap-gutter-md pt-gutter-sm">
              <a href="{{ route('program-studi') }}" class="inline-flex items-center justify-center gap-gutter-sm min-h-[44px] px-gutter-xl py-gutter-md rounded bg-light-primary text-light-on-primary font-body text-label-lg shadow-[0_6px_20px_rgba(153,68,53,0.22)] hover:bg-light-secondary transition-colors duration-state-change">
                <span>Jelajahi Kampus</span>
                <i data-lucide="arrow-right" class="icon icon-button"></i>
              </a>

              <a href="{{ route('pengabdian.index') }}" class="inline-flex items-center justify-center gap-gutter-sm min-h-[44px] px-gutter-xl py-gutter-md rounded border-2 border-light-secondary bg-light-surface-container text-light-secondary font-body text-label-lg hover:bg-light-secondary-container transition-colors duration-state-change">
                <i data-lucide="heart-handshake" class="icon icon-button"></i>
                <span>Pengabdian Masyarakat</span>
              </a>
            </div>
          </div>

          <div class="lg:col-span-6">
            <div class="bg-light-surface-container p-gutter-md rounded-xl border border-light-outline-variant shadow-[0_14px_40px_rgba(48,37,32,0.08)] flex flex-col gap-gutter-sm">
              <img src="{{ asset('assets/images/hero-campus.png') }}" alt="Mahasiswi {{ $profile->name }} berdiskusi bersama di lingkungan kampus" class="w-full h-[280px] sm:h-[380px] lg:h-[440px] object-cover rounded-lg">
              <div class="px-gutter-sm py-gutter-xs flex items-center justify-between gap-gutter-md">
                <span class="font-body text-label-sm text-light-on-surface-variant">Pendidikan Vokasi Kebidanan Berbasis Praktik Klinik</span>
                @if ($profile->founded_year)
                  <span class="font-body text-label-sm text-light-primary tabular-nums shrink-0">Sejak {{ $profile->founded_year }}</span>
                @endif
              </div>
            </div>
          </div>
        </div>
      </section>

      @if ($director)
      <!-- SAMBUTAN DIREKTUR -->
      <section id="sambutan" data-spy-target="profil" class="bg-light-surface-container py-section-lg border-y border-light-outline-variant">
        <div class="max-w-[1240px] mx-auto px-gutter-lg lg:px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
          <div class="lg:col-span-4">
            <div class="bg-light-surface p-gutter-md rounded-xl border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)]">
              <img src="{{ $director->imageUrl() }}" alt="Potret {{ $director->name }}, {{ $director->position }}" class="w-full h-[380px] object-cover object-top rounded-lg">
            </div>
          </div>

          <div class="lg:col-span-8 flex flex-col gap-gutter-md">
            <span class="font-body text-label-lg text-light-primary">Sambutan Direktur</span>
            <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface text-balance">
              {{ $director->title }}
            </h2>
            @foreach ($director->paragraphs() as $index => $paragraph)
              <p class="font-body {{ $index === 0 ? 'text-body-lg' : 'text-body-md' }} text-light-on-surface-variant max-w-prose text-pretty">
                {{ $paragraph }}
              </p>
            @endforeach

            <div class="pt-gutter-sm flex flex-wrap items-center justify-between gap-gutter-md border-t border-light-outline-variant">
              <div class="flex flex-col">
                <span class="font-headline text-title-lg text-light-on-surface">{{ $director->name }}</span>
                <span class="font-body text-body-md text-light-on-surface-variant">{{ $director->position }}</span>
              </div>

              <a href="{{ route('profil') }}" class="inline-flex items-center justify-center gap-2 min-h-[44px] px-gutter-lg py-gutter-sm rounded border border-light-secondary bg-light-surface text-light-secondary font-body text-label-lg hover:bg-light-secondary-container transition-colors duration-state-change">
                <span>Selengkapnya</span>
                <i data-lucide="arrow-right" class="icon icon-button"></i>
              </a>
            </div>
          </div>
        </div>
      </section>
      @endif

      @if ($visionMission && filled($visionMission->vision))
      <!-- VISI DAN MISI -->
      <section id="visi-misi" data-spy-target="profil" class="bg-light-surface py-section-lg">
        <div class="max-w-[1240px] mx-auto px-gutter-lg lg:px-page-margin flex flex-col gap-gutter-xl">
          <div class="flex flex-col gap-gutter-sm max-w-prose">
            <span class="font-body text-label-lg text-light-primary">Arah &amp; Komitmen Institusi</span>
            <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">
              Visi dan Misi Akademi
            </h2>
          </div>

          <div class="grid grid-cols-1 lg:grid-cols-2 gap-gutter-lg items-stretch">
            <article class="bg-light-surface-container rounded-lg p-gutter-xl border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col gap-gutter-md h-full">
              <div class="flex items-center gap-gutter-md">
                <div class="w-12 h-12 rounded-md bg-light-primary-container text-light-on-primary-container flex items-center justify-center shrink-0">
                  <i data-lucide="eye" class="icon icon-feature"></i>
                </div>
                <h3 class="font-headline text-headline-md text-light-on-surface">Visi</h3>
              </div>
              <p class="font-body text-body-lg text-light-on-surface leading-relaxed text-pretty">
                &ldquo;{{ $visionMission->vision }}&rdquo;
              </p>
              <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                Visi ini menjadi landasan seluruh kegiatan tridharma perguruan tinggi, memadukan penguasaan ilmu kebidanan berbasis bukti dengan nilai-nilai kepedulian terhadap kesehatan ibu dan anak.
              </p>
            </article>

            <article class="bg-light-surface-container rounded-lg p-gutter-xl border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col gap-gutter-md h-full">
              <div class="flex items-center gap-gutter-md">
                <div class="w-12 h-12 rounded-md bg-light-secondary-container text-light-on-secondary-container flex items-center justify-center shrink-0">
                  <i data-lucide="flag" class="icon icon-feature"></i>
                </div>
                <h3 class="font-headline text-headline-md text-light-on-surface">Misi</h3>
              </div>
              <ul class="flex flex-col gap-gutter-md">
                @foreach ($visionMission->missions ?? [] as $mission)
                  <li class="flex items-start gap-gutter-sm">
                    <i data-lucide="circle-check" class="icon icon-button shrink-0"></i>
                    <span class="font-body text-body-md text-light-on-surface-variant">{{ $mission }}</span>
                  </li>
                @endforeach
              </ul>
            </article>
          </div>
        </div>
      </section>
      @endif

      <!-- PROGRAM STUDI -->
      <section id="program-studi" data-spy-target="program-studi" class="bg-light-surface-container py-section-lg border-y border-light-outline-variant">
        <div class="max-w-[1240px] mx-auto px-gutter-lg lg:px-page-margin flex flex-col gap-gutter-xl">
          <div class="flex flex-col gap-gutter-sm max-w-prose">
            <span class="font-body text-label-lg text-light-primary">Program Pendidikan Vokasi</span>
            <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">
              Program Studi AKBIS
            </h2>
          </div>

          @if ($programs->isEmpty())
            <div class="bg-light-surface rounded-xl p-gutter-xl border border-light-outline-variant text-center flex flex-col items-center gap-gutter-sm">
              <span class="w-12 h-12 rounded-full bg-light-secondary-container text-light-primary flex items-center justify-center"><i data-lucide="graduation-cap" class="icon icon-feature"></i></span>
              <h3 class="font-headline text-title-lg text-light-on-surface">Belum ada program studi</h3>
              <p class="font-body text-body-md text-light-on-surface-variant max-w-md">Informasi program studi akan tampil di bagian ini setelah ditambahkan oleh administrator.</p>
            </div>
          @else
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-gutter-lg items-stretch">
              @foreach ($programs as $program)
                <div class="bg-light-surface rounded-xl border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] overflow-hidden grid grid-cols-1 sm:grid-cols-12 items-stretch">
                  <div class="sm:col-span-5 min-h-[200px]">
                    <img src="{{ $program->imageUrl() }}" alt="Pembelajaran {{ $program->name }} AKBIS" class="w-full h-full min-h-[200px] object-cover" loading="lazy">
                  </div>
                  <div class="sm:col-span-7 p-gutter-lg flex flex-col gap-gutter-md">
                    <div class="flex flex-wrap items-center gap-2">
                      <span class="inline-flex items-center px-gutter-md py-gutter-xs rounded-full bg-light-primary-container text-light-on-primary-container font-body text-label-sm">{{ $program->level }}</span>
                      @if ($program->accreditation)
                        <span class="inline-flex items-center px-gutter-md py-gutter-xs rounded-full bg-light-secondary-container text-light-secondary font-body text-label-sm">Akreditasi {{ $program->accreditation }}</span>
                      @endif
                    </div>
                    <h3 class="font-headline text-headline-md text-light-on-surface">{{ $program->name }}</h3>
                    <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $program->description }}</p>
                    <dl class="grid grid-cols-2 gap-gutter-sm pt-gutter-sm border-t border-light-outline-variant">
                      <div class="flex flex-col">
                        <dt class="font-body text-label-sm text-light-on-surface-variant">Masa Studi</dt>
                        <dd class="font-body text-label-lg text-light-on-surface">{{ $program->duration }}</dd>
                      </div>
                      <div class="flex flex-col">
                        <dt class="font-body text-label-sm text-light-on-surface-variant">Gelar Lulusan</dt>
                        <dd class="font-body text-label-lg text-light-on-surface">{{ $program->degree }}</dd>
                      </div>
                    </dl>
                    <a href="{{ route('program-studi') }}" class="self-start min-h-[44px] inline-flex items-center gap-2 font-body text-label-lg text-light-primary hover:text-light-secondary transition-colors">
                      <span>Lihat Detail Program</span>
                      <i data-lucide="arrow-right" class="icon icon-button"></i>
                    </a>
                  </div>
                </div>
              @endforeach
            </div>
          @endif
        </div>
      </section>

      <!-- FASILITAS -->
      <section id="fasilitas" data-spy-target="fasilitas" class="bg-light-surface py-section-lg">
        <div class="max-w-[1240px] mx-auto px-gutter-lg lg:px-page-margin flex flex-col gap-gutter-xl">
          <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
            <div class="flex flex-col gap-gutter-sm max-w-prose">
              <span class="font-body text-label-lg text-light-primary">Sarana Pembelajaran</span>
              <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">
                Fasilitas Kampus Terpadu
              </h2>
            </div>
            <p class="font-body text-body-md text-light-on-surface-variant max-w-md text-pretty">
              Lingkungan belajar yang tenang, bersih, dan dilengkapi perangkat simulasi klinis sesuai standar pelayanan kebidanan nasional.
            </p>
          </div>

          @if ($facilities->isEmpty())
            <div class="bg-light-surface-container rounded-xl p-gutter-xl border border-light-outline-variant text-center flex flex-col items-center gap-gutter-sm">
              <span class="w-12 h-12 rounded-full bg-light-secondary-container text-light-primary flex items-center justify-center"><i data-lucide="building-2" class="icon icon-feature"></i></span>
              <h3 class="font-headline text-title-lg text-light-on-surface">Belum ada data fasilitas</h3>
              <p class="font-body text-body-md text-light-on-surface-variant max-w-md">Data fasilitas kampus akan tampil di bagian ini setelah ditambahkan oleh administrator.</p>
            </div>
          @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-lg items-stretch">
              @foreach ($facilities as $facility)
                <article class="bg-light-surface-container rounded-lg p-gutter-md border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col gap-gutter-md h-full">
                  <img src="{{ $facility->imageUrl() }}" alt="{{ $facility->name }} — AKBIS" class="w-full h-44 object-cover rounded-md" loading="lazy">
                  <div class="flex flex-col gap-2 px-gutter-xs pb-gutter-xs">
                    <span class="self-start inline-flex items-center px-2 py-1 rounded-full bg-light-primary-container text-light-on-primary-container font-body text-label-sm">{{ $facility->category }}</span>
                    <h3 class="font-headline text-title-lg text-light-on-surface">{{ $facility->name }}</h3>
                    <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $facility->description }}</p>
                  </div>
                </article>
              @endforeach
            </div>
          @endif

          <div class="flex justify-center pt-gutter-xs">
            <a href="{{ route('fasilitas') }}" class="inline-flex items-center justify-center gap-2 min-h-[44px] px-gutter-lg py-gutter-sm rounded border border-light-secondary bg-light-surface text-light-secondary font-body text-label-lg hover:bg-light-secondary-container transition-colors duration-state-change">
              <span>Lihat Semua Fasilitas</span>
              <i data-lucide="arrow-right" class="icon icon-button"></i>
            </a>
          </div>
        </div>
      </section>

      <!-- PENGABDIAN MASYARAKAT -->
      <section id="pengabdian" data-spy-target="pengabdian" class="bg-peach-soft py-section-lg border-y border-light-outline-variant">
        <div class="max-w-[1240px] mx-auto px-gutter-lg lg:px-page-margin flex flex-col gap-gutter-xl">
          <div class="flex flex-col items-center text-center gap-gutter-md max-w-2xl mx-auto">
            <span class="inline-flex items-center gap-2 px-gutter-md py-gutter-xs rounded-full bg-light-surface-container border border-light-outline-variant text-light-primary font-body text-label-sm">
              <i data-lucide="heart-handshake" class="icon icon-button"></i>
              <span>Program Unggulan AKBIS</span>
            </span>
            <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface text-balance">
              Pengabdian Masyarakat untuk Kesehatan Keluarga
            </h2>
            <p class="font-body text-body-lg text-light-on-surface-variant text-pretty leading-relaxed">
              Wujud nyata kepedulian dosen dan mahasiswi AKBIS dalam mendampingi ibu hamil, balita, dan keluarga di wilayah binaan melalui layanan edukasi serta pemeriksaan kesehatan langsung.
            </p>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-xl items-stretch">
            @forelse ($latestServices as $service)
              <article class="bg-light-surface-container rounded-xl overflow-hidden border border-light-outline-variant shadow-[0_10px_30px_rgba(48,37,32,0.07)] flex flex-col justify-between h-full transition-transform duration-state-change ease-state-change hover:-translate-y-0.5">
                <div>
                  <img src="{{ $service->imageUrl() }}" alt="Kegiatan {{ $service->title }} — AKBIS Bina Sehat" class="w-full h-64 object-cover" loading="lazy">
                  <div class="p-gutter-lg flex flex-col gap-gutter-md">
                    <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                      <span class="inline-flex items-center px-gutter-md py-gutter-xs rounded-full bg-light-primary-container text-light-on-primary-container font-body text-label-sm">{{ $service->category }}</span>
                      <span class="inline-flex items-center gap-2 font-body text-label-sm text-light-on-surface-variant tabular-nums">
                        <i data-lucide="calendar-days" class="icon icon-button"></i>
                        <span>{{ $service->formattedEventDate() }}</span>
                      </span>
                    </div>
                    <h3 class="font-headline text-headline-md text-light-on-surface">{{ $service->title }}</h3>
                    <div class="inline-flex items-center gap-2 text-light-secondary">
                      <i data-lucide="map-pin" class="icon icon-button"></i>
                      <span class="font-body text-label-sm">{{ $service->location }}</span>
                    </div>
                    <p class="font-body text-body-md text-light-on-surface-variant text-pretty leading-relaxed">{{ $service->excerpt(150) }}</p>
                  </div>
                </div>
                <footer class="px-gutter-lg pb-gutter-lg pt-gutter-md border-t border-light-outline-variant flex items-center justify-between gap-gutter-sm">
                  <span class="font-body text-label-sm text-light-on-surface-variant">{{ $service->organizer }}</span>
                  <a href="{{ route('pengabdian.show', $service->slug) }}" class="min-h-[44px] inline-flex items-center gap-2 text-light-primary font-body text-label-lg hover:text-light-secondary transition-colors duration-state-change shrink-0">
                    <span>Lihat Detail</span>
                    <i data-lucide="arrow-right" class="icon icon-button"></i>
                  </a>
                </footer>
              </article>
            @empty
              <div class="md:col-span-2 bg-light-surface-container rounded-xl p-gutter-xl border border-light-outline-variant text-center flex flex-col items-center gap-gutter-sm">
                <span class="w-12 h-12 rounded-full bg-light-secondary-container text-light-primary flex items-center justify-center"><i data-lucide="heart-handshake" class="icon icon-feature"></i></span>
                <h3 class="font-headline text-title-lg text-light-on-surface">Belum ada kegiatan pengabdian masyarakat</h3>
                <p class="font-body text-body-md text-light-on-surface-variant max-w-md">Kegiatan pengabdian masyarakat yang telah dipublikasikan akan tampil di bagian ini.</p>
              </div>
            @endforelse
          </div>

          <div class="flex justify-center pt-gutter-sm">
            <a href="{{ route('pengabdian.index') }}" class="inline-flex items-center justify-center gap-gutter-sm min-h-[44px] px-gutter-xl py-gutter-md rounded bg-light-secondary text-light-on-secondary font-body text-label-lg shadow-[0_6px_20px_rgba(112,72,61,0.2)] hover:bg-light-primary transition-colors duration-state-change">
              <i data-lucide="heart-handshake" class="icon icon-button"></i>
              <span>Lihat Semua Kegiatan</span>
              <i data-lucide="arrow-right" class="icon icon-button"></i>
            </a>
          </div>
        </div>
      </section>

      <!-- BERITA TERKINI & PENGUMUMAN -->
      <section id="berita" data-spy-target="informasi" class="bg-light-surface py-section-lg">
        <div class="max-w-[1240px] mx-auto px-gutter-lg lg:px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl">

          <div class="lg:col-span-8 flex flex-col gap-gutter-lg">
            <div class="flex flex-wrap items-end justify-between gap-gutter-md">
              <div class="flex flex-col gap-2">
                <span class="font-body text-label-lg text-light-primary">Kabar Kampus</span>
                <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">Berita Terkini</h2>
              </div>
              <a href="{{ route('berita.index') }}" class="inline-flex items-center gap-2 font-body text-label-lg text-light-primary hover:text-light-secondary transition-colors duration-state-change">
                <span>Lihat Semua Berita</span>
                <i data-lucide="arrow-right" class="icon icon-button"></i>
              </a>
            </div>

            @if ($latestNews->isEmpty())
              <div class="bg-light-surface-container rounded-xl p-gutter-xl border border-light-outline-variant text-center flex flex-col items-center gap-gutter-sm">
                <span class="w-12 h-12 rounded-full bg-light-secondary-container text-light-primary flex items-center justify-center"><i data-lucide="newspaper" class="icon icon-feature"></i></span>
                <h3 class="font-headline text-title-lg text-light-on-surface">Belum ada berita</h3>
                <p class="font-body text-body-md text-light-on-surface-variant max-w-md">Berita kampus yang telah dipublikasikan akan tampil di bagian ini.</p>
              </div>
            @else
              <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
                @foreach ($latestNews as $news)
                  <article class="bg-light-surface-container rounded-lg p-gutter-md border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col gap-gutter-md h-full transition-transform duration-state-change hover:-translate-y-0.5">
                    <a href="{{ route('berita.show', $news->slug) }}" class="block rounded-md overflow-hidden" tabindex="-1" aria-hidden="true">
                      <img src="{{ $news->imageUrl() }}" alt="{{ $news->imageAlt() }}" class="w-full h-40 object-cover" loading="lazy">
                    </a>
                    <div class="flex flex-col gap-2 px-gutter-xs pb-gutter-xs flex-1">
                      <span class="font-body text-label-sm text-light-primary tabular-nums">{{ $news->category }} • {{ $news->formattedDate('d M Y') }}</span>
                      <h3 class="font-headline text-title-lg text-light-on-surface">
                        <a href="{{ route('berita.show', $news->slug) }}" class="hover:text-light-primary transition-colors">{{ $news->title }}</a>
                      </h3>
                      <p class="font-body text-body-md text-light-on-surface-variant text-pretty leading-relaxed">{{ $news->excerptText(130) }}</p>
                      <a href="{{ route('berita.show', $news->slug) }}" class="mt-auto pt-gutter-xs inline-flex items-center gap-2 font-body text-label-lg text-light-primary hover:text-light-secondary transition-colors">
                        <span>Baca Selengkapnya</span>
                        <i data-lucide="arrow-right" class="icon icon-button"></i>
                      </a>
                    </div>
                  </article>
                @endforeach
              </div>
            @endif
          </div>

          <div id="pengumuman" data-spy-target="informasi" class="lg:col-span-4 flex flex-col gap-gutter-lg">
            <div class="flex flex-col gap-2">
              <span class="font-body text-label-lg text-light-primary">Papan Informasi</span>
              <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">Pengumuman</h2>
            </div>

            @if ($latestAnnouncements->isEmpty())
              <div class="bg-light-surface-container rounded-xl p-gutter-lg border border-light-outline-variant text-center flex flex-col items-center gap-gutter-sm">
                <span class="w-10 h-10 rounded-full bg-light-secondary-container text-light-primary flex items-center justify-center"><i data-lucide="megaphone" class="icon icon-card"></i></span>
                <p class="font-body text-body-md text-light-on-surface-variant">Belum ada pengumuman yang dipublikasikan.</p>
              </div>
            @else
              <div class="bg-light-surface-container rounded-xl border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] divide-y divide-light-outline-variant">
                @foreach ($latestAnnouncements as $announcement)
                  <a href="{{ route('pengumuman') }}#pengumuman-{{ $announcement->id }}" class="p-gutter-lg flex flex-col gap-2 hover:bg-light-surface-container-low transition-colors duration-state-change">
                    <div class="flex items-center gap-gutter-sm">
                      @if ($announcement->is_priority)
                        <span class="inline-block w-2 h-2 rounded-full bg-primary-terracotta shrink-0" aria-hidden="true"></span>
                      @endif
                      <span class="font-body text-label-sm {{ $announcement->is_priority ? 'text-light-primary' : 'text-light-on-surface-variant' }} tabular-nums">{{ $announcement->formattedDate('d M Y') }}</span>
                    </div>
                    <h3 class="font-headline text-title-md text-light-on-surface">{{ $announcement->title }}</h3>
                  </a>
                @endforeach
              </div>
            @endif

            <a href="{{ route('pengumuman') }}" class="self-start inline-flex items-center gap-2 font-body text-label-lg text-light-primary hover:text-light-secondary transition-colors duration-state-change">
              <span>Lihat Semua Pengumuman</span>
              <i data-lucide="arrow-right" class="icon icon-button"></i>
            </a>
          </div>

        </div>
      </section>
@endsection
