@extends('layouts.admin')

@section('title', 'Kelola Berita — Panel Admin AKBIS')
@section('breadcrumb', 'Berita')
@section('main_attrs')
    x-data="deleteConfirm()"
@endsection

@section('content')
<section aria-label="Header Halaman" class="bg-light-surface-container rounded-xl p-gutter-lg lg:p-gutter-xl border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
  <div class="flex flex-col gap-gutter-xs">
    <h1 class="font-display text-headline-lg text-light-on-surface">Kelola Berita</h1>
    <p class="font-body text-body-md text-light-on-surface-variant text-pretty">Kelola berita kampus yang ditampilkan pada halaman publik portal AKBIS.</p>
  </div>
  <a href="{{ route('admin.berita.create') }}" class="btn btn-primary shrink-0 self-start sm:self-center"><i data-lucide="plus" class="icon icon-button"></i><span>Tambah Berita</span></a>
</section>

@include('admin.partials.flash')

<section aria-label="Pencarian dan Filter" class="bg-light-surface-container rounded-xl p-gutter-md lg:p-gutter-lg border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)]">
  <form method="GET" action="{{ route('admin.berita') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-gutter-sm items-end">
    <div class="lg:col-span-5 flex flex-col gap-gutter-xs">
      <label for="search-berita" class="form-label">Cari Berita</label>
      <div class="relative">
        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-light-on-surface-variant pointer-events-none inline-flex items-center justify-center"><i data-lucide="search" class="icon icon-button"></i></span>
        <input id="search-berita" name="q" type="search" value="{{ $search }}" placeholder="Cari judul berita..." class="form-input !pl-10">
      </div>
    </div>
    <div class="lg:col-span-3 flex flex-col gap-gutter-xs">
      <label for="filter-kategori-berita" class="form-label">Kategori</label>
      <select id="filter-kategori-berita" name="kategori" class="form-input">
        <option value="">Semua Kategori</option>
        @foreach ($categories as $category)
          <option value="{{ $category }}" @selected($categoryFilter === $category)>{{ $category }}</option>
        @endforeach
      </select>
    </div>
    <div class="lg:col-span-2 flex flex-col gap-gutter-xs">
      <label for="filter-status-berita" class="form-label">Status</label>
      <select id="filter-status-berita" name="status" class="form-input">
        <option value="">Semua Status</option>
        <option value="published" @selected($statusFilter === 'published')>Dipublikasikan</option>
        <option value="draft" @selected($statusFilter === 'draft')>Draft</option>
      </select>
    </div>
    <div class="lg:col-span-2 flex items-center gap-gutter-sm">
      <button type="submit" class="btn btn-primary flex-1"><i data-lucide="sliders-horizontal" class="icon icon-button"></i><span>Terapkan</span></button>
      <a href="{{ route('admin.berita') }}" class="btn btn-ghost flex-1" aria-label="Reset filter"><i data-lucide="rotate-ccw" class="icon icon-button"></i></a>
    </div>
  </form>
</section>

