@extends('layouts.admin')

@section('title', 'Kelola Program Studi — Panel Admin AKBIS')
@section('breadcrumb', 'Program Studi')
@section('main_attrs')
    x-data="deleteConfirm()"
@endsection

@section('content')
<section aria-label="Header Halaman" class="bg-light-surface-container rounded-xl p-gutter-lg lg:p-gutter-xl border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
  <div class="flex flex-col gap-gutter-xs">
    <h1 class="font-display text-headline-lg text-light-on-surface">Kelola Program Studi</h1>
    <p class="font-body text-body-md text-light-on-surface-variant text-pretty">Kelola informasi program studi yang ditampilkan pada halaman publik portal AKBIS.</p>
  </div>
  <a href="{{ route('admin.program-studi.create') }}" class="btn btn-primary shrink-0 self-start sm:self-center"><i data-lucide="plus" class="icon icon-button"></i><span>Tambah Program Studi</span></a>
</section>

@include('admin.partials.flash')

<section aria-label="Pencarian" class="bg-light-surface-container rounded-xl p-gutter-md lg:p-gutter-lg border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)]">
  <form method="GET" action="{{ route('admin.program-studi') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-sm items-end">
    <div class="sm:col-span-2 flex flex-col gap-gutter-xs">
      <label for="search-prodi" class="form-label">Cari Program Studi</label>
      <div class="relative">
        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-light-on-surface-variant pointer-events-none inline-flex items-center justify-center"><i data-lucide="search" class="icon icon-button"></i></span>
        <input id="search-prodi" name="q" type="search" value="{{ $search }}" placeholder="Cari nama program studi..." class="form-input !pl-10">
      </div>
    </div>
    <div class="flex items-center gap-gutter-sm">
      <button type="submit" class="btn btn-primary flex-1"><i data-lucide="sliders-horizontal" class="icon icon-button"></i><span>Terapkan</span></button>
      <a href="{{ route('admin.program-studi') }}" class="btn btn-ghost flex-1" aria-label="Reset filter"><i data-lucide="rotate-ccw" class="icon icon-button"></i></a>
    </div>
  </form>
</section>

