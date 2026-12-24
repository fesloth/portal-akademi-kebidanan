@extends('layouts.admin')

@section('title', 'Edit Pengabdian Masyarakat — Panel Admin AKBIS')
@section('breadcrumb', 'Edit Pengabdian')
@section('main_attrs')
    x-data="serviceForm({{ Js::from(['image' => $service->imageUrl()]) }})"
@endsection

@section('content')
<section aria-label="Header Edit Pengabdian Masyarakat" class="flex flex-col gap-gutter-sm">
  <a href="{{ route('admin.pengabdian.index') }}" class="self-start inline-flex items-center gap-2 font-body text-label-lg text-light-primary hover:text-light-secondary transition-colors">
    <i data-lucide="arrow-left" class="icon icon-button"></i><span>Kembali ke Daftar Kegiatan</span>
  </a>
  <div class="bg-light-surface-container rounded-xl p-gutter-lg lg:p-gutter-xl border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
    <div class="flex flex-col gap-gutter-xs">
      <h1 class="font-display text-headline-lg text-light-on-surface">Edit Pengabdian Masyarakat</h1>
      <p class="font-body text-body-md text-light-on-surface-variant text-pretty">Perbarui data kegiatan pengabdian masyarakat yang sudah terdaftar.</p>
      <p class="font-body text-label-sm text-light-on-surface-variant">URL publik: <span class="font-semibold text-light-on-surface">/pengabdian/{{ $service->slug }}</span> (slug dipertahankan meskipun judul diubah)</p>
    </div>
    <span class="self-start sm:self-center inline-flex items-center gap-2 px-gutter-md py-gutter-xs rounded-full bg-light-secondary-container text-light-secondary font-body text-label-sm shrink-0">* Wajib diisi</span>
  </div>
</section>

@if ($errors->any())
  <div id="validation-alert" role="alert" class="rounded-lg px-gutter-md py-gutter-sm bg-terracotta-soft border border-light-primary-container flex items-start justify-between gap-gutter-md">
    <div class="flex items-start gap-gutter-sm">
      <i data-lucide="info" class="icon icon-button text-light-primary mt-0.5"></i>
      <div class="flex flex-col gap-0.5">
        <span class="font-body text-label-lg text-light-primary">Periksa Isian Formulir</span>
        <span id="validation-alert-text" class="font-body text-body-md text-light-on-primary-container">Terdapat {{ $errors->count() }} isian yang belum valid. Periksa pesan kesalahan pada kolom terkait di bawah ini.</span>
      </div>
    </div>
  </div>
@endif

