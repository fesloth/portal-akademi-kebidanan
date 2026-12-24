@extends('layouts.public')

@section('title', 'Profil Institusi — '.$profile->name.' (AKBIS)')

@section('content')
<!-- BREADCRUMB -->
      <div class="bg-light-surface border-b border-light-outline-variant">
        <div class="max-w-[1240px] mx-auto px-gutter-lg lg:px-page-margin py-gutter-md">
          <nav aria-label="Breadcrumb" class="flex items-center gap-2 flex-wrap">
            <a href="{{ route('home') }}" class="font-body text-label-sm text-light-on-surface-variant hover:text-light-primary transition-colors duration-state-change">Beranda</a>
            <span class="font-body text-label-sm text-light-outline" aria-hidden="true">/</span>
            <span aria-current="page" class="font-body text-label-sm text-light-primary">Profil Institusi</span>
          </nav>
        </div>
      </div>

      <!-- PAGE HERO -->
      <section class="bg-peach-soft py-section-sm lg:py-section-md border-b border-light-outline-variant">
        <div class="max-w-[1240px] mx-auto px-gutter-lg lg:px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-center">
          <div class="lg:col-span-7 flex flex-col gap-gutter-md">
            <span class="self-start inline-flex items-center gap-2 px-gutter-md py-gutter-xs rounded-full bg-light-surface-container border border-light-outline-variant text-light-primary font-body text-label-sm">
              <i data-lucide="landmark" class="icon icon-button"></i>
              <span>Tentang AKBIS</span>
            </span>
            <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-light-on-surface text-balance">Profil Institusi</h1>
            <p class="font-body text-body-lg text-light-on-surface-variant max-w-prose text-pretty leading-relaxed">{{ $profile->tagline }}</p>
            <div class="grid grid-cols-3 gap-gutter-md pt-gutter-sm border-t border-light-outline-variant max-w-lg">
              <div class="flex flex-col">
                <span class="font-headline text-title-lg text-light-primary tabular-nums">{{ $profile->founded_year ?: '-' }}</span>
                <span class="font-body text-label-sm text-light-on-surface-variant">Tahun Berdiri</span>
              </div>
              <div class="flex flex-col">
                <span class="font-headline text-title-lg text-light-primary">{{ $profile->accreditation ?: '-' }}</span>
                <span class="font-body text-label-sm text-light-on-surface-variant">Akreditasi</span>
              </div>
              <div class="flex flex-col">
                <span class="font-headline text-title-lg text-light-primary">{{ $profile->short_name }}</span>
                <span class="font-body text-label-sm text-light-on-surface-variant">Nama Singkat</span>
              </div>
            </div>
          </div>
          <div class="lg:col-span-5">
            <div class="bg-light-surface-container p-gutter-sm lg:p-gutter-md rounded-xl border border-light-outline-variant shadow-[0_14px_40px_rgba(48,37,32,0.08)] flex flex-col gap-2">
              <img src="{{ asset('assets/images/hero-campus.png') }}" alt="Mahasiswi {{ $profile->name }} di lingkungan kampus" class="w-full h-[220px] lg:h-[300px] object-cover rounded-lg">
              <div class="px-gutter-xs py-gutter-xs flex items-center justify-between gap-gutter-sm">
                <span class="font-body text-label-sm text-light-on-surface-variant">Lingkungan belajar vokasi kebidanan AKBIS</span>
                @if ($profile->founded_year)
                  <span class="font-body text-label-sm text-light-primary shrink-0">Sejak {{ $profile->founded_year }}</span>
                @endif
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- SEJARAH & IDENTITAS -->
      <section class="bg-light-surface py-section-md lg:py-section-lg">
        <div class="max-w-[1240px] mx-auto px-gutter-lg lg:px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
          <div class="lg:col-span-7 flex flex-col gap-gutter-md">
            <span class="font-body text-label-lg text-light-primary">Sejarah Singkat</span>
            <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">
              Mendidik Bidan{{ $profile->founded_year ? ' Sejak '.$profile->founded_year : '' }}
            </h2>
            <p class="font-body text-body-lg text-light-on-surface-variant text-pretty leading-relaxed">
              {{ $profile->history }}
            </p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md pt-gutter-sm">
              <article class="bg-light-surface-container rounded-lg p-gutter-lg border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex gap-gutter-md">
                <div class="w-11 h-11 rounded-md bg-light-primary-container text-light-on-primary-container flex items-center justify-center shrink-0">
                  <i data-lucide="graduation-cap" class="icon icon-feature"></i>
                </div>
                <div class="flex flex-col gap-2">
                  <h3 class="font-headline text-title-md text-light-on-surface">Pendidikan Vokasi</h3>
                  <p class="font-body text-body-md text-light-on-surface-variant">Program vokasi kebidanan dengan pembelajaran berbasis praktik klinik dan laboratorium.</p>
                </div>
              </article>
              <article class="bg-light-surface-container rounded-lg p-gutter-lg border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex gap-gutter-md">
                <div class="w-11 h-11 rounded-md bg-light-secondary-container text-light-primary flex items-center justify-center shrink-0">
                  <i data-lucide="users" class="icon icon-feature"></i>
                </div>
                <div class="flex flex-col gap-2">
                  <h3 class="font-headline text-title-md text-light-on-surface">Pengabdian Nyata</h3>
                  <p class="font-body text-body-md text-light-on-surface-variant">Terjun langsung mendampingi masyarakat bersama dosen dan bidan praktisi.</p>
                </div>
              </article>
            </div>
          </div>

          <div class="lg:col-span-5 w-full">
            <div class="bg-light-surface-container rounded-xl p-gutter-lg border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col gap-gutter-md">
              <div class="pb-gutter-sm border-b border-light-outline-variant">
                <h2 class="font-headline text-title-lg text-light-on-surface">Identitas Institusi</h2>
              </div>
              <dl class="flex flex-col gap-gutter-md">
                <div class="flex flex-col gap-2">
                  <dt class="font-body text-label-sm text-light-on-surface-variant">Nama Lengkap</dt>
                  <dd class="font-body text-body-md text-light-on-surface">{{ $profile->name }} ({{ $profile->short_name }})</dd>
                </div>
                @if ($profile->accreditation)
                <div class="flex flex-col gap-2">
                  <dt class="font-body text-label-sm text-light-on-surface-variant">Akreditasi</dt>
                  <dd class="font-body text-body-md text-light-on-surface">{{ $profile->accreditation }}</dd>
                </div>
                @endif
                <div class="flex flex-col gap-2">
                  <dt class="font-body text-label-sm text-light-on-surface-variant">Alamat</dt>
                  <dd class="font-body text-body-md text-light-on-surface">{{ $profile->address }}</dd>
                </div>
                <div class="flex flex-col gap-2">
                  <dt class="font-body text-label-sm text-light-on-surface-variant">Telepon</dt>
                  <dd class="font-body text-body-md text-light-on-surface tabular-nums">{{ $profile->phone }}</dd>
                </div>
                <div class="flex flex-col gap-2">
                  <dt class="font-body text-label-sm text-light-on-surface-variant">Email</dt>
                  <dd class="font-body text-body-md text-light-on-surface break-all">{{ $profile->email }}</dd>
                </div>
                @if ($profile->operational_hours)
                <div class="flex flex-col gap-2">
                  <dt class="font-body text-label-sm text-light-on-surface-variant">Jam Layanan</dt>
                  <dd class="font-body text-body-md text-light-on-surface">{{ $profile->operational_hours }}</dd>
                </div>
                @endif
                @if ($profile->website)
                <div class="flex flex-col gap-2">
                  <dt class="font-body text-label-sm text-light-on-surface-variant">Situs Web</dt>
                  <dd class="font-body text-body-md text-light-on-surface break-all">{{ $profile->website }}</dd>
                </div>
                @endif
              </dl>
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
            </div>
          </div>
        </div>
      </section>
      @endif

      @if ($visionMission)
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

      @if (! empty($visionMission->core_values))
      <!-- NILAI INSTITUSI -->
      <section class="bg-light-surface-container py-section-lg border-y border-light-outline-variant">
        <div class="max-w-[1240px] mx-auto px-gutter-lg lg:px-page-margin flex flex-col gap-gutter-xl">
          <div class="flex flex-col gap-gutter-sm max-w-prose">
            <span class="font-body text-label-lg text-light-primary">Nilai Institusi</span>
            <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">{{ $profile->tagline }}</h2>
          </div>
          <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
            @foreach ($visionMission->core_values as $value)
              <article class="bg-light-surface rounded-lg p-gutter-xl border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col gap-gutter-md h-full">
                <div class="w-12 h-12 rounded-md bg-light-primary-container text-light-on-primary-container flex items-center justify-center">
                  <i data-lucide="sparkles" class="icon icon-feature"></i>
                </div>
                <h3 class="font-headline text-headline-md text-light-on-surface">{{ $value['title'] ?? '' }}</h3>
                <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $value['description'] ?? '' }}</p>
              </article>
            @endforeach
          </div>
        </div>
      </section>
      @endif
      @endif

      <section class="bg-peach-soft py-section-md border-t border-light-outline-variant">
        <div class="max-w-[1240px] mx-auto px-gutter-lg lg:px-page-margin">
          <div class="bg-light-surface-container rounded-xl border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] p-gutter-lg lg:p-gutter-xl flex flex-col lg:flex-row lg:items-center justify-between gap-gutter-lg">
            <div class="flex flex-col gap-gutter-sm max-w-2xl">
              <h2 class="font-headline text-headline-lg-mobile lg:text-headline-md text-light-on-surface text-balance">Kenali Program Studi AKBIS</h2>
              <p class="font-body text-body-md text-light-on-surface-variant text-pretty">Pelajari kurikulum, keunggulan, dan prospek karier lulusan program studi AKBIS.</p>
            </div>
            <div class="flex flex-wrap items-center gap-gutter-md shrink-0">
              <a href="{{ route('program-studi') }}" class="inline-flex items-center justify-center gap-gutter-sm min-h-[44px] px-gutter-xl py-gutter-md rounded bg-light-primary text-light-on-primary font-body text-label-lg shadow-[0_6px_20px_rgba(153,68,53,0.22)] hover:bg-light-secondary transition-colors duration-state-change">
                <span>Lihat Program Studi</span>
                <i data-lucide="arrow-right" class="icon icon-button"></i>
              </a>
              <a href="{{ route('kontak') }}" class="inline-flex items-center justify-center gap-gutter-sm min-h-[44px] px-gutter-lg py-gutter-md rounded border-2 border-light-secondary bg-light-surface-container text-light-secondary font-body text-label-lg hover:bg-light-secondary-container transition-colors duration-state-change">Hubungi Kami</a>
            </div>
          </div>
        </div>
      </section>
@endsection