<section aria-labelledby="table-title-prodi" class="bg-light-surface-container rounded-xl border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] overflow-hidden min-w-0">
  <div class="p-gutter-md lg:p-gutter-lg border-b border-light-outline-variant flex flex-wrap items-center justify-between gap-gutter-sm">
    <h2 id="table-title-prodi" class="font-headline text-title-lg text-light-on-surface">Daftar Program Studi</h2>
    <x-admin.badge variant="neutral">{{ $programs->total() }} Data</x-admin.badge>
  </div>

  @if ($programs->isEmpty())
    <div class="px-gutter-lg py-section-sm flex flex-col items-center text-center gap-gutter-sm">
      <span class="w-14 h-14 rounded-full bg-light-secondary-container text-light-primary flex items-center justify-center"><i data-lucide="inbox" class="icon icon-feature"></i></span>
      <h3 class="font-headline text-title-md text-light-on-surface">Program studi tidak ditemukan</h3>
      <p class="font-body text-body-md text-light-on-surface-variant max-w-md">
        @if ($search !== '')
          Tidak ada program studi yang sesuai dengan pencarian.
        @else
          Belum ada program studi yang terdaftar. Klik &ldquo;Tambah Program Studi&rdquo; untuk mulai menambahkan.
        @endif
      </p>
      @if ($search !== '')
        <a href="{{ route('admin.program-studi') }}" class="btn btn-outline btn-sm"><i data-lucide="rotate-ccw" class="icon icon-topbar"></i><span>Reset Filter</span></a>
      @endif
    </div>
  @else
    <div class="table-scroll w-full">
      <x-admin.table style="min-width: 900px">
        <thead>
          <tr>
            <th scope="col" class="w-14">No.</th>
            <th scope="col">Nama Program Studi</th>
            <th scope="col">Jenjang</th>
            <th scope="col">Gelar Lulusan</th>
            <th scope="col">Masa Studi</th>
            <th scope="col">Akreditasi</th>
            <th scope="col" class="!text-right">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($programs as $item)
            <tr class="hover:bg-light-surface-container-low transition-colors duration-state-change">
              <td class="tabular-nums text-light-on-surface-variant">{{ $programs->firstItem() + $loop->index }}</td>
              <td>
                <div class="flex items-center gap-gutter-sm">
                  <span class="w-9 h-9 rounded-md bg-light-secondary-container text-light-primary flex items-center justify-center shrink-0"><i data-lucide="graduation-cap" class="icon icon-card"></i></span>
                  <span class="font-body text-label-lg text-light-on-surface">{{ $item->name }}</span>
                </div>
              </td>
              <td class="whitespace-nowrap">{{ $item->level }}</td>
              <td class="whitespace-nowrap">{{ $item->degree }}</td>
              <td class="whitespace-nowrap">{{ $item->duration }}</td>
              <td><x-admin.badge variant="published">{{ $item->accreditation ?: '-' }}</x-admin.badge></td>
              <td class="!text-right">
                <div class="inline-flex items-center justify-end gap-2">
                  <a href="{{ route('admin.program-studi.edit', $item) }}" class="table-action"><i data-lucide="pencil" class="icon icon-topbar"></i><span>Edit</span></a>
                  <button type="button" @click="askDelete({{ Js::from($item->name) }}, {{ Js::from(route('admin.program-studi.destroy', $item)) }})" class="table-action is-danger"><i data-lucide="trash-2" class="icon icon-topbar"></i><span>Hapus</span></button>
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </x-admin.table>
    </div>

    <div class="px-gutter-md lg:px-gutter-lg py-gutter-md border-t border-light-outline-variant bg-light-surface-container-low flex flex-col sm:flex-row items-center justify-between gap-gutter-sm">
      <p class="font-body text-label-sm text-light-on-surface-variant">Menampilkan {{ $programs->firstItem() }}–{{ $programs->lastItem() }} dari {{ $programs->total() }} program studi</p>
      @if ($programs->hasPages())
        <nav aria-label="Navigasi halaman tabel" class="flex items-center gap-gutter-xs flex-wrap justify-center">
          @if ($programs->onFirstPage())
            <span aria-disabled="true" class="btn btn-ghost btn-sm opacity-50 cursor-not-allowed"><i data-lucide="chevron-left" class="icon icon-topbar"></i><span>Sebelumnya</span></span>
          @else
            <a href="{{ $programs->previousPageUrl() }}" rel="prev" class="btn btn-ghost btn-sm"><i data-lucide="chevron-left" class="icon icon-topbar"></i><span>Sebelumnya</span></a>
          @endif
          @foreach ($programs->getUrlRange(1, $programs->lastPage()) as $page => $url)
            @if ($page === $programs->currentPage())
              <span aria-current="page" class="min-h-10 min-w-10 px-2 inline-flex items-center justify-center rounded border font-body text-label-sm bg-light-primary text-light-on-primary border-light-primary tabular-nums">{{ $page }}</span>
            @else
              <a href="{{ $url }}" aria-label="Halaman {{ $page }}" class="min-h-10 min-w-10 px-2 inline-flex items-center justify-center rounded border font-body text-label-sm transition-colors bg-light-surface text-light-on-surface border-light-outline-variant hover:bg-light-secondary-container tabular-nums">{{ $page }}</a>
            @endif
          @endforeach
          @if ($programs->hasMorePages())
            <a href="{{ $programs->nextPageUrl() }}" rel="next" class="btn btn-ghost btn-sm"><span>Berikutnya</span><i data-lucide="chevron-right" class="icon icon-topbar"></i></a>
          @else
            <span aria-disabled="true" class="btn btn-ghost btn-sm opacity-50 cursor-not-allowed"><span>Berikutnya</span><i data-lucide="chevron-right" class="icon icon-topbar"></i></span>
          @endif
        </nav>
      @endif
    </div>
  @endif
</section>

<x-admin.delete-modal id="delete-title-prodi" />
@endsection
