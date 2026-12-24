@extends('layouts.admin')

@php
    $isEdit = $item->exists;
@endphp

@section('title', ($isEdit ? 'Edit Berita' : 'Tambah Berita').' — Panel Admin AKBIS')
@section('breadcrumb', $isEdit ? 'Edit Berita' : 'Tambah Berita')

@section('content')
<section aria-label="Header Formulir Berita" class="flex flex-col gap-gutter-sm">
  <a href="{{ route('admin.berita') }}" class="self-start inline-flex items-center gap-2 font-body text-label-lg text-light-primary hover:text-light-secondary transition-colors">
    <i data-lucide="arrow-left" class="icon icon-button"></i><span>Kembali ke Daftar Berita</span>
  </a>
  <div class="bg-light-surface-container rounded-xl p-gutter-lg lg:p-gutter-xl border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
    <div class="flex flex-col gap-gutter-xs">
      <h1 class="font-display text-headline-lg text-light-on-surface">{{ $isEdit ? 'Edit Berita' : 'Tambah Berita' }}</h1>
      <p class="font-body text-body-md text-light-on-surface-variant text-pretty">Lengkapi data berita kampus di bawah ini, lalu simpan perubahan.</p>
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

<form method="POST" action="{{ $isEdit ? route('admin.berita.update', $item) : route('admin.berita.store') }}" enctype="multipart/form-data" novalidate class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">
  @csrf
  @if ($isEdit)
    @method('PUT')
  @endif
  <div class="lg:col-span-8 bg-light-surface-container rounded-xl p-gutter-lg lg:p-gutter-xl border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col gap-gutter-md">
    <h2 class="font-headline text-title-lg text-light-on-surface pb-gutter-sm border-b border-light-outline-variant">Informasi Berita</h2>

    <div class="flex flex-col gap-gutter-xs">
      <label for="berita-judul" class="form-label">Judul Berita <span class="text-light-primary" aria-hidden="true">*</span></label>
      <input id="berita-judul" name="title" type="text" value="{{ old('title', $item->title) }}" required aria-required="true" placeholder="Contoh: Wisuda &amp; Angkat Sumpah Profesi" class="form-input @error('title') is-invalid @enderror" @error('title') aria-invalid="true" aria-describedby="error-title" @enderror>
      @error('title')<p id="error-title" class="form-error" role="alert"><i data-lucide="circle-alert" class="icon icon-button"></i><span>{{ $message }}</span></p>@enderror
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md">
      <div class="flex flex-col gap-gutter-xs">
        <label for="berita-kategori" class="form-label">Kategori <span class="text-light-primary" aria-hidden="true">*</span></label>
        <select id="berita-kategori" name="category" required aria-required="true" class="form-input @error('category') is-invalid @enderror">
          @foreach ($categories as $category)
            <option value="{{ $category }}" @selected(old('category', $item->category) === $category)>{{ $category }}</option>
          @endforeach
        </select>
        @error('category')<p class="form-error" role="alert"><i data-lucide="circle-alert" class="icon icon-button"></i><span>{{ $message }}</span></p>@enderror
      </div>
      <div class="flex flex-col gap-gutter-xs">
        <label for="berita-tanggal" class="form-label">Tanggal Publikasi <span class="text-light-primary" aria-hidden="true">*</span></label>
        <input id="berita-tanggal" name="published_at" type="date" value="{{ old('published_at', $item->published_at?->format('Y-m-d')) }}" required aria-required="true" class="form-input @error('published_at') is-invalid @enderror">
        @error('published_at')<p class="form-error" role="alert"><i data-lucide="circle-alert" class="icon icon-button"></i><span>{{ $message }}</span></p>@enderror
      </div>
      <div class="flex flex-col gap-gutter-xs">
        <label for="berita-status" class="form-label">Status Publikasi <span class="text-light-primary" aria-hidden="true">*</span></label>
        <select id="berita-status" name="status" required aria-required="true" class="form-input @error('status') is-invalid @enderror">
          <option value="draft" @selected(old('status', $item->status) === 'draft')>Draft</option>
          <option value="published" @selected(old('status', $item->status) === 'published')>Dipublikasikan</option>
        </select>
        @error('status')<p class="form-error" role="alert"><i data-lucide="circle-alert" class="icon icon-button"></i><span>{{ $message }}</span></p>@enderror
      </div>
    </div>

    <div class="flex flex-col gap-gutter-xs">
      <label for="berita-ringkasan" class="form-label">Ringkasan Berita <span class="text-light-primary" aria-hidden="true">*</span></label>
      <textarea id="berita-ringkasan" name="excerpt" rows="3" required aria-required="true" placeholder="Tuliskan ringkasan berita..." class="form-input @error('excerpt') is-invalid @enderror">{{ old('excerpt', $item->excerpt) }}</textarea>
      @error('excerpt')<p class="form-error" role="alert"><i data-lucide="circle-alert" class="icon icon-button"></i><span>{{ $message }}</span></p>@enderror
    </div>

    <div class="flex flex-col gap-gutter-xs">
      <label for="berita-isi" class="form-label">Isi Berita <span class="text-light-primary" aria-hidden="true">*</span></label>
      <textarea id="berita-isi" name="content" rows="12" required aria-required="true" placeholder="Tuliskan isi berita..." class="form-input @error('content') is-invalid @enderror">{{ old('content', $item->content) }}</textarea>
      <p class="form-hint">Pisahkan antarparagraf dengan satu baris kosong.</p>
      @error('content')<p class="form-error" role="alert"><i data-lucide="circle-alert" class="icon icon-button"></i><span>{{ $message }}</span></p>@enderror
    </div>
  </div>

  <div class="lg:col-span-4 flex flex-col gap-gutter-lg">
    <section aria-label="Foto Berita" class="bg-light-surface-container rounded-xl p-gutter-lg border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col gap-gutter-md">
      <h2 class="font-headline text-title-lg text-light-on-surface pb-gutter-sm border-b border-light-outline-variant">Foto Berita</h2>
      <div class="w-full aspect-video rounded-lg border border-light-outline-variant overflow-hidden bg-light-surface-container-low flex items-center justify-center">
        <img src="{{ $item->imageUrl() }}" alt="Pratinjau foto berita" class="w-full h-full object-cover">
      </div>
      <div class="flex flex-col gap-gutter-xs">
        <label for="berita-gambar" class="form-label">Ganti Foto (opsional)</label>
        <input id="berita-gambar" name="image" type="file" accept="image/jpeg,image/png,image/webp" class="form-input @error('image') is-invalid @enderror" aria-describedby="berita-gambar-hint">
        <p id="berita-gambar-hint" class="form-hint">Format JPG, PNG, atau WEBP. Ukuran maksimal 2 MB.{{ $isEdit ? ' Kosongkan bila foto lama tetap dipakai.' : ' Bila tidak diunggah, foto bawaan akan digunakan.' }}</p>
        @error('image')<p class="form-error" role="alert"><i data-lucide="circle-alert" class="icon icon-button"></i><span>{{ $message }}</span></p>@enderror
      </div>
      <div class="flex flex-col gap-gutter-xs">
        <label for="berita-alt" class="form-label">Teks Alternatif Foto</label>
        <input id="berita-alt" name="image_alt" type="text" value="{{ old('image_alt', $item->image_alt) }}" placeholder="Contoh: Wisuda dan Angkat Sumpah Lulusan AKBIS" class="form-input @error('image_alt') is-invalid @enderror">
        <p class="form-hint">Deskripsi singkat isi foto untuk pembaca layar.</p>
        @error('image_alt')<p class="form-error" role="alert"><i data-lucide="circle-alert" class="icon icon-button"></i><span>{{ $message }}</span></p>@enderror
      </div>
      @if ($isEdit && $item->hasManagedImage())
        <label for="berita-hapus-foto" class="inline-flex items-center gap-2 font-body text-body-md text-light-on-surface cursor-pointer">
          <input id="berita-hapus-foto" name="remove_image" type="checkbox" value="1" class="rounded border-light-outline text-light-primary focus:ring-light-primary w-4 h-4">
          <span>Hapus foto yang tersimpan</span>
        </label>
      @endif
    </section>

    <section aria-label="Simpan Perubahan" class="bg-light-surface-container rounded-xl p-gutter-lg border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col gap-gutter-sm">
      <button type="submit" class="btn btn-primary w-full"><i data-lucide="save" class="icon icon-button"></i><span>Simpan Berita</span></button>
      <a href="{{ route('admin.berita') }}" class="btn btn-ghost w-full">Batal</a>
    </section>
  </div>
</form>
@endsection
