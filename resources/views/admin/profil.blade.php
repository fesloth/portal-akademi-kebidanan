@extends('layouts.admin')

@section('title', 'Kelola Profil Institusi — Panel Admin AKBIS')
@section('breadcrumb', 'Profil Institusi')
@section('main_attrs')
    x-data="profilePreview({{ Js::from(['shortName' => old('short_name', $profile->short_name), 'accreditation' => old('accreditation', $profile->accreditation), 'tagline' => old('tagline', $profile->tagline), 'address' => old('address', $profile->address), 'phone' => old('phone', $profile->phone), 'email' => old('email', $profile->email)]) }})"
@endsection

@section('content')
<section aria-label="Header Halaman" class="bg-light-surface-container rounded-xl p-gutter-lg lg:p-gutter-xl border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
  <div class="flex flex-col gap-gutter-xs">
    <h1 class="font-display text-headline-lg text-light-on-surface">Kelola Profil Institusi</h1>
    <p class="font-body text-body-md text-light-on-surface-variant text-pretty">Perbarui identitas, kontak, dan sejarah singkat Akademi Kebidanan Bina Sehat.</p>
  </div>
  <x-admin.badge variant="neutral" class="self-start sm:self-center"><i data-lucide="building-2" class="icon icon-topbar"></i><span>Profil Institusi</span></x-admin.badge>
</section>

@include('admin.partials.flash')

@if ($errors->any())
  <div id="validation-alert" role="alert" class="rounded-lg px-gutter-md py-gutter-sm bg-terracotta-soft border border-light-primary-container flex items-start gap-gutter-sm">
    <i data-lucide="info" class="icon icon-button text-light-primary mt-0.5"></i>
    <div class="flex flex-col gap-0.5">
      <span class="font-body text-label-lg text-light-primary">Periksa Isian Formulir</span>
      <span class="font-body text-body-md text-light-on-primary-container">Terdapat {{ $errors->count() }} isian yang belum valid. Periksa pesan kesalahan pada kolom terkait di bawah ini.</span>
    </div>
  </div>
@endif

