@extends('layouts.admin')

@section('title', 'Kelola Visi dan Misi — Panel Admin AKBIS')
@section('breadcrumb', 'Visi & Misi')
@section('main_attrs')
    x-data="visionMissionForm({{ Js::from([
        'vision' => old('vision', $visionMission['vision']),
        'missions' => array_values(old('missions', $visionMission['missions'] ?: [''])),
        'values' => array_values(old('core_values', $visionMission['values'] ?: [])),
    ]) }})"
@endsection

@section('content')
<section aria-label="Header Halaman" class="bg-light-surface-container rounded-xl p-gutter-lg lg:p-gutter-xl border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
  <div class="flex flex-col gap-gutter-xs">
    <h1 class="font-display text-headline-lg text-light-on-surface">Kelola Visi dan Misi</h1>
    <p class="font-body text-body-md text-light-on-surface-variant text-pretty">Perbarui visi, poin misi, dan nilai-nilai institusi yang tampil pada halaman profil.</p>
  </div>
  <x-admin.badge variant="neutral" class="self-start sm:self-center"><i data-lucide="target" class="icon icon-topbar"></i><span>Visi &amp; Misi</span></x-admin.badge>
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

<form method="POST" action="{{ route('admin.visi-misi.update') }}" novalidate class="flex flex-col gap-gutter-lg">
  @csrf
  @method('PUT')
  <section aria-labelledby="visi-heading" class="bg-light-surface-container rounded-xl p-gutter-lg lg:p-gutter-xl border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col gap-gutter-md">
    <h2 id="visi-heading" class="font-headline text-title-lg text-light-on-surface pb-gutter-sm border-b border-light-outline-variant">Visi Institusi</h2>
    <div class="flex flex-col gap-gutter-xs">
      <label for="visi" class="form-label">Visi <span class="text-light-primary" aria-hidden="true">*</span></label>
      <textarea id="visi" name="vision" rows="4" required aria-required="true" x-model="form.vision" class="form-input @error('vision') is-invalid @enderror">{{ old('vision', $visionMission['vision']) }}</textarea>
      <p class="form-hint">Minimal 20 karakter.</p>
      @error('vision')<p class="form-error" role="alert"><i data-lucide="circle-alert" class="icon icon-button"></i><span>{{ $message }}</span></p>@enderror
    </div>
  </section>

  <section aria-labelledby="misi-heading" class="bg-light-surface-container rounded-xl p-gutter-lg lg:p-gutter-xl border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col gap-gutter-md">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-sm pb-gutter-sm border-b border-light-outline-variant">
      <h2 id="misi-heading" class="font-headline text-title-lg text-light-on-surface">Misi Institusi</h2>
      <x-admin.badge variant="neutral"><span x-text="form.missions.length"></span> Poin Misi</x-admin.badge>
    </div>
    @error('missions')<p class="form-error" role="alert"><i data-lucide="circle-alert" class="icon icon-button"></i><span>{{ $message }}</span></p>@enderror
    @error('missions.*')<p class="form-error" role="alert"><i data-lucide="circle-alert" class="icon icon-button"></i><span>{{ $message }}</span></p>@enderror
    <div class="flex flex-col gap-gutter-sm">
      <template x-for="(mission, index) in form.missions" :key="index">
        <div class="flex items-start gap-gutter-sm">
          <span class="w-8 h-8 rounded-full bg-light-secondary-container text-light-primary font-body text-label-lg inline-flex items-center justify-center shrink-0 mt-1" x-text="index + 1"></span>
          <label class="sr-only" :for="'misi-' + index" x-text="'Poin misi ke-' + (index + 1)"></label>
          <textarea :id="'misi-' + index" :name="'missions[' + index + ']'" rows="2" x-model="form.missions[index]" required class="form-input flex-1"></textarea>
          <button type="button" @click="removeMission(index)" :aria-label="'Hapus poin misi ke-' + (index + 1)" class="btn btn-ghost btn-icon mt-1 text-light-primary"><i data-lucide="trash-2" class="icon icon-button"></i></button>
        </div>
      </template>
    </div>
    <div class="flex flex-col sm:flex-row items-stretch sm:items-end gap-gutter-sm pt-gutter-sm border-t border-light-outline-variant">
      <div class="flex flex-col gap-gutter-xs flex-1">
        <label for="misi-baru" class="form-label">Tambah Poin Misi</label>
        <input id="misi-baru" type="text" x-model="newMission" @keydown.enter.prevent="addMission()" placeholder="Tuliskan poin misi baru..." class="form-input">
      </div>
      <button type="button" @click="addMission()" class="btn btn-outline"><i data-lucide="plus" class="icon icon-button"></i><span>Tambah Misi</span></button>
    </div>
  </section>

  <section aria-labelledby="nilai-heading" class="bg-light-surface-container rounded-xl p-gutter-lg lg:p-gutter-xl border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col gap-gutter-md">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-sm pb-gutter-sm border-b border-light-outline-variant">
      <h2 id="nilai-heading" class="font-headline text-title-lg text-light-on-surface">Nilai Institusi</h2>
      <x-admin.badge variant="neutral"><span x-text="form.values.length"></span> Nilai</x-admin.badge>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-md">
      <template x-for="(value, index) in form.values" :key="index">
        <div class="rounded-lg border border-light-outline-variant bg-light-surface-container-low p-gutter-md flex flex-col gap-gutter-sm">
          <div class="flex items-center justify-between gap-gutter-sm">
            <span class="inline-flex items-center gap-2 font-body text-label-lg text-light-primary"><i data-lucide="sparkles" class="icon icon-button"></i><span x-text="'Nilai ' + (index + 1)"></span></span>
            <button type="button" @click="removeValue(index)" :aria-label="'Hapus nilai institusi ke-' + (index + 1)" class="table-action is-danger"><i data-lucide="trash-2" class="icon icon-topbar"></i><span>Hapus</span></button>
          </div>
          <label class="sr-only" :for="'nilai-judul-' + index" x-text="'Nama nilai ke-' + (index + 1)"></label>
          <input :id="'nilai-judul-' + index" :name="'core_values[' + index + '][title]'" type="text" x-model="value.title" placeholder="Nama nilai" class="form-input">
          <label class="sr-only" :for="'nilai-desc-' + index" x-text="'Deskripsi nilai ke-' + (index + 1)"></label>
          <textarea :id="'nilai-desc-' + index" :name="'core_values[' + index + '][description]'" rows="3" x-model="value.description" placeholder="Deskripsi nilai" class="form-input"></textarea>
        </div>
      </template>
    </div>
    <div class="rounded-lg border border-dashed border-light-outline bg-light-surface-container-low p-gutter-md flex flex-col gap-gutter-sm">
      <h3 class="font-body text-label-lg text-light-on-surface">Tambah Nilai Baru</h3>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-sm">
        <div class="flex flex-col gap-gutter-xs">
          <label for="nilai-baru-judul" class="form-label">Nama Nilai</label>
          <input id="nilai-baru-judul" type="text" x-model="newValue.title" placeholder="Contoh: Profesional" class="form-input">
        </div>
        <div class="flex flex-col gap-gutter-xs">
          <label for="nilai-baru-desc" class="form-label">Deskripsi Nilai</label>
          <input id="nilai-baru-desc" type="text" x-model="newValue.description" placeholder="Penjelasan singkat nilai" class="form-input">
        </div>
      </div>
      <button type="button" @click="addValue()" class="btn btn-outline self-start"><i data-lucide="plus" class="icon icon-button"></i><span>Tambah Nilai</span></button>
    </div>
  </section>

  <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-gutter-sm">
    <button type="submit" class="btn btn-primary sm:min-w-[220px]"><i data-lucide="save" class="icon icon-button"></i><span>Simpan Visi &amp; Misi</span></button>
    <a href="{{ route('admin.visi-misi') }}" class="btn btn-ghost"><i data-lucide="rotate-ccw" class="icon icon-button"></i><span>Batalkan Perubahan</span></a>
  </div>
</form>
@endsection
