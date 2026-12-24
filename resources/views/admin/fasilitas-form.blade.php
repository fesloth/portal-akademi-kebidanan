@extends('layouts.admin')

@php
    $isEdit = $item->exists;
@endphp

@section('title', ($isEdit ? 'Edit Fasilitas' : 'Tambah Fasilitas').' — Panel Admin AKBIS')
@section('breadcrumb', $isEdit ? 'Edit Fasilitas' : 'Tambah Fasilitas')

@section('content')
<section aria-label="Header Formulir Fasilitas" class="flex flex-col gap-gutter-sm">
  <a href="{{ route('admin.fasilitas') }}" class="self-start inline-flex items-center gap-2 font-body text-label-lg text-light-primary hover:text-light-secondary transition-colors">
    <i data-lucide="arrow-left" class="icon icon-button"></i><span>Kembali ke Daftar Fasilitas</span>
  </a>
  <div class="bg-light-surface-container rounded-xl p-gutter-lg lg:p-gutter-xl border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
    <div class="flex flex-col gap-gutter-xs">
      <h1 class="font-display text-headline-lg text-light-on-surface">{{ $isEdit ? 'Edit Fasilitas' : 'Tambah Fasilitas' }}</h1>
      <p class="font-body text-body-md text-light-on-surface-variant text-pretty">Lengkapi data fasilitas kampus di bawah ini, lalu simpan perubahan.</p>
    </div>
    <span class="self-start sm:self-center inline-flex items-center gap-2 px-gutter-md py-gutter-xs rounded-full bg-light-secondary-container text-light-secondary font-body text-label-sm shrink-0">* Wajib diisi</span>
  </div>
</section>

@if ($errors->any())
  <div id="validation-alert" role="alert" class="rounded-lg px-gutter-md py-gutter-sm bg-terracotta-soft border border-light-primary-container flex items-start gap-gutter-sm">
    <i data-lucide="info" class="icon icon-button text-light-primary mt-0.5"></i>
    <div class="flex flex-col gap-0.5">
      <span class="font-body text-label-lg text-light-primary">Periksa Isian Formulir</span>
      <span class="font-body text-body-md text-light-on-primary-container">Terdapat {{ $errors->count() }} isian yang belum valid. Periksa pesan kesalahan pada kolom terkait di bawah ini.</span>
    </div>
  </div>
@endif

<form method="POST" action="{{ $isEdit ? route('admin.fasilitas.update', $item) : route('admin.fasilitas.store') }}" enctype="multipart/form-data" novalidate class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">
  @csrf
  @if ($isEdit)
    @method('PUT')
  @endif
  <div class="lg:col-span-8 bg-light-surface-container rounded-xl p-gutter-lg lg:p-gutter-xl border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col gap-gutter-md">
    <h2 class="font-headline text-title-lg text-light-on-surface pb-gutter-sm border-b border-light-outline-variant">Informasi Fasilitas</h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
      <div class="flex flex-col gap-gutter-xs">
        <label for="fasilitas-nama" class="form-label">Nama Fasilitas <span class="text-light-primary" aria-hidden="true">*</span></label>
        <input id="fasilitas-nama" name="name" type="text" value="{{ old('name', $item->name) }}" required aria-required="true" placeholder="Contoh: Laboratorium Kebidanan" class="form-input @error('name') is-invalid @enderror">
        @error('name')<p class="form-error" role="alert"><i data-lucide="circle-alert" class="icon icon-button"></i><span>{{ $message }}</span></p>@enderror
      </div>
      <div class="flex flex-col gap-gutter-xs">
        <label for="fasilitas-kategori" class="form-label">Kategori <span class="text-light-primary" aria-hidden="true">*</span></label>
        <select id="fasilitas-kategori" name="category" required aria-required="true" class="form-input @error('category') is-invalid @enderror">
          @foreach ($categories as $category)
            <option value="{{ $category }}" @selected(old('category', $item->category) === $category)>{{ $category }}</option>
          @endforeach
        </select>
        @error('category')<p class="form-error" role="alert"><i data-lucide="circle-alert" class="icon icon-button"></i><span>{{ $message }}</span></p>@enderror
      </div>
    </div>

    <div class="flex flex-col gap-gutter-xs">
      <label for="fasilitas-deskripsi" class="form-label">Deskripsi Fasilitas <span class="text-light-primary" aria-hidden="true">*</span></label>
      <textarea id="fasilitas-deskripsi" name="description" rows="5" required aria-required="true" placeholder="Tuliskan deskripsi fasilitas..." class="form-input @error('description') is-invalid @enderror">{{ old('description', $item->description) }}</textarea>
      @error('description')<p class="form-error" role="alert"><i data-lucide="circle-alert" class="icon icon-button"></i><span>{{ $message }}</span></p>@enderror
    </div>
  </div>

  <div class="lg:col-span-4 flex flex-col gap-gutter-lg">
    <section aria-label="Foto Fasilitas" class="bg-light-surface-container rounded-xl p-gutter-lg border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col gap-gutter-md">
      <h2 class="font-headline text-title-lg text-light-on-surface pb-gutter-sm border-b border-light-outline-variant">Foto Fasilitas</h2>
      <div class="w-full aspect-video rounded-lg border border-light-outline-variant overflow-hidden bg-light-surface-container-low">
        <img src="{{ $item->imageUrl() }}" alt="Pratinjau foto fasilitas" class="w-full h-full object-cover">
      </div>
      <div class="flex flex-col gap-gutter-xs">
        <label for="fasilitas-gambar" class="form-label">Ganti Foto (opsional)</label>
        <input id="fasilitas-gambar" name="image" type="file" accept="image/jpeg,image/png,image/webp" class="form-input @error('image') is-invalid @enderror">
        <p class="form-hint">Format JPG, PNG, atau WEBP. Ukuran maksimal 2 MB.</p>
        @error('image')<p class="form-error" role="alert"><i data-lucide="circle-alert" class="icon icon-button"></i><span>{{ $message }}</span></p>@enderror
      </div>
      @if ($isEdit && $item->hasManagedImage())
        <label for="fasilitas-hapus-foto" class="inline-flex items-center gap-2 font-body text-body-md text-light-on-surface cursor-pointer">
          <input id="fasilitas-hapus-foto" name="remove_image" type="checkbox" value="1" class="rounded border-light-outline text-light-primary focus:ring-light-primary w-4 h-4">
          <span>Hapus foto yang tersimpan</span>
        </label>
      @endif
    </section>

    <section aria-label="Simpan Perubahan" class="bg-light-surface-container rounded-xl p-gutter-lg border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col gap-gutter-sm">
      <button type="submit" class="btn btn-primary w-full"><i data-lucide="save" class="icon icon-button"></i><span>Simpan Fasilitas</span></button>
      <a href="{{ route('admin.fasilitas') }}" class="btn btn-ghost w-full">Batal</a>
    </section>
  </div>
</form>
@endsection