<section aria-labelledby="table-title-berita" class="bg-light-surface-container rounded-xl border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] overflow-hidden min-w-0">
  <div class="p-gutter-md lg:p-gutter-lg border-b border-light-outline-variant flex flex-wrap items-center justify-between gap-gutter-sm">
    <h2 id="table-title-berita" class="font-headline text-title-lg text-light-on-surface">Daftar Berita</h2>
    <x-admin.badge variant="neutral">{{ $news->total() }} Data</x-admin.badge>
  </div>

  @if ($news->isEmpty())
    <div class="px-gutter-lg py-section-sm flex flex-col items-center text-center gap-gutter-sm">
      <span class="w-14 h-14 rounded-full bg-light-secondary-container text-light-primary flex items-center justify-center"><i data-lucide="inbox" class="icon icon-feature"></i></span>
      <h3 class="font-headline text-title-md text-light-on-surface">Berita tidak ditemukan</h3>
      <p class="font-body text-body-md text-light-on-surface-variant max-w-md">
        @if ($search !== '' || $categoryFilter !== '' || $statusFilter !== '')
          Tidak ada berita yang sesuai dengan pencarian atau filter yang dipilih.
        @else
          Belum ada berita yang terdaftar. Klik &ldquo;Tambah Berita&rdquo; untuk mulai menambahkan.
        @endif
      </p>
      @if ($search !== '' || $categoryFilter !== '' || $statusFilter !== '')
        <a href="{{ route('admin.berita') }}" class="btn btn-outline btn-sm"><i data-lucide="rotate-ccw" class="icon icon-topbar"></i><span>Reset Filter</span></a>
      @endif
    </div>
  @else
    <div class="table-scroll w-full">
      <x-admin.table style="min-width: 980px">
        <thead>
          <tr>
            <th scope="col" class="w-14">No.</th>
            <th scope="col">Judul Berita</th>
            <th scope="col">Kategori</th>
            <th scope="col">Tanggal Publikasi</th>
            <th scope="col">Status</th>
            <th scope="col" class="!text-right">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($news as $item)
            <tr class="hover:bg-light-surface-container-low transition-colors duration-state-change">
              <td class="tabular-nums text-light-on-surface-variant">{{ $news->firstItem() + $loop->index }}</td>
              <td>
                <div class="flex items-center gap-gutter-sm">
                  <img src="{{ $item->imageUrl() }}" alt="Foto {{ $item->title }}" class="w-16 h-11 object-cover rounded border border-light-outline-variant shrink-0" loading="lazy">
                  <span class="font-body text-label-lg text-light-on-surface">{{ $item->title }}</span>
                </div>
              </td>
              <td><x-admin.badge variant="neutral">{{ $item->category }}</x-admin.badge></td>
              <td class="whitespace-nowrap tabular-nums text-light-on-surface-variant">{{ $item->formattedDate('d M Y') }}</td>
              <td><x-admin.badge :variant="$item->status === 'published' ? 'published' : 'draft'">{{ $item->statusLabel() }}</x-admin.badge></td>
              <td class="!text-right">
                <div class="inline-flex items-center justify-end gap-2">
                  @if ($item->status === 'published')
                    <a href="{{ route('berita.show', $item->slug) }}" target="_blank" rel="noopener" class="table-action"><i data-lucide="eye" class="icon icon-topbar"></i><span>Lihat</span></a>
                  @endif
                  <a href="{{ route('admin.berita.edit', $item) }}" class="table-action"><i data-lucide="pencil" class="icon icon-topbar"></i><span>Edit</span></a>
                  <button type="button" @click="askDelete({{ Js::from($item->title) }}, {{ Js::from(route('admin.berita.destroy', $item)) }})" class="table-action is-danger"><i data-lucide="trash-2" class="icon icon-topbar"></i><span>Hapus</span></button>
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </x-admin.table>
    </div>

    <div class="px-gutter-md lg:px-gutter-lg py-gutter-md border-t border-light-outline-variant bg-light-surface-container-low flex flex-col sm:flex-row items-center justify-between gap-gutter-sm">
      <p class="font-body text-label-sm text-light-on-surface-variant">Menampilkan {{ $news->firstItem() }}–{{ $news->lastItem() }} dari {{ $news->total() }} berita</p>
      @if ($news->hasPages())
        <nav aria-label="Navigasi halaman tabel" class="flex items-center gap-gutter-xs flex-wrap justify-center">
          @if ($news->onFirstPage())
            <span aria-disabled="true" class="btn btn-ghost btn-sm opacity-50 cursor-not-allowed"><i data-lucide="chevron-left" class="icon icon-topbar"></i><span>Sebelumnya</span></span>
          @else
            <a href="{{ $news->previousPageUrl() }}" rel="prev" class="btn btn-ghost btn-sm"><i data-lucide="chevron-left" class="icon icon-topbar"></i><span>Sebelumnya</span></a>
          @endif
          @foreach ($news->getUrlRange(1, $news->lastPage()) as $page => $url)
            @if ($page === $news->currentPage())
              <span aria-current="page" class="min-h-10 min-w-10 px-2 inline-flex items-center justify-center rounded border font-body text-label-sm bg-light-primary text-light-on-primary border-light-primary tabular-nums">{{ $page }}</span>
            @else
              <a href="{{ $url }}" aria-label="Halaman {{ $page }}" class="min-h-10 min-w-10 px-2 inline-flex items-center justify-center rounded border font-body text-label-sm transition-colors bg-light-surface text-light-on-surface border-light-outline-variant hover:bg-light-secondary-container tabular-nums">{{ $page }}</a>
            @endif
          @endforeach
          @if ($news->hasMorePages())
            <a href="{{ $news->nextPageUrl() }}" rel="next" class="btn btn-ghost btn-sm"><span>Berikutnya</span><i data-lucide="chevron-right" class="icon icon-topbar"></i></a>
          @else
            <span aria-disabled="true" class="btn btn-ghost btn-sm opacity-50 cursor-not-allowed"><span>Berikutnya</span><i data-lucide="chevron-right" class="icon icon-topbar"></i></span>
          @endif
        </nav>
      @endif
    </div>
  @endif
</section>

<x-admin.delete-modal id="delete-title-berita" />
@endsection
