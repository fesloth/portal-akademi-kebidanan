@extends('layouts.public')

@section('title', 'Kontak — Akademi Kebidanan Bina Sehat (AKBIS)')

@section('content')
<!-- BREADCRUMB -->
      <div class="bg-light-surface border-b border-light-outline-variant">
        <div class="max-w-[1240px] mx-auto px-gutter-lg lg:px-page-margin py-gutter-md">
          <nav aria-label="Breadcrumb" class="flex items-center gap-2 flex-wrap">
            <a href="{{ route('home') }}" class="font-body text-label-sm text-light-on-surface-variant hover:text-light-primary transition-colors duration-state-change">Beranda</a>
            <span class="font-body text-label-sm text-light-outline" aria-hidden="true">/</span>
            <span aria-current="page" class="font-body text-label-sm text-light-primary">Kontak</span>
          </nav>
        </div>
      </div>

      <!-- PAGE HERO -->
      <section class="bg-peach-soft py-section-sm lg:py-section-md border-b border-light-outline-variant">
        <div class="max-w-[1240px] mx-auto px-gutter-lg lg:px-page-margin grid-cols-1 lg:grid-cols-12 gap-gutter-lg lg:gap-gutter-xl items-center">
          <div class="lg:col-span-8 flex flex-col gap-gutter-md">
            <span class="self-start inline-flex items-center gap-2 px-gutter-md py-gutter-xs rounded-full bg-light-surface-container border border-light-outline-variant text-light-primary font-body text-label-sm">
              <i data-lucide="phone" class="icon icon-button"></i>
              <span>Layanan Informasi</span>
            </span>
            <h1 class="font-display text-display-lg-mobile lg:text-display-lg text-light-on-surface text-balance">Hubungi Kami</h1>
            <p class="font-body text-body-lg text-light-on-surface-variant max-w-prose text-pretty leading-relaxed">Punya pertanyaan seputar pendaftaran, program studi, fasilitas, atau kegiatan pengabdian masyarakat AKBIS? Tim kami siap membantu Anda.</p>
            <div class="flex flex-wrap items-center gap-gutter-sm pt-gutter-xs">
              <span class="inline-flex items-center gap-2 px-gutter-md py-gutter-xs rounded-full bg-light-surface-container border border-light-outline-variant text-light-primary font-body text-label-sm">
                <i data-lucide="clock" class="icon icon-button"></i>
                <span>{{ $profile->operational_hours ?: 'Senin–Jumat, 08.00–16.00 WIB' }}</span>
              </span>
            </div>
          </div>
          <div class="lg:col-span-4">
            <div class="bg-light-surface-container rounded-xl border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] p-gutter-lg flex flex-col gap-gutter-md">
              <div class="w-12 h-12 rounded-md bg-light-primary-container text-light-on-primary-container flex items-center justify-center">
                <i data-lucide="phone" class="icon icon-feature"></i>
              </div>
              <p class="font-headline text-title-lg text-light-on-surface leading-snug">{{ $profile->tagline }}</p>
              <p class="font-body text-body-md text-light-on-surface-variant">{{ $profile->name }} ({{ $profile->short_name }}) — Pendidikan vokasi kebidanan di Yogyakarta.</p>
            </div>
          </div>
        </div>
      </section>

      <!-- KARTU INFORMASI KONTAK -->
      <section class="bg-light-surface py-section-md">
        <div class="max-w-[1240px] mx-auto px-gutter-lg lg:px-page-margin">
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-lg items-stretch">
            <article class="bg-light-surface-container rounded-xl p-gutter-lg border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col gap-gutter-md h-full">
              <div class="w-11 h-11 rounded-md bg-light-primary-container text-light-on-primary-container flex items-center justify-center">
                <i data-lucide="map-pin" class="icon icon-feature"></i>
              </div>
              <div class="flex flex-col gap-2">
                <h2 class="font-headline text-title-lg text-light-on-surface">Alamat Kampus</h2>
                <p class="font-body text-body-md text-light-on-surface-variant text-pretty break-words">{{ $profile->address }}</p>
              </div>
              <div class="mt-auto"><a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($profile->address) }}" target="_blank" rel="noopener noreferrer" class="self-start inline-flex items-center gap-2 font-body text-label-lg text-light-primary hover:text-light-secondary transition-colors"><span>Buka di Google Maps</span><i data-lucide="arrow-right" class="icon icon-button"></i></a></div>
            </article>
            <article class="bg-light-surface-container rounded-xl p-gutter-lg border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col gap-gutter-md h-full">
              <div class="w-11 h-11 rounded-md bg-light-primary-container text-light-on-primary-container flex items-center justify-center">
                <i data-lucide="phone" class="icon icon-feature"></i>
              </div>
              <div class="flex flex-col gap-2">
                <h2 class="font-headline text-title-lg text-light-on-surface">Telepon</h2>
                <p class="font-body text-body-md text-light-on-surface-variant text-pretty break-words tabular-nums">{{ $profile->phone }}</p>
              </div>
              <div class="mt-auto"><a href="{{ $profile->phoneHref() }}" class="self-start inline-flex items-center gap-2 font-body text-label-lg text-light-primary hover:text-light-secondary transition-colors"><span>Hubungi via telepon</span><i data-lucide="arrow-right" class="icon icon-button"></i></a></div>
            </article>
            <article class="bg-light-surface-container rounded-xl p-gutter-lg border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col gap-gutter-md h-full">
              <div class="w-11 h-11 rounded-md bg-light-primary-container text-light-on-primary-container flex items-center justify-center">
                <i data-lucide="mail" class="icon icon-feature"></i>
              </div>
              <div class="flex flex-col gap-2">
                <h2 class="font-headline text-title-lg text-light-on-surface">Email</h2>
                <p class="font-body text-body-md text-light-on-surface-variant text-pretty break-words">{{ $profile->email }}</p>
              </div>
              <div class="mt-auto"><a href="mailto:{{ $profile->email }}" class="self-start inline-flex items-center gap-2 font-body text-label-lg text-light-primary hover:text-light-secondary transition-colors"><span>Kirim email</span><i data-lucide="arrow-right" class="icon icon-button"></i></a></div>
            </article>
            <article class="bg-light-surface-container rounded-xl p-gutter-lg border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col gap-gutter-md h-full">
              <div class="w-11 h-11 rounded-md bg-light-primary-container text-light-on-primary-container flex items-center justify-center">
                <i data-lucide="clock" class="icon icon-feature"></i>
              </div>
              <div class="flex flex-col gap-2">
                <h2 class="font-headline text-title-lg text-light-on-surface">Jam Layanan</h2>
                <p class="font-body text-body-md text-light-on-surface-variant text-pretty break-words">{{ $profile->operational_hours ?: 'Senin–Jumat, 08.00–16.00 WIB' }}</p>
              </div>
              <div class="mt-auto"><span class="font-body text-label-sm text-light-on-surface-variant">Sabtu–Minggu tutup</span></div>
            </article>
          </div>
        </div>
      </section>

      <!-- FORMULIR & PETA -->
      <section class="bg-light-surface-container py-section-md lg:py-section-lg border-y border-light-outline-variant">
        <div class="max-w-[1240px] mx-auto px-gutter-lg lg:px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">

          <!-- FORMULIR PESAN -->
          <div class="lg:col-span-7 bg-light-surface rounded-xl border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] p-gutter-lg lg:p-gutter-xl" x-data="contactForm({{ Js::from($profile->email) }})">
            <div class="flex flex-col gap-2 pb-gutter-md border-b border-light-outline-variant">
              <span class="font-body text-label-lg text-light-primary">Formulir Pesan</span>
              <h2 class="font-headline text-headline-lg-mobile lg:text-headline-md text-light-on-surface">Kirim Pesan kepada Kami</h2>
              <p class="font-body text-body-md text-light-on-surface-variant text-pretty">Isi formulir berikut. Setelah dikirim, aplikasi email Anda akan terbuka dengan pesan yang sudah terisi dan ditujukan ke {{ $profile->email }}. Anda juga dapat menghubungi kami langsung melalui telepon pada jam layanan.</p>
            </div>

            <!-- PESAN SUKSES -->
            <div x-show="submitted" x-transition role="status" aria-live="polite" class="mt-gutter-md flex items-start gap-gutter-sm rounded-lg border border-light-primary bg-light-secondary-container p-gutter-md">
              <i data-lucide="circle-check" class="icon icon-button"></i>
              <div class="flex flex-col gap-2">
                <p class="font-body text-label-lg text-light-on-surface">Aplikasi email Anda sedang dibuka.</p>
                <p class="font-body text-body-md text-light-on-surface-variant">Kirim pesan dari aplikasi email Anda. Bila tidak terbuka otomatis, kirim langsung ke <a href="mailto:{{ $profile->email }}" class="text-light-primary underline">{{ $profile->email }}</a>.</p>
              </div>
            </div>

            <form class="mt-gutter-lg flex flex-col gap-gutter-md" @submit.prevent="submit()" novalidate>
              <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
                <div class="flex flex-col gap-2">
                  <label for="contact-name" class="font-body text-label-sm text-light-on-surface-variant">Nama Lengkap <span class="text-light-primary" aria-hidden="true">*</span></label>
                  <input id="contact-name" name="name" type="text" x-model="name" autocomplete="name" placeholder="Contoh: Siti Aminah" :aria-invalid="errors.name ? 'true' : 'false'" aria-describedby="contact-name-error" class="w-full min-h-[44px] px-gutter-md py-gutter-sm rounded border bg-light-surface text-light-on-surface placeholder:text-light-on-surface-variant font-body text-body-md focus:ring-2 focus:ring-light-primary-container" :class="errors.name ? 'border-light-primary' : 'border-light-outline'">
                  <p id="contact-name-error" role="alert" x-show="errors.name" x-text="errors.name" class="font-body text-label-sm text-light-primary"></p>
                </div>

                <div class="flex flex-col gap-2">
                  <label for="contact-email" class="font-body text-label-sm text-light-on-surface-variant">Alamat Email <span class="text-light-primary" aria-hidden="true">*</span></label>
                  <input id="contact-email" name="email" type="email" x-model="email" autocomplete="email" placeholder="nama@email.com" :aria-invalid="errors.email ? 'true' : 'false'" aria-describedby="contact-email-error" class="w-full min-h-[44px] px-gutter-md py-gutter-sm rounded border bg-light-surface text-light-on-surface placeholder:text-light-on-surface-variant font-body text-body-md focus:ring-2 focus:ring-light-primary-container" :class="errors.email ? 'border-light-primary' : 'border-light-outline'">
                  <p id="contact-email-error" role="alert" x-show="errors.email" x-text="errors.email" class="font-body text-label-sm text-light-primary"></p>
                </div>
              </div>

              <div class="flex flex-col gap-2">
                <label for="contact-subject" class="font-body text-label-sm text-light-on-surface-variant">Subjek Pesan <span class="text-light-primary" aria-hidden="true">*</span></label>
                <input id="contact-subject" name="subject" type="text" x-model="subject" placeholder="Contoh: Informasi Pendaftaran Mahasiswa Baru" :aria-invalid="errors.subject ? 'true' : 'false'" aria-describedby="contact-subject-error" class="w-full min-h-[44px] px-gutter-md py-gutter-sm rounded border bg-light-surface text-light-on-surface placeholder:text-light-on-surface-variant font-body text-body-md focus:ring-2 focus:ring-light-primary-container" :class="errors.subject ? 'border-light-primary' : 'border-light-outline'">
                <p id="contact-subject-error" role="alert" x-show="errors.subject" x-text="errors.subject" class="font-body text-label-sm text-light-primary"></p>
              </div>

              <div class="flex flex-col gap-2">
                <label for="contact-message" class="font-body text-label-sm text-light-on-surface-variant">Isi Pesan <span class="text-light-primary" aria-hidden="true">*</span></label>
                <textarea id="contact-message" name="message" rows="5" x-model="message" placeholder="Tuliskan pertanyaan atau pesan Anda di sini..." :aria-invalid="errors.message ? 'true' : 'false'" aria-describedby="contact-message-error contact-message-hint" class="w-full px-gutter-md py-gutter-sm rounded border bg-light-surface text-light-on-surface placeholder:text-light-on-surface-variant font-body text-body-md focus:ring-2 focus:ring-light-primary-container" :class="errors.message ? 'border-light-primary' : 'border-light-outline'"></textarea>
                <p id="contact-message-hint" class="font-body text-label-sm text-light-on-surface-variant">Minimal 10 karakter.</p>
                <p id="contact-message-error" role="alert" x-show="errors.message" x-text="errors.message" class="font-body text-label-sm text-light-primary"></p>
              </div>

              <div class="flex flex-wrap items-center gap-gutter-md pt-gutter-xs">
                <button type="submit" class="min-h-[44px] inline-flex items-center justify-center gap-gutter-sm px-gutter-xl py-gutter-md rounded bg-light-primary text-light-on-primary font-body text-label-lg shadow-[0_6px_20px_rgba(153,68,53,0.22)] hover:bg-light-secondary transition-colors duration-state-change">
                  <i data-lucide="send" class="icon icon-button"></i>
                  <span>Kirim Pesan</span>
                </button>
                <button type="button" @click="name = ''; email = ''; subject = ''; message = ''; errors = {}; submitted = false" class="min-h-[44px] inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-md rounded border border-light-secondary bg-light-surface text-light-secondary font-body text-label-lg hover:bg-light-secondary-container transition-colors duration-state-change">
                  <span>Bersihkan</span>
                </button>
              </div>
            </form>
          </div>

          <!-- PETA & LOKASI -->
          <div class="lg:col-span-5 flex flex-col gap-gutter-lg">
            <div class="bg-light-surface rounded-xl border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] overflow-hidden">
              <div class="relative h-64 bg-light-secondary-container flex flex-col items-center justify-center gap-gutter-sm px-gutter-lg text-center">
                <i data-lucide="map-pin" class="icon icon-feature"></i>
                <p class="font-headline text-title-lg text-light-on-surface">Kampus {{ $profile->short_name ?: $profile->name }}</p>
                <p class="font-body text-body-md text-light-on-surface-variant">{{ $profile->address }}</p>
              </div>
              <div class="p-gutter-lg flex flex-col gap-gutter-sm">
                <h2 class="font-headline text-title-lg text-light-on-surface">Lokasi Kampus</h2>
                <p class="font-body text-body-md text-light-on-surface-variant text-pretty">Kampus berada di kawasan Sinduadi, Mlati, Sleman, mudah dijangkau dari pusat Kota Yogyakarta.</p>
                <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($profile->address) }}" target="_blank" rel="noopener noreferrer" class="self-start min-h-[44px] inline-flex items-center gap-2 font-body text-label-lg text-light-primary hover:text-light-secondary transition-colors">
                  <span>Buka di Google Maps</span>
                  <i data-lucide="external-link" class="icon icon-button"></i>
                </a>
              </div>
            </div>

            <div class="bg-light-surface rounded-xl border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] p-gutter-lg flex flex-col gap-gutter-md">
              <h2 class="font-headline text-title-lg text-light-on-surface">Media Sosial Resmi</h2>
              <p class="font-body text-body-md text-light-on-surface-variant text-pretty">Ikuti informasi dan kegiatan terbaru AKBIS melalui kanal media sosial resmi kami.</p>
              <div class="flex flex-wrap items-center gap-gutter-sm">
                <a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer" aria-label="Instagram AKBIS" class="w-10 h-10 rounded-full bg-light-secondary-container text-light-primary border border-light-outline-variant flex items-center justify-center hover:bg-light-primary-container transition-colors duration-state-change"><svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M7.8 2h8.4C19.4 2 22 4.6 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8C4.6 22 2 19.4 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2m-.2 2A3.6 3.6 0 0 0 4 7.6v8.8C4 18.39 5.61 20 7.6 20h8.8a3.6 3.6 0 0 0 3.6-3.6V7.6C20 5.61 18.39 4 16.4 4H7.6m9.65 1.5a1.25 1.25 0 0 1 1.25 1.25A1.25 1.25 0 0 1 17.25 8 1.25 1.25 0 0 1 16 6.75a1.25 1.25 0 0 1 1.25-1.25M12 7a5 5 0 0 1 5 5 5 5 0 0 1-5 5 5 5 0 0 1-5-5 5 5 0 0 1 5-5m0 2a3 3 0 0 0-3 3 3 3 0 0 0 3 3 3 3 0 0 0 3-3 3 3 0 0 0-3-3z"></path></svg></a>
                <a href="https://www.facebook.com/" target="_blank" rel="noopener noreferrer" aria-label="Facebook AKBIS" class="w-10 h-10 rounded-full bg-light-secondary-container text-light-primary border border-light-outline-variant flex items-center justify-center hover:bg-light-primary-container transition-colors duration-state-change"><svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2.04c-5.5 0-10 4.49-10 10.02 0 5 3.66 9.15 8.44 9.9v-7H7.9v-2.9h2.54V9.85c0-2.51 1.49-3.89 3.78-3.89 1.09 0 2.23.19 2.23.19v2.47h-1.26c-1.24 0-1.63.77-1.63 1.56v1.88h2.78l-.45 2.9h-2.33v7a10 10 0 0 0 8.44-9.9c0-5.53-4.5-10.02-10-10.02z"></path></svg></a>
                <a href="https://www.youtube.com/" target="_blank" rel="noopener noreferrer" aria-label="YouTube AKBIS" class="w-10 h-10 rounded-full bg-light-secondary-container text-light-primary border border-light-outline-variant flex items-center justify-center hover:bg-light-primary-container transition-colors duration-state-change"><svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M10 15l5.19-3L10 9v6m11.56-7.83c.13.47.22 1.1.28 1.9.07.8.1 1.49.1 2.09L22 12c0 2.19-.16 3.8-.44 4.83-.25.9-.83 1.48-1.73 1.73-.47.13-1.33.22-2.65.28-1.3.07-2.49.1-3.59.1L12 19c-4.19 0-6.8-.16-7.83-.44-.9-.25-1.48-.83-1.73-1.73-.13-.47-.22-1.1-.28-1.9-.07-.8-.1-1.49-.1-2.09L2 12c0-2.19.16-3.8.44-4.83.25-.9.83-1.48 1.73-1.73.47-.13 1.33-.22 2.65-.28 1.3-.07 2.49-.1 3.59-.1L12 5c4.19 0 6.8.16 7.83.44.9.25 1.48.83 1.73 1.73z"></path></svg></a>
              </div>
            </div>
          </div>

        </div>
      </section>
@endsection