<form id="pengabdian-form" method="POST" action="{{ route('admin.pengabdian.update', $service) }}" enctype="multipart/form-data" novalidate class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">
  @csrf
  @method('PUT')
  <div class="lg:col-span-7 bg-light-surface-container rounded-xl p-gutter-lg lg:p-gutter-xl border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col gap-gutter-md">
    <h2 class="font-headline text-title-lg text-light-on-surface pb-gutter-sm border-b border-light-outline-variant">Informasi Utama Kegiatan</h2>

    <div class="flex flex-col gap-gutter-xs">
      <label for="judul-kegiatan" class="form-label">Judul Kegiatan <span class="text-light-primary" aria-hidden="true">*</span></label>
      <input id="judul-kegiatan" name="title" type="text" value="{{ old('title', $service->title) }}" required aria-required="true" placeholder="Contoh: Edukasi Kesehatan Ibu Hamil" class="form-input @error('title') is-invalid @enderror" @error('title') aria-invalid="true" aria-describedby="error-title" @enderror>
      @error('title')
        <p id="error-title" class="form-error" role="alert"><i data-lucide="circle-alert" class="icon icon-button"></i><span>{{ $message }}</span></p>
      @enderror
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
      <div class="flex flex-col gap-gutter-xs">
        <label for="kategori-kegiatan" class="form-label">Kategori <span class="text-light-primary" aria-hidden="true">*</span></label>
        <select id="kategori-kegiatan" name="category" required aria-required="true" class="form-input @error('category') is-invalid @enderror" @error('category') aria-invalid="true" aria-describedby="error-category" @enderror>
          <option value="">Pilih kategori kegiatan...</option>
          @foreach ($categories as $category)
            <option value="{{ $category }}" @selected(old('category', $service->category) === $category)>{{ $category }}</option>
          @endforeach
        </select>
        @error('category')
          <p id="error-category" class="form-error" role="alert"><i data-lucide="circle-alert" class="icon icon-button"></i><span>{{ $message }}</span></p>
        @enderror
      </div>
      <div class="flex flex-col gap-gutter-xs">
        <label for="tanggal-pelaksanaan" class="form-label">Tanggal Pelaksanaan <span class="text-light-primary" aria-hidden="true">*</span></label>
        <input id="tanggal-pelaksanaan" name="event_date" type="date" value="{{ old('event_date', $service->event_date?->format('Y-m-d')) }}" required aria-required="true" class="form-input @error('event_date') is-invalid @enderror" @error('event_date') aria-invalid="true" aria-describedby="error-event_date" @enderror>
        @error('event_date')
          <p id="error-event_date" class="form-error" role="alert"><i data-lucide="circle-alert" class="icon icon-button"></i><span>{{ $message }}</span></p>
        @enderror
      </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
      <div class="flex flex-col gap-gutter-xs">
        <label for="lokasi-kegiatan" class="form-label">Lokasi Kegiatan <span class="text-light-primary" aria-hidden="true">*</span></label>
        <input id="lokasi-kegiatan" name="location" type="text" value="{{ old('location', $service->location) }}" required aria-required="true" placeholder="Contoh: Balai Desa Banyuraden, Sleman" class="form-input @error('location') is-invalid @enderror" @error('location') aria-invalid="true" aria-describedby="error-location" @enderror>
        @error('location')
          <p id="error-location" class="form-error" role="alert"><i data-lucide="circle-alert" class="icon icon-button"></i><span>{{ $message }}</span></p>
        @enderror
      </div>
      <div class="flex flex-col gap-gutter-xs">
        <label for="penyelenggara" class="form-label">Penyelenggara <span class="text-light-primary" aria-hidden="true">*</span></label>
        <input id="penyelenggara" name="organizer" type="text" value="{{ old('organizer', $service->organizer) }}" required aria-required="true" placeholder="Contoh: LPPM &amp; HIMA Kebidanan AKBIS" class="form-input @error('organizer') is-invalid @enderror" @error('organizer') aria-invalid="true" aria-describedby="error-organizer" @enderror>
        @error('organizer')
          <p id="error-organizer" class="form-error" role="alert"><i data-lucide="circle-alert" class="icon icon-button"></i><span>{{ $message }}</span></p>
        @enderror
      </div>
    </div>

    <div class="flex flex-col gap-gutter-xs">
      <label for="deskripsi-kegiatan" class="form-label">Deskripsi Kegiatan <span class="text-light-primary" aria-hidden="true">*</span></label>
      <textarea id="deskripsi-kegiatan" name="description" rows="6" required aria-required="true" placeholder="Tuliskan tujuan, sasaran peserta, materi penyuluhan, serta rangkaian pelaksanaan kegiatan..." class="form-input @error('description') is-invalid @enderror" @error('description') aria-invalid="true" aria-describedby="error-description" @enderror>{{ old('description', $service->description) }}</textarea>
      @error('description')
        <p id="error-description" class="form-error" role="alert"><i data-lucide="circle-alert" class="icon icon-button"></i><span>{{ $message }}</span></p>
      @enderror
    </div>
  </div>

  <div class="lg:col-span-5 flex flex-col gap-gutter-lg">
    <section aria-label="Unggah Foto Kegiatan" class="bg-light-surface-container rounded-xl p-gutter-lg border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col gap-gutter-md">
      <h2 class="font-headline text-title-lg text-light-on-surface pb-gutter-sm border-b border-light-outline-variant">Foto Kegiatan</h2>

      <div class="relative aspect-video w-full rounded-lg border-2 border-dashed border-light-outline bg-light-surface overflow-hidden flex flex-col items-center justify-center text-center p-gutter-md upload-zone" :class="dragOver ? 'is-dragover' : ''" @dragover.prevent="dragOver = true" @dragleave.prevent="dragOver = false" @drop.prevent="onDrop($event)">
        <img id="foto-preview" x-show="preview" :src="preview" alt="Pratinjau foto kegiatan" class="absolute inset-0 w-full h-full object-cover">
        <div id="foto-placeholder" x-show="!preview" x-cloak class="flex flex-col items-center gap-gutter-xs">
          <div class="w-12 h-12 rounded-full bg-light-secondary-container text-light-primary flex items-center justify-center"><i data-lucide="image-plus" class="icon icon-feature"></i></div>
          <span class="font-body text-label-lg text-light-on-surface">Belum ada foto dipilih</span>
          <span class="font-body text-label-sm text-light-on-surface-variant">Pratinjau gambar akan tampil di sini</span>
        </div>
      </div>

      <p class="form-error" role="alert" x-show="fileError" x-cloak><i data-lucide="circle-alert" class="icon icon-button"></i><span x-text="fileError"></span></p>
      @error('image')
        <p id="error-image" class="form-error" role="alert"><i data-lucide="circle-alert" class="icon icon-button"></i><span>{{ $message }}</span></p>
      @enderror

      <div class="flex flex-col gap-gutter-xs">
        <label for="foto-kegiatan" class="btn btn-outline w-full cursor-pointer">
          <i data-lucide="upload" class="icon icon-button"></i><span>Ganti Foto Kegiatan</span>
        </label>
        <input id="foto-kegiatan" name="image" type="file" accept="image/jpeg,image/png,image/webp" class="sr-only" @change="onFile($event)" @error('image') aria-invalid="true" @enderror>
        <p id="foto-filename" class="form-hint" x-text="photoName ? 'Berkas dipilih: ' + photoName : 'Biarkan kosong jika tidak ingin mengganti foto. Format JPG, PNG, atau WEBP, ukuran maksimal 2 MB.'"></p>
      </div>

      <button type="button" @click="removePhoto()" x-show="preview" x-cloak class="btn btn-ghost btn-sm self-start"><i data-lucide="trash-2" class="icon icon-topbar"></i><span>Batalkan Pilihan Foto</span></button>
    </section>

    <section aria-label="Publikasi dan Simpan" class="bg-light-surface-container rounded-xl p-gutter-lg border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col gap-gutter-md">
      <h2 class="font-headline text-title-lg text-light-on-surface pb-gutter-sm border-b border-light-outline-variant">Publikasi Kegiatan</h2>
      <div class="flex flex-col gap-gutter-xs">
        <label for="status-publikasi" class="form-label">Status Publikasi <span class="text-light-primary" aria-hidden="true">*</span></label>
        <select id="status-publikasi" name="status" required aria-required="true" class="form-input @error('status') is-invalid @enderror" @error('status') aria-invalid="true" aria-describedby="error-status" @enderror>
          <option value="draft" @selected(old('status', $service->status) === 'draft')>Draft</option>
          <option value="published" @selected(old('status', $service->status) === 'published')>Dipublikasikan</option>
        </select>
        <span class="form-hint">Pilih &ldquo;Draft&rdquo; untuk menyimpan sementara atau &ldquo;Dipublikasikan&rdquo; agar langsung tayang di website.</span>
        @error('status')
          <p id="error-status" class="form-error" role="alert"><i data-lucide="circle-alert" class="icon icon-button"></i><span>{{ $message }}</span></p>
        @enderror
      </div>
      <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-gutter-sm pt-gutter-sm border-t border-light-outline-variant">
        <button type="submit" class="btn btn-primary flex-1">
          <i data-lucide="save" class="icon icon-button"></i><span>Simpan Perubahan</span>
        </button>
        <a href="{{ route('admin.pengabdian.index') }}" class="btn btn-ghost">Batal</a>
      </div>
    </section>
  </div>
</form>
@endsection