<form method="POST" action="{{ route('admin.profil.update') }}" novalidate class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">
  @csrf
  @method('PUT')
  <section aria-labelledby="profil-utama" class="lg:col-span-8 bg-light-surface-container rounded-xl p-gutter-lg lg:p-gutter-xl border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col gap-gutter-md">
    <h2 id="profil-utama" class="font-headline text-title-lg text-light-on-surface pb-gutter-sm border-b border-light-outline-variant">Identitas Institusi</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
      <div class="flex flex-col gap-gutter-xs">
        <label for="nama-institusi" class="form-label">Nama Institusi <span class="text-light-primary" aria-hidden="true">*</span></label>
        <input id="nama-institusi" name="name" type="text" value="{{ old('name', $profile->name) }}" required aria-required="true" class="form-input @error('name') is-invalid @enderror">
        @error('name')<p class="form-error" role="alert"><i data-lucide="circle-alert" class="icon icon-button"></i><span>{{ $message }}</span></p>@enderror
      </div>
      <div class="flex flex-col gap-gutter-xs">
        <label for="nama-singkat" class="form-label">Nama Singkat <span class="text-light-primary" aria-hidden="true">*</span></label>
        <input id="nama-singkat" name="short_name" type="text" value="{{ old('short_name', $profile->short_name) }}" x-model="form.shortName" required aria-required="true" class="form-input @error('short_name') is-invalid @enderror">
        @error('short_name')<p class="form-error" role="alert"><i data-lucide="circle-alert" class="icon icon-button"></i><span>{{ $message }}</span></p>@enderror
      </div>
    </div>
    <div class="flex flex-col gap-gutter-xs">
      <label for="tagline" class="form-label">Tagline <span class="text-light-primary" aria-hidden="true">*</span></label>
      <input id="tagline" name="tagline" type="text" value="{{ old('tagline', $profile->tagline) }}" x-model="form.tagline" required aria-required="true" class="form-input @error('tagline') is-invalid @enderror">
      @error('tagline')<p class="form-error" role="alert"><i data-lucide="circle-alert" class="icon icon-button"></i><span>{{ $message }}</span></p>@enderror
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
      <div class="flex flex-col gap-gutter-xs">
        <label for="tahun-berdiri" class="form-label">Tahun Berdiri</label>
        <input id="tahun-berdiri" name="founded_year" type="text" inputmode="numeric" maxlength="4" value="{{ old('founded_year', $profile->founded_year) }}" placeholder="Contoh: 2004" class="form-input @error('founded_year') is-invalid @enderror">
        @error('founded_year')<p class="form-error" role="alert"><i data-lucide="circle-alert" class="icon icon-button"></i><span>{{ $message }}</span></p>@enderror
      </div>
      <div class="flex flex-col gap-gutter-xs">
        <label for="akreditasi" class="form-label">Akreditasi</label>
        <input id="akreditasi" name="accreditation" type="text" value="{{ old('accreditation', $profile->accreditation) }}" x-model="form.accreditation" placeholder="Contoh: Baik Sekali (LAM-PTKes)" class="form-input @error('accreditation') is-invalid @enderror">
        @error('accreditation')<p class="form-error" role="alert"><i data-lucide="circle-alert" class="icon icon-button"></i><span>{{ $message }}</span></p>@enderror
      </div>
    </div>
    <div class="flex flex-col gap-gutter-xs">
      <label for="alamat" class="form-label">Alamat <span class="text-light-primary" aria-hidden="true">*</span></label>
      <textarea id="alamat" name="address" rows="2" x-model="form.address" required aria-required="true" class="form-input @error('address') is-invalid @enderror">{{ old('address', $profile->address) }}</textarea>
      @error('address')<p class="form-error" role="alert"><i data-lucide="circle-alert" class="icon icon-button"></i><span>{{ $message }}</span></p>@enderror
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
      <div class="flex flex-col gap-gutter-xs">
        <label for="telepon" class="form-label">Nomor Telepon <span class="text-light-primary" aria-hidden="true">*</span></label>
        <input id="telepon" name="phone" type="tel" value="{{ old('phone', $profile->phone) }}" x-model="form.phone" required aria-required="true" class="form-input @error('phone') is-invalid @enderror">
        @error('phone')<p class="form-error" role="alert"><i data-lucide="circle-alert" class="icon icon-button"></i><span>{{ $message }}</span></p>@enderror
      </div>
      <div class="flex flex-col gap-gutter-xs">
        <label for="email" class="form-label">Email <span class="text-light-primary" aria-hidden="true">*</span></label>
        <input id="email" name="email" type="email" value="{{ old('email', $profile->email) }}" x-model="form.email" required aria-required="true" class="form-input @error('email') is-invalid @enderror">
        @error('email')<p class="form-error" role="alert"><i data-lucide="circle-alert" class="icon icon-button"></i><span>{{ $message }}</span></p>@enderror
      </div>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
      <div class="flex flex-col gap-gutter-xs">
        <label for="jam-layanan" class="form-label">Jam Layanan</label>
        <input id="jam-layanan" name="operational_hours" type="text" value="{{ old('operational_hours', $profile->operational_hours) }}" placeholder="Contoh: Senin–Jumat, 08.00–16.00 WIB" class="form-input @error('operational_hours') is-invalid @enderror">
        @error('operational_hours')<p class="form-error" role="alert"><i data-lucide="circle-alert" class="icon icon-button"></i><span>{{ $message }}</span></p>@enderror
      </div>
      <div class="flex flex-col gap-gutter-xs">
        <label for="website" class="form-label">Situs Web</label>
        <input id="website" name="website" type="url" value="{{ old('website', $profile->website) }}" placeholder="https://akbisbinasehat.ac.id" class="form-input @error('website') is-invalid @enderror">
        @error('website')<p class="form-error" role="alert"><i data-lucide="circle-alert" class="icon icon-button"></i><span>{{ $message }}</span></p>@enderror
      </div>
    </div>
    <div class="flex flex-col gap-gutter-xs">
      <label for="sejarah" class="form-label">Sejarah Singkat <span class="text-light-primary" aria-hidden="true">*</span></label>
      <textarea id="sejarah" name="history" rows="6" required aria-required="true" class="form-input @error('history') is-invalid @enderror">{{ old('history', $profile->history) }}</textarea>
      @error('history')<p class="form-error" role="alert"><i data-lucide="circle-alert" class="icon icon-button"></i><span>{{ $message }}</span></p>@enderror
    </div>
    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-gutter-sm pt-gutter-sm border-t border-light-outline-variant">
      <button type="submit" class="btn btn-primary flex-1"><i data-lucide="save" class="icon icon-button"></i><span>Simpan Perubahan</span></button>
      <a href="{{ route('admin.profil') }}" class="btn btn-ghost"><i data-lucide="rotate-ccw" class="icon icon-button"></i><span>Batalkan Perubahan</span></a>
    </div>
  </section>

  <section aria-labelledby="pratinjau-profil" class="lg:col-span-4 bg-light-surface-container rounded-xl p-gutter-lg border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col gap-gutter-md">
    <h2 id="pratinjau-profil" class="font-headline text-title-lg text-light-on-surface pb-gutter-sm border-b border-light-outline-variant">Pratinjau</h2>
    <div class="rounded-lg bg-light-surface-container-low border border-light-outline-variant p-gutter-md flex flex-col gap-gutter-sm">
      <div class="flex items-center gap-gutter-sm">
        <span class="w-11 h-11 rounded-md bg-light-surface border border-light-outline-variant flex items-center justify-center shrink-0">
          <svg class="w-7 h-7" viewBox="0 0 36 36" fill="none" aria-hidden="true">
            <path d="M18 4L6 9.5V17.5C6 25.1 11.1 31.8 18 33.5C24.9 31.8 30 25.1 30 17.5V9.5L18 4Z" stroke="#B85C4B" stroke-width="2" fill="#FFF5EB"></path>
            <path d="M18 11C15.8 11 14 12.8 14 15C14 17.5 18 22 18 22C18 22 22 17.5 22 15C22 12.8 20.2 11 18 11Z" fill="#B85C4B"></path>
            <path d="M12.5 24.5C14.2 26.2 16 27 18 27C20 27 21.8 26.2 23.5 24.5" stroke="#70483D" stroke-width="2" stroke-linecap="round"></path>
          </svg>
        </span>
        <div class="flex flex-col min-w-0">
          <span class="font-headline text-title-md text-light-on-surface leading-tight" x-text="form.shortName || 'AKBIS Bina Sehat'"></span>
          <span class="font-body text-label-sm text-light-on-surface-variant" x-text="form.accreditation || 'Akreditasi'"></span>
        </div>
      </div>
      <p class="font-body text-body-md text-light-on-surface-variant italic" x-text="'&ldquo;' + (form.tagline || 'Tagline institusi') + '&rdquo;'"></p>
      <div class="flex flex-col gap-gutter-sm text-body-md">
        <div class="flex items-start gap-2">
          <span class="text-light-primary shrink-0 inline-flex"><i data-lucide="map-pin" class="icon icon-button"></i></span>
          <div class="flex flex-col min-w-0"><span class="font-body text-label-sm text-light-on-surface-variant">Alamat</span><span class="font-body text-body-md text-light-on-surface" x-text="form.address || '-'"></span></div>
        </div>
        <div class="flex items-start gap-2">
          <span class="text-light-primary shrink-0 inline-flex"><i data-lucide="phone" class="icon icon-button"></i></span>
          <div class="flex flex-col min-w-0"><span class="font-body text-label-sm text-light-on-surface-variant">Telepon</span><span class="font-body text-body-md text-light-on-surface" x-text="form.phone || '-'"></span></div>
        </div>
        <div class="flex items-start gap-2">
          <span class="text-light-primary shrink-0 inline-flex"><i data-lucide="mail" class="icon icon-button"></i></span>
          <div class="flex flex-col min-w-0"><span class="font-body text-label-sm text-light-on-surface-variant">Email</span><span class="font-body text-body-md text-light-on-surface break-all" x-text="form.email || '-'"></span></div>
        </div>
      </div>
    </div>
    <p class="font-body text-label-sm text-light-on-surface-variant">Perubahan disimpan ke database dan langsung tampil di halaman publik.</p>
  </section>
</form>
@endsection
