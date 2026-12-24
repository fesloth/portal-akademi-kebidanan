@extends('layouts.admin')

@php
    $isEdit = $item->exists;
@endphp

@section('title', ($isEdit ? 'Edit Pengumuman' : 'Tambah Pengumuman').' — Panel Admin AKBIS')
@section('breadcrumb', $isEdit ? 'Edit Pengumuman' : 'Tambah Pengumuman')

@section('content')
<section aria-label="Header Formulir Pengumuman" class="flex flex-col gap-gutter-sm">
  <a href="{{ route('admin.pengumuman') }}" class="self-start inline-flex items-center gap-2 font-body text-label-lg text-light-primary hover:text-light-secondary transition-colors">
    <i data-lucide="arrow-left" class="icon icon-button"></i><span>Kembali ke Daftar Pengumuman</span>
  </a>
  <div class="bg-light-surface-container rounded-xl p-gutter-lg lg:p-gutter-xl border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
    <div class="flex flex-col gap-gutter-xs">
      <h1 class="font-display text-headline-lg text-light-on-surface">{{ $isEdit ? 'Edit Pengumuman' : 'Tambah Pengumuman' }}</h1>
      <p class="font-body text-body-md text-light-on-surface-variant text-pretty">Lengkapi data pengumuman di bawah ini, lalu simpan perubahan.</p>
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

<form method="POST" action="{{ $isEdit ? route('admin.pengumuman.update', $item) : route('admin.pengumuman.store') }}" novalidate class="bg-light-surface-container rounded-xl p-gutter-lg lg:p-gutter-xl border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col gap-gutter-md">
  @csrf
  @if ($isEdit)
    @method('PUT')
  @endif
  <h2 class="font-headline text-title-lg text-light-on-surface pb-gutter-sm border-b border-light-outline-variant">Informasi Pengumuman</h2>

  <div class="flex flex-col gap-gutter-xs">
    <label for="pengumuman-judul" class="form-label">Judul Pengumuman <span class="text-light-primary" aria-hidden="true">*</span></label>
    <input id="pengumuman-judul" name="title" type="text" value="{{ old('title', $item->title) }}" required aria-required="true" placeholder="Contoh: Jadwal Pembekalan Praktik Klinik" class="form-input @error('title') is-invalid @enderror">
    @error('title')<p class="form-error" role="alert"><i data-lucide="circle-alert" class="icon icon-button"></i><span>{{ $message }}</span></p>@enderror
  </div>

  <div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md">
    <div class="flex flex-col gap-gutter-xs">
      <label for="pengumuman-kategori" class="form-label">Kategori <span class="text-light-primary" aria-hidden="true">*</span></label>
      <select id="pengumuman-kategori" name="category" required aria-required="true" class="form-input @error('category') is-invalid @enderror">
        @foreach ($categories as $category)
          <option value="{{ $category }}" @selected(old('category', $item->category) === $category)>{{ $category }}</option>
        @endforeach
      </select>
      @error('category')<p class="form-error" role="alert"><i data-lucide="circle-alert" class="icon icon-button"></i><span>{{ $message }}</span></p>@enderror
    </div>
    <div class="flex flex-col gap-gutter-xs">
      <label for="pengumuman-tanggal" class="form-label">Tanggal Publikasi <span class="text-light-primary" aria-hidden="true">*</span></label>
      <input id="pengumuman-tanggal" name="published_at" type="date" value="{{ old('published_at', $item->published_at?->format('Y-m-d')) }}" required aria-required="true" class="form-input @error('published_at') is-invalid @enderror">
      @error('published_at')<p class="form-error" role="alert"><i data-lucide="circle-alert" class="icon icon-button"></i><span>{{ $message }}</span></p>@enderror
    </div>
    <div class="flex flex-col gap-gutter-xs">
      <label for="pengumuman-status" class="form-label">Status Publikasi <span class="text-light-primary" aria-hidden="true">*</span></label>
      <select id="pengumuman-status" name="status" required aria-required="true" class="form-input @error('status') is-invalid @enderror">
        <option value="draft" @selected(old('status', $item->status) === 'draft')>Draft</option>
        <option value="published" @selected(old('status', $item->status) === 'published')>Dipublikasikan</option>
      </select>
      @error('status')<p class="form-error" role="alert"><i data-lucide="circle-alert" class="icon icon-button"></i><span>{{ $message }}</span></p>@enderror
    </div>
  </div>

  <div class="flex flex-col gap-gutter-xs">
    <label for="pengumuman-ringkasan" class="form-label">Ringkasan Pengumuman <span class="text-light-primary" aria-hidden="true">*</span></label>
    <textarea id="pengumuman-ringkasan" name="excerpt" rows="3" required aria-required="true" placeholder="Tuliskan ringkasan pengumuman..." class="form-input @error('excerpt') is-invalid @enderror">{{ old('excerpt', $item->excerpt) }}</textarea>
    @error('excerpt')<p class="form-error" role="alert"><i data-lucide="circle-alert" class="icon icon-button"></i><span>{{ $message }}</span></p>@enderror
  </div>

  <div class="flex flex-col gap-gutter-xs">
    <label for="pengumuman-isi" class="form-label">Isi Pengumuman <span class="text-light-primary" aria-hidden="true">*</span></label>
    <textarea id="pengumuman-isi" name="content" rows="8" required aria-required="true" placeholder="Tuliskan isi lengkap pengumuman..." class="form-input @error('content') is-invalid @enderror">{{ old('content', $item->content) }}</textarea>
    <p class="form-hint">Pisahkan antarparagraf dengan satu baris kosong.</p>
    @error('content')<p class="form-error" role="alert"><i data-lucide="circle-alert" class="icon icon-button"></i><span>{{ $message }}</span></p>@enderror
  </div>

  <label for="pengumuman-prioritas" class="inline-flex items-center gap-2 font-body text-body-md text-light-on-surface cursor-pointer">
    <input id="pengumuman-prioritas" name="is_priority" type="checkbox" value="1" @checked(old('is_priority', $item->is_priority)) class="rounded border-light-outline text-light-primary focus:ring-light-primary w-4 h-4">
    <span>Tandai sebagai pengumuman prioritas</span>
  </label>

  <div class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center sm:justify-end gap-gutter-sm pt-gutter-sm border-t border-light-outline-variant">
    <a href="{{ route('admin.pengumuman') }}" class="btn btn-ghost">Batal</a>
    <button type="submit" class="btn btn-primary"><i data-lucide="save" class="icon icon-button"></i><span>Simpan Pengumuman</span></button>
  </div>
</form>
@endsection
