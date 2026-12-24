@extends('layouts.admin')

@section('title', 'Kelola Sambutan Direktur — Panel Admin AKBIS')
@section('breadcrumb', 'Sambutan Direktur')

@section('content')
<section aria-label="Header Halaman" class="bg-light-surface-container rounded-xl p-gutter-lg lg:p-gutter-xl border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
  <div class="flex flex-col gap-gutter-xs">
    <h1 class="font-display text-headline-lg text-light-on-surface">Kelola Sambutan Direktur</h1>
    <p class="font-body text-body-md text-light-on-surface-variant text-pretty">Perbarui foto, judul, dan isi sambutan direktur yang tampil pada halaman beranda dan profil.</p>
  </div>
  <x-admin.badge variant="neutral" class="self-start sm:self-center"><i data-lucide="message-square-quote" class="icon icon-topbar"></i><span>Sambutan Direktur</span></x-admin.badge>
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

<form method="POST" action="{{ route('admin.sambutan.update') }}" enctype="multipart/form-data" novalidate class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">
  @csrf
  @method('PUT')
  <section aria-labelledby="isi-sambutan" class="lg:col-span-8 bg-light-surface-container rounded-xl p-gutter-lg lg:p-gutter-xl border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col gap-gutter-md">
    <h2 id="isi-sambutan" class="font-headline text-title-lg text-light-on-surface pb-gutter-sm border-b border-light-outline-variant">Isi Sambutan</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
      <div class="flex flex-col gap-gutter-xs">
        <label for="nama-direktur" class="form-label">Nama Direktur <span class="text-light-primary" aria-hidden="true">*</span></label>
        <input id="nama-direktur" name="name" type="text" value="{{ old('name', $greeting->name) }}" required aria-required="true" class="form-input @error('name') is-invalid @enderror">
        @error('name')<p class="form-error" role="alert"><i data-lucide="circle-alert" class="icon icon-button"></i><span>{{ $message }}</span></p>@enderror
      </div>
      <div class="flex flex-col gap-gutter-xs">
        <label for="jabatan-direktur" class="form-label">Jabatan <span class="text-light-primary" aria-hidden="true">*</span></label>
        <input id="jabatan-direktur" name="position" type="text" value="{{ old('position', $greeting->position) }}" required aria-required="true" class="form-input @error('position') is-invalid @enderror">
        @error('position')<p class="form-error" role="alert"><i data-lucide="circle-alert" class="icon icon-button"></i><span>{{ $message }}</span></p>@enderror
      </div>
    </div>
    <div class="flex flex-col gap-gutter-xs">
      <label for="judul-sambutan" class="form-label">Judul Sambutan <span class="text-light-primary" aria-hidden="true">*</span></label>
      <input id="judul-sambutan" name="title" type="text" value="{{ old('title', $greeting->title) }}" required aria-required="true" class="form-input @error('title') is-invalid @enderror">
      @error('title')<p class="form-error" role="alert"><i data-lucide="circle-alert" class="icon icon-button"></i><span>{{ $message }}</span></p>@enderror
    </div>
    <div class="flex flex-col gap-gutter-xs">
      <label for="isi-sambutan-teks" class="form-label">Isi Sambutan <span class="text-light-primary" aria-hidden="true">*</span></label>
      <textarea id="isi-sambutan-teks" name="body" rows="10" required aria-required="true" placeholder="Tuliskan isi sambutan direktur..." class="form-input @error('body') is-invalid @enderror">{{ old('body', $greeting->body) }}</textarea>
      <p class="form-hint">Pisahkan antarparagraf dengan satu baris kosong. Minimal 30 karakter.</p>
      @error('body')<p class="form-error" role="alert"><i data-lucide="circle-alert" class="icon icon-button"></i><span>{{ $message }}</span></p>@enderror
    </div>
    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-gutter-sm pt-gutter-sm border-t border-light-outline-variant">
      <button type="submit" class="btn btn-primary flex-1"><i data-lucide="save" class="icon icon-button"></i><span>Simpan Sambutan</span></button>
      <a href="{{ route('admin.sambutan') }}" class="btn btn-ghost"><i data-lucide="rotate-ccw" class="icon icon-button"></i><span>Batalkan Perubahan</span></a>
    </div>
  </section>

  <section aria-labelledby="foto-direktur" class="lg:col-span-4 bg-light-surface-container rounded-xl p-gutter-lg border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col gap-gutter-md">
    <h2 id="foto-direktur" class="font-headline text-title-lg text-light-on-surface pb-gutter-sm border-b border-light-outline-variant">Foto Direktur</h2>
    <div class="relative aspect-[4/5] w-full rounded-lg border-2 border-dashed border-light-outline bg-light-surface-container-low overflow-hidden">
      <img src="{{ $greeting->imageUrl() }}" alt="Foto direktur {{ $greeting->name ?: 'AKBIS' }}" class="absolute inset-0 w-full h-full object-cover object-top">
    </div>
    <div class="flex flex-col gap-gutter-xs">
      <label for="foto-direktur-input" class="form-label">Ganti Foto (opsional)</label>
      <input id="foto-direktur-input" name="image" type="file" accept="image/jpeg,image/png,image/webp" class="form-input @error('image') is-invalid @enderror" aria-describedby="foto-direktur-hint">
      <p id="foto-direktur-hint" class="form-hint">Format JPG, PNG, atau WEBP. Ukuran maksimal 2 MB. Kosongkan bila foto lama tetap dipakai.</p>
      @error('image')<p class="form-error" role="alert"><i data-lucide="circle-alert" class="icon icon-button"></i><span>{{ $message }}</span></p>@enderror
    </div>
    @if ($greeting->exists && $greeting->hasManagedImage())
      <label for="hapus-foto-direktur" class="inline-flex items-center gap-2 font-body text-body-md text-light-on-surface cursor-pointer">
        <input id="hapus-foto-direktur" name="remove_image" type="checkbox" value="1" class="rounded border-light-outline text-light-primary focus:ring-light-primary w-4 h-4">
        <span>Hapus foto yang tersimpan (kembali ke foto bawaan)</span>
      </label>
    @endif
  </section>
</form>
@endsection
