@extends('layouts.admin-guest')

@section('title', 'Masuk Administrator — AKBIS Bina Sehat')

@section('content')
<main class="min-h-screen grid grid-cols-1 lg:grid-cols-12 w-full overflow-x-hidden">
<section aria-label="Identitas Institusi AKBIS" class="lg:col-span-6 relative overflow-hidden bg-light-secondary text-light-on-primary min-h-[320px] lg:min-h-screen flex flex-col justify-between p-gutter-lg lg:p-page-margin">
    <img src="/assets/images/login-campus.png" alt="Mahasiswi Akademi Kebidanan Bina Sehat berdiskusi di lingkungan kampus" class="absolute inset-0 w-full h-full object-cover">
    <div class="absolute inset-0 bg-light-primary/80" aria-hidden="true"></div>
    <div class="absolute inset-0 bg-light-secondary/60" aria-hidden="true"></div>

    <div class="relative z-10 flex items-center gap-gutter-md">
      <div class="w-11 h-11 rounded-md bg-light-surface border border-light-primary-container flex items-center justify-center shrink-0 shadow-[0_4px_12px_rgba(48,37,32,0.12)]">
        <svg class="w-7 h-7" viewBox="0 0 36 36" fill="none" aria-hidden="true">
              <path d="M18 4L6 9.5V17.5C6 25.1 11.1 31.8 18 33.5C24.9 31.8 30 25.1 30 17.5V9.5L18 4Z" stroke="#B85C4B" stroke-width="2" fill="#FFF5EB"></path>
              <path d="M18 11C15.8 11 14 12.8 14 15C14 17.5 18 22 18 22C18 22 22 17.5 22 15C22 12.8 20.2 11 18 11Z" fill="#B85C4B"></path>
              <path d="M12.5 24.5C14.2 26.2 16 27 18 27C20 27 21.8 26.2 23.5 24.5" stroke="#70483D" stroke-width="2" stroke-linecap="round"></path>
            </svg>
      </div>
      <div class="flex flex-col">
        <span class="font-headline text-title-lg text-light-on-primary leading-tight">Akademi Kebidanan Bina Sehat</span>
        <span class="font-body text-label-sm text-light-surface">Portal Resmi Administrator Kampus</span>
      </div>
    </div>

    <div class="relative z-10 flex flex-col gap-gutter-md max-w-lg pt-gutter-xl">
      <span class="self-start inline-flex items-center gap-2 px-gutter-md py-gutter-xs rounded-full bg-light-secondary/80 border border-light-primary-container/50 text-light-on-primary font-body text-label-sm">
        <i data-lucide="shield-check" class="icon icon-topbar"></i><span>Sistem Informasi Akademik &amp; Konten</span>
      </span>
      <h1 class="font-display text-headline-lg-mobile lg:text-display-lg text-light-on-primary text-balance">Kelola Informasi, Wujudkan Pelayanan Terbaik.</h1>
      <p class="hidden sm:block font-body text-body-lg text-light-surface text-pretty">Pusat pengelolaan berita kampus, pengumuman akademik, dan dokumentasi program pengabdian masyarakat Akademi Kebidanan Bina Sehat.</p>
      <div class="hidden lg:flex items-center gap-2 pt-gutter-sm border-t border-light-primary-container/35">
        <i data-lucide="map-pin" class="icon icon-topbar"></i><span class="font-body text-label-sm text-light-surface">Yogyakarta, Indonesia — Terakreditasi LAM-PTKes</span>
      </div>
    </div>
  </section>

  <section aria-label="Formulir Masuk Administrator" class="lg:col-span-6 bg-light-surface flex items-center justify-center p-gutter-md sm:p-gutter-xl lg:p-page-margin">
    <div class="w-full max-w-[440px] bg-light-surface-container rounded-xl p-gutter-lg sm:p-gutter-xl border border-light-outline-variant shadow-[0_14px_40px_rgba(48,37,32,0.08)] flex flex-col gap-gutter-lg">
      <div class="flex flex-col gap-gutter-md">
        <div class="flex items-center gap-gutter-sm">
          <div class="w-10 h-10 rounded-md bg-light-secondary-container border border-light-outline-variant flex items-center justify-center shrink-0">
            <svg class="w-7 h-7" viewBox="0 0 36 36" fill="none" aria-hidden="true">
              <path d="M18 4L6 9.5V17.5C6 25.1 11.1 31.8 18 33.5C24.9 31.8 30 25.1 30 17.5V9.5L18 4Z" stroke="#B85C4B" stroke-width="2" fill="#FFF5EB"></path>
              <path d="M18 11C15.8 11 14 12.8 14 15C14 17.5 18 22 18 22C18 22 22 17.5 22 15C22 12.8 20.2 11 18 11Z" fill="#B85C4B"></path>
              <path d="M12.5 24.5C14.2 26.2 16 27 18 27C20 27 21.8 26.2 23.5 24.5" stroke="#70483D" stroke-width="2" stroke-linecap="round"></path>
            </svg>
          </div>
          <div class="flex flex-col">
            <span class="font-headline text-title-md text-light-on-surface leading-tight">AKBIS Bina Sehat</span>
            <span class="font-body text-label-sm text-light-on-surface-variant">Panel Administrator</span>
          </div>
        </div>
        <div class="flex flex-col gap-gutter-xs">
          <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">Selamat Datang</h2>
          <p class="font-body text-body-md text-light-on-surface-variant">Masuk ke panel administrator AKBIS.</p>
        </div>
      </div>

      @if (session('status'))
        <div role="status" class="bg-light-surface-container-low border border-light-outline-variant rounded-md p-gutter-md flex items-start gap-gutter-sm">
          <i data-lucide="circle-check" class="icon icon-button text-light-primary mt-0.5"></i>
          <p class="font-body text-body-md text-light-on-surface-variant">{{ session('status') }}</p>
        </div>
      @endif

      @if ($errors->any())
        <div id="login-error" role="alert" class="bg-terracotta-soft border border-light-primary rounded-md p-gutter-md flex items-start gap-gutter-sm">
          <i data-lucide="circle-alert" class="icon icon-button text-light-primary mt-0.5"></i>
          <p id="login-error-text" class="font-body text-body-md text-light-on-primary-container">{{ $errors->first() }}</p>
        </div>
      @endif

      <form id="admin-login-form" method="POST" action="{{ route('admin.login.submit') }}" novalidate class="flex flex-col gap-gutter-md">
        @csrf

        <div class="flex flex-col gap-gutter-xs">
          <label for="admin-email" class="font-body text-label-sm text-light-on-surface">Email Administrator</label>
          <div class="relative">
            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-light-on-surface-variant pointer-events-none inline-flex items-center justify-center"><i data-lucide="mail" class="icon icon-button"></i></span>
            <input id="admin-email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" autofocus placeholder="nama@akbisbinasehat.ac.id" required class="w-full min-h-[44px] pl-10 pr-gutter-md py-gutter-sm rounded border border-light-outline bg-light-surface text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-light-primary font-body text-body-md @error('email') border-light-primary bg-terracotta-soft @enderror" @error('email') aria-invalid="true" aria-describedby="login-error" @enderror>
          </div>
        </div>

        <div class="flex flex-col gap-gutter-xs">
          <label for="admin-password" class="font-body text-label-sm text-light-on-surface">Kata Sandi</label>
          <div class="relative" x-data="{ showPassword: false }">
            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-light-on-surface-variant pointer-events-none inline-flex items-center justify-center"><i data-lucide="lock" class="icon icon-button"></i></span>
            <input id="admin-password" name="password" :type="showPassword ? 'text' : 'password'" autocomplete="current-password" placeholder="Masukkan kata sandi" required class="w-full min-h-[44px] pl-10 pr-12 py-gutter-sm rounded border border-light-outline bg-light-surface text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-light-primary font-body text-body-md @error('password') border-light-primary bg-terracotta-soft @enderror" @error('password') aria-invalid="true" aria-describedby="login-error" @enderror>
            <button type="button" @click="showPassword = !showPassword" :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'" :aria-pressed="showPassword.toString()" class="absolute inset-y-0 right-0 w-11 inline-flex items-center justify-center text-light-on-surface-variant hover:text-light-primary rounded-r focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary">
              <span x-show="!showPassword" class="inline-flex items-center justify-center"><i data-lucide="eye" class="icon icon-button"></i></span>
              <span x-show="showPassword" x-cloak class="inline-flex items-center justify-center"><i data-lucide="eye-off" class="icon icon-button"></i></span>
            </button>
          </div>
        </div>

        <div class="flex items-center justify-between gap-gutter-sm">
          <label for="remember-me" class="inline-flex items-center gap-2 font-body text-body-md text-light-on-surface-variant cursor-pointer">
            <input id="remember-me" name="remember" type="checkbox" value="1" @checked(old('remember')) class="rounded border-light-outline text-light-primary focus:ring-light-primary w-4 h-4">
            <span>Ingat Saya</span>
          </label>
          <span class="font-body text-label-sm text-light-on-surface-variant">Akses terbatas</span>
        </div>

        <button type="submit" class="btn btn-primary w-full">
          <i data-lucide="arrow-right" class="icon icon-button"></i><span>Masuk</span>
        </button>
      </form>

      <div class="rounded-lg bg-light-surface-container-low border border-light-outline-variant px-gutter-md py-gutter-sm flex items-start gap-gutter-sm">
        <i data-lucide="info" class="icon icon-button text-light-primary"></i>
        <p class="font-body text-label-sm text-light-on-surface-variant"><span class="font-semibold text-light-on-surface">Akses terbatas.</span> Halaman ini hanya untuk administrator AKBIS. Jangan bagikan kata sandi Anda kepada siapa pun.</p>
      </div>

      <a href="{{ route('home') }}" class="inline-flex items-center gap-2 font-body text-label-lg text-light-primary hover:text-light-secondary transition-colors self-start">
        <i data-lucide="arrow-left" class="icon icon-button"></i><span>Kembali ke Beranda</span>
      </a>
    </div>
  </section>
</main>
@endsection
