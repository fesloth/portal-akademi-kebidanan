@extends('layouts.admin')

@section('title', 'Kelola Fasilitas — Panel Admin AKBIS')
@section('breadcrumb', 'Fasilitas')
@section('main_attrs')
    x-data="deleteConfirm()"
@endsection

@section('content')
<section aria-label="Header Halaman" class="bg-light-surface-container rounded-xl p-gutter-lg lg:p-gutter-xl border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
  <div class="flex flex-col gap-gutter-xs">
    <h1 class="font-display text-headline-lg text-light-on-surface">Kelola Fasilitas</h1>
    <p class="font-body text-body-md text-light-on-surface-variant text-pretty">Kelola data fasilitas kampus yang ditampilkan pada halaman publik portal AKBIS.</p>
  </div>
  <a href="{{ route('admin.fasilitas.create') }}" class="btn btn-primary shrink-0 self-start sm:self-center"><i data-lucide="plus" class="icon icon-button"></i><span>Tambah Fasilitas</span></a>
</section>

@include('admin.partials.flash')

<section aria-label="Pencarian dan Filter" class="bg-light-surface-container rounded-xl p-gutter-md lg:p-gutter-lg border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)]">
  <form method="GET" action="{{ route('admin.fasilitas') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-gutter-sm items-end">
    <div class="lg:col-span-6 flex flex-col gap-gutter-xs">
      <label for="search-fasilitas" class="form-label">Cari Fasilitas</label>
      <div class="relative">
        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-light-on-surface-variant pointer-events-none inline-flex items-center justify-center"><i data-lucide="search" class="icon icon-button"></i></span>
        <input id="search-fasilitas" name="q" type="search" value="{{ $search }}" placeholder="Cari nama fasilitas..." class="form-input !pl-10">
      </div>
    </div>
    <div class="lg:col-span-3 flex flex-col gap-gutter-xs">
      <label for="filter-kategori-fasilitas" class="form-label">Kategori</label>
      <select id="filter-kategori-fasilitas" name="kategori" class="form-input">
        <option value="">Semua Kategori</option>
        @foreach ($categories as $category)
          <option value="{{ $category }}" @selected($categoryFilter === $category)>{{ $category }}</option>
        @endforeach
      </select>
    </div>
    <div class="lg:col-span-3 flex items-center gap-gutter-sm">
      <button type="submit" class="btn btn-primary flex-1"><i data-lucide="sliders-horizontal" class="icon icon-button"></i><span>Terapkan</span></button>
      <a href="{{ route('admin.fasilitas') }}" class="btn btn-ghost flex-1" aria-label="Reset filter"><i data-lucide="rotate-ccw" class="icon icon-button"></i></a>
    </div>
  </form>
</section>

