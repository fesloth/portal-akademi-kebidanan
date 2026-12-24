@extends('layouts.admin')

@php
    $isEdit = $item->exists;
@endphp

@section('title', ($isEdit ? 'Edit Program Studi' : 'Tambah Program Studi').' — Panel Admin AKBIS')
@section('breadcrumb', $isEdit ? 'Edit Program Studi' : 'Tambah Program Studi')

@section('content')
<section aria-label="Header Formulir Program Studi" class="flex flex-col gap-gutter-sm">
  <a href="{{ route('admin.program-studi') }}" class="self-start inline-flex items-center gap-2 font-body text-label-lg text-light-primary hover:text-light-secondary transition-colors">
    <i data-lucide="arrow-left" class="icon icon-button"></i><span>Kembali ke Daftar Program Studi</span>
  </a>
  <div class="bg-light-surface-container rounded-xl p-gutter-lg lg:p-gutter-xl border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
    <div class="flex flex-col gap-gutter-xs">
      <h1 class="font-display text-headline-lg text-light-on-surface">{{ $isEdit ? 'Edit Program Studi' : 'Tambah Program Studi' }}</h1>
      <p class="font-body text-body-md text-light-on-surface-variant text-pretty">Lengkapi data program studi di bawah ini, lalu simpan perubahan.</p>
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

<form method="POST" action="{{ $isEdit ? route('admin.program-studi.update', $item) : route('admin.program-studi.store') }}" enctype="multipart/form-data" novalidate class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">
  @csrf
  @if ($isEdit)
    @method('PUT')
  @endif
  <div class="lg:col-span-8 bg-light-surface-container rounded-xl p-gutter-lg lg:p-gutter-xl border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col gap-gutter-md">
    <h2 class="font-headline text-title-lg text-light-on-surface pb-gutter-sm border-b border-light-outline-variant">Informasi Program Studi</h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
      <div class="flex flex-col gap-gutter-xs">
        <label for="prodi-nama" class="form-label">Nama Program Studi <span class="text-light-primary" aria-hidden="true">*</span></label>
        <input id="prodi-nama" name="name" type="text" value="{{ old('name', $item->name) }}" required aria-required="true" placeholder="Contoh: D3 Kebidanan" class="form-input @error('name') is-invalid @enderror">
        @error('name')<p class="form-error" role="alert"><i data-lucide="circle-alert" class="icon icon-button"></i><span>{{ $message }}</span></p>@enderror
      </div>
      <div class="flex flex-col gap-gutter-xs">
        <label for="prodi-jenjang" class="form-label">Jenjang <span class="text-light-primary" aria-hidden="true">*</span></label>
        <select id="prodi-jenjang" name="level" required aria-required="true" class="form-input @error('level') is-invalid @enderror">
          @foreach ($levels as $level)
            <option value="{{ $level }}" @selected(old('level', $item->level) === $level)>{{ $level }}</option>
          @endforeach
        </select>
        @error('level')<p class="form-error" role="alert"><i data-lucide="circle-alert" class="icon icon-button"></i><span>{{ $message }}</span></p>@enderror
      </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md">
      <div class="flex flex-col gap-gutter-xs">
        <label for="prodi-gelar" class="form-label">Gelar Lulusan <span class="text-light-primary" aria-hidden="true">*</span></label>
        <input id="prodi-gelar" name="degree" type="text" value="{{ old('degree', $item->degree) }}" required aria-required="true" placeholder="Contoh: A.Md.Keb" class="form-input @error('degree') is-invalid @enderror">
        @error('degree')<p class="form-error" role="alert"><i data-lucide="circle-alert" class="icon icon-button"></i><span>{{ $message }}</span></p>@enderror
      </div>
      <div class="flex flex-col gap-gutter-xs">
        <label for="prodi-durasi" class="form-label">Masa Studi <span class="text-light-primary" aria-hidden="true">*</span></label>
        <input id="prodi-durasi" name="duration" type="text" value="{{ old('duration', $item->duration) }}" required aria-required="true" placeholder="Contoh: 3 Tahun (6 Semester)" class="form-input @error('duration') is-invalid @enderror">
        @error('duration')<p class="form-error" role="alert"><i data-lucide="circle-alert" class="icon icon-button"></i><span>{{ $message }}</span></p>@enderror
      </div>
      <div class="flex flex-col gap-gutter-xs">
        <label for="prodi-akreditasi" class="form-label">Peringkat Akreditasi</label>
        <input id="prodi-akreditasi" name="accreditation" type="text" value="{{ old('accreditation', $item->accreditation) }}" placeholder="Contoh: Baik Sekali" class="form-input @error('accreditation') is-invalid @enderror">
        @error('accreditation')<p class="form-error" role="alert"><i data-lucide="circle-alert" class="icon icon-button"></i><span>{{ $message }}</span></p>@enderror
      </div>
    </div>

    <div class="flex flex-col gap-gutter-xs">
      <label for="prodi-deskripsi" class="form-label">Deskripsi Program Studi <span class="text-light-primary" aria-hidden="true">*</span></label>
      <textarea id="prodi-deskripsi" name="description" rows="6" required aria-required="true" placeholder="Tuliskan deskripsi singkat program studi..." class="form-input @error('description') is-invalid @enderror">{{ old('description', $item->description) }}</textarea>
      @error('description')<p class="form-error" role="alert"><i data-lucide="circle-alert" class="icon icon-button"></i><span>{{ $message }}</span></p>@enderror
    </div>
  </div>

  <div class="lg:col-span-4 flex flex-col gap-gutter-lg">
    <section aria-label="Foto Program Studi" class="bg-light-surface-container rounded-xl p-gutter-lg border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col gap-gutter-md">
      <h2 class="font-headline text-title-lg text-light-on-surface pb-gutter-sm border-b border-light-outline-variant">Foto Program Studi</h2>
      <div class="w-full aspect-video rounded-lg border border-light-outline-variant overflow-hidden bg-light-surface-container-low">
        <img src="{{ $item->imageUrl() }}" alt="Pratinjau foto program studi" class="w-full h-full object-cover">
      </div>
      <div class="flex flex-col gap-gutter-xs">
        <label for="prodi-gambar" class="form-label">Ganti Foto (opsional)</label>
        <input id="prodi-gambar" name="image" type="file" accept="image/jpeg,image/png,image/webp" class="form-input @error('image') is-invalid @enderror">
        <p class="form-hint">Format JPG, PNG, atau WEBP. Ukuran maksimal 2 MB.</p>
        @error('image')<p class="form-error" role="alert"><i data-lucide="circle-alert" class="icon icon-button"></i><span>{{ $message }}</span></p>@enderror
      </div>
      @if ($isEdit && $item->hasManagedImage())
        <label for="prodi-hapus-foto" class="inline-flex items-center gap-2 font-body text-body-md text-light-on-surface cursor-pointer">
          <input id="prodi-hapus-foto" name="remove_image" type="checkbox" value="1" class="rounded border-light-outline text-light-primary focus:ring-light-primary w-4 h-4">
          <span>Hapus foto yang tersimpan</span>
        </label>
      @endif
    </section>

    <section aria-label="Simpan Perubahan" class="bg-light-surface-container rounded-xl p-gutter-lg border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col gap-gutter-sm">
      <button type="submit" class="btn btn-primary w-full"><i data-lucide="save" class="icon icon-button"></i><span>Simpan Program Studi</span></button>
      <a href="{{ route('admin.program-studi') }}" class="btn btn-ghost w-full">Batal</a>
    </section>
  </div>
</form>
@endsection