<section aria-labelledby="table-title-fasilitas" class="bg-light-surface-container rounded-xl border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] overflow-hidden min-w-0">
  <div class="p-gutter-md lg:p-gutter-lg border-b border-light-outline-variant flex flex-wrap items-center justify-between gap-gutter-sm">
    <h2 id="table-title-fasilitas" class="font-headline text-title-lg text-light-on-surface">Daftar Fasilitas</h2>
    <x-admin.badge variant="neutral">{{ $facilities->total() }} Data</x-admin.badge>
  </div>

  @if ($facilities->isEmpty())
    <div class="px-gutter-lg py-section-sm flex flex-col items-center text-center gap-gutter-sm">
      <span class="w-14 h-14 rounded-full bg-light-secondary-container text-light-primary flex items-center justify-center"><i data-lucide="inbox" class="icon icon-feature"></i></span>
      <h3 class="font-headline text-title-md text-light-on-surface">Fasilitas tidak ditemukan</h3>
      <p class="font-body text-body-md text-light-on-surface-variant max-w-md">
        @if ($search !== '' || $categoryFilter !== '')
          Tidak ada fasilitas yang sesuai dengan pencarian atau filter yang dipilih.
        @else
          Belum ada fasilitas yang terdaftar. Klik &ldquo;Tambah Fasilitas&rdquo; untuk mulai menambahkan.
        @endif
      </p>
      @if ($search !== '' || $categoryFilter !== '')
        <a href="{{ route('admin.fasilitas') }}" class="btn btn-outline btn-sm"><i data-lucide="rotate-ccw" class="icon icon-topbar"></i><span>Reset Filter</span></a>
      @endif
    </div>
  @else
    <div class="table-scroll w-full">
      <x-admin.table style="min-width: 900px">
        <thead>
          <tr>
            <th scope="col" class="w-14">No.</th>
            <th scope="col" class="w-24">Foto</th>
            <th scope="col">Nama Fasilitas</th>
            <th scope="col">Kategori</th>
            <th scope="col">Deskripsi</th>
            <th scope="col" class="!text-right">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($facilities as $item)
            <tr class="hover:bg-light-surface-container-low transition-colors duration-state-change">
              <td class="tabular-nums text-light-on-surface-variant">{{ $facilities->firstItem() + $loop->index }}</td>
              <td><img src="{{ $item->imageUrl() }}" alt="Foto {{ $item->name }}" class="w-16 h-11 object-cover rounded border border-light-outline-variant" loading="lazy"></td>
              <td><span class="font-body text-label-lg text-light-on-surface">{{ $item->name }}</span></td>
              <td><x-admin.badge variant="neutral">{{ $item->category }}</x-admin.badge></td>
              <td><p class="font-body text-body-md text-light-on-surface-variant line-clamp-2 max-w-[340px]">{{ $item->description }}</p></td>
              <td class="!text-right">
                <div class="inline-flex items-center justify-end gap-2">
                  <a href="{{ route('admin.fasilitas.edit', $item) }}" class="table-action"><i data-lucide="pencil" class="icon icon-topbar"></i><span>Edit</span></a>
                  <button type="button" @click="askDelete({{ Js::from($item->name) }}, {{ Js::from(route('admin.fasilitas.destroy', $item)) }})" class="table-action is-danger"><i data-lucide="trash-2" class="icon icon-topbar"></i><span>Hapus</span></button>
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </x-admin.table>
    </div>

    <div class="px-gutter-md lg:px-gutter-lg py-gutter-md border-t border-light-outline-variant bg-light-surface-container-low flex flex-col sm:flex-row items-center justify-between gap-gutter-sm">
      <p class="font-body text-label-sm text-light-on-surface-variant">Menampilkan {{ $facilities->firstItem() }}–{{ $facilities->lastItem() }} dari {{ $facilities->total() }} fasilitas</p>
      @if ($facilities->hasPages())
        <nav aria-label="Navigasi halaman tabel" class="flex items-center gap-gutter-xs flex-wrap justify-center">
          @if ($facilities->onFirstPage())
            <span aria-disabled="true" class="btn btn-ghost btn-sm opacity-50 cursor-not-allowed"><i data-lucide="chevron-left" class="icon icon-topbar"></i><span>Sebelumnya</span></span>
          @else
            <a href="{{ $facilities->previousPageUrl() }}" rel="prev" class="btn btn-ghost btn-sm"><i data-lucide="chevron-left" class="icon icon-topbar"></i><span>Sebelumnya</span></a>
          @endif
          @foreach ($facilities->getUrlRange(1, $facilities->lastPage()) as $page => $url)
            @if ($page === $facilities->currentPage())
              <span aria-current="page" class="min-h-10 min-w-10 px-2 inline-flex items-center justify-center rounded border font-body text-label-sm bg-light-primary text-light-on-primary border-light-primary tabular-nums">{{ $page }}</span>
            @else
              <a href="{{ $url }}" aria-label="Halaman {{ $page }}" class="min-h-10 min-w-10 px-2 inline-flex items-center justify-center rounded border font-body text-label-sm transition-colors bg-light-surface text-light-on-surface border-light-outline-variant hover:bg-light-secondary-container tabular-nums">{{ $page }}</a>
            @endif
          @endforeach
          @if ($facilities->hasMorePages())
            <a href="{{ $facilities->nextPageUrl() }}" rel="next" class="btn btn-ghost btn-sm"><span>Berikutnya</span><i data-lucide="chevron-right" class="icon icon-topbar"></i></a>
          @else
            <span aria-disabled="true" class="btn btn-ghost btn-sm opacity-50 cursor-not-allowed"><span>Berikutnya</span><i data-lucide="chevron-right" class="icon icon-topbar"></i></span>
          @endif
        </nav>
      @endif
    </div>
  @endif
</section>

<x-admin.delete-modal id="delete-title-fasilitas" />
@endsection
