@extends('layouts.admin')

@section('title', 'Kelola Pengabdian Masyarakat — Panel Admin AKBIS')
@section('breadcrumb', 'Pengabdian Masyarakat')
@section('main_attrs')
    x-data="serviceIndex()"
@endsection

@section('content')
<section aria-label="Header Halaman" class="bg-light-surface-container rounded-xl p-gutter-lg lg:p-gutter-xl border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
  <div class="flex flex-col gap-gutter-xs">
    <h1 class="font-display text-headline-lg text-light-on-surface">Kelola Pengabdian Masyarakat</h1>
    <p class="font-body text-body-md text-light-on-surface-variant text-pretty">Kelola seluruh kegiatan pengabdian masyarakat Akademi Kebidanan Bina Sehat.</p>
  </div>
  <a href="{{ route('admin.pengabdian.create') }}" class="btn btn-primary shrink-0 self-start sm:self-center"><i data-lucide="plus" class="icon icon-button"></i><span>Tambah Kegiatan</span></a>
</section>

<section aria-label="Notifikasi Status" class="flex flex-col gap-gutter-sm">
  @if (session('success'))
    <div id="notif-success" role="status" x-data="{ show: true }" x-show="show" class="rounded-lg px-gutter-md py-gutter-sm bg-light-secondary-container border border-light-outline-variant flex items-start sm:items-center justify-between gap-gutter-md">
      <div class="flex items-start sm:items-center gap-gutter-sm min-w-0">
        <div class="w-8 h-8 rounded-full bg-light-secondary text-light-on-secondary flex items-center justify-center shrink-0"><i data-lucide="circle-check" class="icon icon-button"></i></div>
        <div class="flex flex-col sm:flex-row sm:items-center gap-2 min-w-0">
          <span class="font-body text-label-lg text-light-secondary shrink-0">Berhasil:</span>
          <span id="notif-success-text" class="font-body text-body-md text-light-on-secondary-container">{{ session('success') }}</span>
        </div>
      </div>
      <button type="button" @click="show = false" aria-label="Tutup notifikasi berhasil" class="w-8 h-8 rounded-md inline-flex items-center justify-center text-light-secondary hover:bg-light-surface/60 transition-colors shrink-0"><i data-lucide="x" class="icon icon-button"></i></button>
    </div>
  @endif

  @if (session('error'))
    <div id="notif-error" role="alert" x-data="{ show: true }" x-show="show" class="rounded-lg px-gutter-md py-gutter-sm bg-terracotta-soft border border-light-primary-container flex items-start sm:items-center justify-between gap-gutter-md">
      <div class="flex items-start sm:items-center gap-gutter-sm min-w-0">
        <div class="w-8 h-8 rounded-full bg-light-primary text-light-on-primary flex items-center justify-center shrink-0"><i data-lucide="circle-alert" class="icon icon-button"></i></div>
        <div class="flex flex-col sm:flex-row sm:items-center gap-2 min-w-0">
          <span class="font-body text-label-lg text-light-primary shrink-0">Gagal Memproses:</span>
          <span id="notif-error-text" class="font-body text-body-md text-light-on-primary-container">{{ session('error') }}</span>
        </div>
      </div>
      <button type="button" @click="show = false" aria-label="Tutup notifikasi gagal" class="w-8 h-8 rounded-md inline-flex items-center justify-center text-light-primary hover:bg-light-surface/60 transition-colors shrink-0"><i data-lucide="x" class="icon icon-button"></i></button>
    </div>
  @endif
</section>

<section aria-label="Statistik Kegiatan Pengabdian" class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md items-stretch">
  <article class="bg-light-surface-container rounded-lg p-gutter-md border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col justify-between gap-gutter-md">
    <div class="flex items-center justify-between gap-gutter-sm">
      <span class="font-body text-label-sm text-light-on-surface-variant">Total Kegiatan</span>
      <div class="w-9 h-9 rounded-md bg-light-secondary-container text-light-primary flex items-center justify-center shrink-0"><i data-lucide="heart-handshake" class="icon icon-card"></i></div>
    </div>
    <div class="flex items-center justify-between gap-gutter-xs">
      <span id="stat-total" class="font-headline text-headline-lg text-light-on-surface tabular-nums">{{ $stats['total'] }}</span>
      <span class="font-body text-label-sm text-light-on-surface-variant">Terdaftar</span>
    </div>
  </article>
  <article class="bg-light-surface-container rounded-lg p-gutter-md border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col justify-between gap-gutter-md">
    <div class="flex items-center justify-between gap-gutter-sm">
      <span class="font-body text-label-sm text-light-on-surface-variant">Dipublikasikan</span>
      <div class="w-9 h-9 rounded-md bg-light-secondary-container text-light-secondary flex items-center justify-center shrink-0"><i data-lucide="list-checks" class="icon icon-card"></i></div>
    </div>
    <div class="flex items-center justify-between gap-gutter-xs">
      <span id="stat-published" class="font-headline text-headline-lg text-light-secondary tabular-nums">{{ $stats['published'] }}</span>
      <span class="font-body text-label-sm text-light-secondary">Tayang Publik</span>
    </div>
  </article>
  <article class="bg-peach-soft rounded-lg p-gutter-md border border-light-primary-container shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col justify-between gap-gutter-md">
    <div class="flex items-center justify-between gap-gutter-sm">
      <span class="font-body text-label-sm text-light-on-primary-container">Draft</span>
      <div class="w-9 h-9 rounded-md bg-light-surface-container text-light-primary flex items-center justify-center shrink-0"><i data-lucide="square-pen" class="icon icon-card"></i></div>
    </div>
    <div class="flex items-center justify-between gap-gutter-xs">
      <span id="stat-draft" class="font-headline text-headline-lg text-light-primary tabular-nums">{{ $stats['draft'] }}</span>
      <span class="font-body text-label-sm text-light-on-primary-container">Menunggu Rilis</span>
    </div>
  </article>
</section>

<section aria-label="Pencarian dan Filter Kegiatan" class="bg-light-surface-container rounded-xl p-gutter-md lg:p-gutter-lg border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)]">
  <form method="GET" action="{{ route('admin.pengabdian.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-gutter-sm items-end">
    <div class="lg:col-span-4 flex flex-col gap-gutter-xs">
      <label for="search-input" class="form-label">Cari Kegiatan</label>
      <div class="relative">
        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-light-on-surface-variant pointer-events-none inline-flex items-center justify-center"><i data-lucide="search" class="icon icon-button"></i></span>
        <input id="search-input" name="q" type="search" value="{{ $search }}" placeholder="Cari judul kegiatan..." class="form-input !pl-10">
      </div>
    </div>
    <div class="lg:col-span-3 flex flex-col gap-gutter-xs">
      <label for="category-filter" class="form-label">Kategori</label>
      <select id="category-filter" name="kategori" class="form-input">
        <option value="">Semua Kategori</option>
        @foreach ($categories as $category)
          <option value="{{ $category }}" @selected($categoryFilter === $category)>{{ $category }}</option>
        @endforeach
      </select>
    </div>
    <div class="lg:col-span-2 flex flex-col gap-gutter-xs">
      <label for="status-filter" class="form-label">Status</label>
      <select id="status-filter" name="status" class="form-input">
        <option value="">Semua Status</option>
        <option value="published" @selected($statusFilter === 'published')>Dipublikasikan</option>
        <option value="draft" @selected($statusFilter === 'draft')>Draft</option>
      </select>
    </div>
    <div class="sm:col-span-2 lg:col-span-3 flex items-center gap-gutter-sm">
      <button type="submit" class="btn btn-primary flex-1"><i data-lucide="sliders-horizontal" class="icon icon-button"></i><span>Terapkan</span></button>
      <a href="{{ route('admin.pengabdian.index') }}" class="btn btn-secondary flex-1"><i data-lucide="rotate-ccw" class="icon icon-button"></i><span>Reset</span></a>
    </div>
  </form>
</section>

<section aria-labelledby="table-title" class="bg-light-surface-container rounded-xl border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] overflow-hidden min-w-0">
  <div class="p-gutter-md lg:p-gutter-lg border-b border-light-outline-variant flex flex-wrap items-center justify-between gap-gutter-md">
    <h2 id="table-title" class="font-headline text-title-lg text-light-on-surface">Daftar Kegiatan Pengabdian Masyarakat</h2>
    <x-admin.badge id="table-count-badge" variant="neutral" class="shrink-0">{{ $services->total() }} Kegiatan</x-admin.badge>
  </div>

  @if ($services->isEmpty())
    <div id="kegiatan-kosong" class="px-gutter-lg py-section-sm flex flex-col items-center text-center gap-gutter-sm">
      <span class="w-14 h-14 rounded-full bg-light-secondary-container text-light-primary flex items-center justify-center"><i data-lucide="inbox" class="icon icon-feature"></i></span>
      <h3 class="font-headline text-title-md text-light-on-surface">Kegiatan tidak ditemukan</h3>
      <p class="font-body text-body-md text-light-on-surface-variant max-w-md">
        @if ($search !== '' || $categoryFilter !== '' || $statusFilter !== '')
          Tidak ada kegiatan yang sesuai dengan pencarian atau filter yang dipilih.
        @else
          Belum ada kegiatan pengabdian masyarakat yang terdaftar. Klik &ldquo;Tambah Kegiatan&rdquo; untuk mulai menambahkan.
        @endif
      </p>
      @if ($search !== '' || $categoryFilter !== '' || $statusFilter !== '')
        <a href="{{ route('admin.pengabdian.index') }}" class="btn btn-outline btn-sm"><i data-lucide="rotate-ccw" class="icon icon-topbar"></i><span>Reset Filter</span></a>
      @endif
    </div>
  @else
    <!-- Tabel desktop -->
    <div class="hidden md:block table-scroll w-full">
      <x-admin.table style="min-width: 1080px">
        <thead>
          <tr>
            <th scope="col" class="w-14">No.</th>
            <th scope="col" class="w-24">Foto</th>
            <th scope="col">Judul Kegiatan</th>
            <th scope="col">Kategori</th>
            <th scope="col">Tanggal</th>
            <th scope="col">Lokasi</th>
            <th scope="col">Status</th>
            <th scope="col" class="!text-right">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($services as $service)
            <tr class="hover:bg-light-surface-container-low transition-colors duration-state-change">
              <td class="tabular-nums text-light-on-surface-variant">{{ $services->firstItem() + $loop->index }}</td>
              <td><img src="{{ $service->imageUrl() }}" alt="Foto {{ $service->title }}" class="w-16 h-11 object-cover rounded border border-light-outline-variant" loading="lazy"></td>
              <td>
                <span class="font-body text-label-lg text-light-on-surface">{{ $service->title }}</span>
                <span class="block font-body text-label-sm text-light-on-surface-variant">/{{ $service->slug }}</span>
              </td>
              <td><x-admin.badge variant="neutral">{{ $service->category }}</x-admin.badge></td>
              <td class="whitespace-nowrap tabular-nums text-light-on-surface-variant">{{ $service->formattedEventDate('d M Y') }}</td>
              <td class="text-light-on-surface-variant">{{ $service->location }}</td>
              <td><x-admin.badge :variant="$service->status === 'published' ? 'published' : 'draft'">{{ $service->statusLabel() }}</x-admin.badge></td>
              <td class="!text-right">
                <div class="inline-flex items-center justify-end gap-2">
                  @if ($service->status === 'published')
                    <a href="{{ route('pengabdian.show', $service->slug) }}" target="_blank" rel="noopener" class="table-action" title="Lihat detail kegiatan"><i data-lucide="eye" class="icon icon-topbar"></i><span>Lihat</span></a>
                  @endif
                  <a href="{{ route('admin.pengabdian.edit', $service) }}" class="table-action" title="Edit kegiatan"><i data-lucide="pencil" class="icon icon-topbar"></i><span>Edit</span></a>
                  <button type="button" @click="askDelete({{ Js::from($service->title) }}, {{ Js::from(route('admin.pengabdian.destroy', $service)) }})" class="table-action is-danger" title="Hapus kegiatan"><i data-lucide="trash-2" class="icon icon-topbar"></i><span>Hapus</span></button>
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </x-admin.table>
    </div>

    <!-- Kartu mobile -->
    <div class="md:hidden p-gutter-md flex flex-col gap-gutter-md">
      @foreach ($services as $service)
        <article class="rounded-lg border border-light-outline-variant bg-light-surface-container-low p-gutter-md flex flex-col gap-gutter-sm">
          <div class="flex items-start gap-gutter-sm">
            <img src="{{ $service->imageUrl() }}" alt="Foto {{ $service->title }}" class="w-20 h-14 object-cover rounded border border-light-outline-variant shrink-0" loading="lazy">
            <div class="flex flex-col gap-gutter-xs min-w-0">
              <span class="font-body text-label-sm text-light-on-surface-variant">Kegiatan #{{ $services->firstItem() + $loop->index }}</span>
              <h3 class="font-body text-label-lg text-light-on-surface">{{ $service->title }}</h3>
              <x-admin.badge :variant="$service->status === 'published' ? 'published' : 'draft'">{{ $service->statusLabel() }}</x-admin.badge>
            </div>
          </div>
          <div class="grid grid-cols-1 gap-1 font-body text-label-sm text-light-on-surface-variant">
            <span class="inline-flex items-center gap-2"><i data-lucide="tag" class="icon icon-topbar"></i><span>{{ $service->category }}</span></span>
            <span class="inline-flex items-center gap-2"><i data-lucide="calendar-days" class="icon icon-topbar"></i><span>{{ $service->formattedEventDate('d M Y') }}</span></span>
            <span class="inline-flex items-start gap-2"><i data-lucide="map-pin" class="icon icon-topbar"></i><span>{{ $service->location }}</span></span>
          </div>
          <div class="flex flex-wrap items-center gap-2 pt-gutter-sm border-t border-light-outline-variant">
            @if ($service->status === 'published')
              <a href="{{ route('pengabdian.show', $service->slug) }}" target="_blank" rel="noopener" class="table-action"><i data-lucide="eye" class="icon icon-topbar"></i><span>Lihat</span></a>
            @endif
            <a href="{{ route('admin.pengabdian.edit', $service) }}" class="table-action"><i data-lucide="pencil" class="icon icon-topbar"></i><span>Edit</span></a>
            <button type="button" @click="askDelete({{ Js::from($service->title) }}, {{ Js::from(route('admin.pengabdian.destroy', $service)) }})" class="table-action is-danger"><i data-lucide="trash-2" class="icon icon-topbar"></i><span>Hapus</span></button>
          </div>
        </article>
      @endforeach
    </div>

    <!-- Footer pagination -->
    <div class="px-gutter-md lg:px-gutter-lg py-gutter-md border-t border-light-outline-variant bg-light-surface-container-low flex flex-col sm:flex-row items-center justify-between gap-gutter-sm">
      <p id="pagination-info" class="font-body text-label-sm text-light-on-surface-variant">
        Menampilkan {{ $services->firstItem() }}–{{ $services->lastItem() }} dari {{ $services->total() }} kegiatan
      </p>
      @if ($services->hasPages())
        <nav aria-label="Navigasi halaman tabel" class="flex items-center gap-gutter-xs flex-wrap justify-center">
          @if ($services->onFirstPage())
            <span aria-disabled="true" class="btn btn-ghost btn-sm opacity-50 cursor-not-allowed"><i data-lucide="chevron-left" class="icon icon-topbar"></i><span>Sebelumnya</span></span>
          @else
            <a href="{{ $services->previousPageUrl() }}" rel="prev" class="btn btn-ghost btn-sm"><i data-lucide="chevron-left" class="icon icon-topbar"></i><span>Sebelumnya</span></a>
          @endif

          @foreach ($services->getUrlRange(1, $services->lastPage()) as $page => $url)
            @if ($page === $services->currentPage())
              <span aria-current="page" class="min-h-10 min-w-10 px-2 inline-flex items-center justify-center rounded border font-body text-label-sm bg-light-primary text-light-on-primary border-light-primary tabular-nums">{{ $page }}</span>
            @else
              <a href="{{ $url }}" aria-label="Halaman {{ $page }}" class="min-h-10 min-w-10 px-2 inline-flex items-center justify-center rounded border font-body text-label-sm transition-colors bg-light-surface text-light-on-surface border-light-outline-variant hover:bg-light-secondary-container tabular-nums">{{ $page }}</a>
            @endif
          @endforeach

          @if ($services->hasMorePages())
            <a href="{{ $services->nextPageUrl() }}" rel="next" class="btn btn-ghost btn-sm"><span>Berikutnya</span><i data-lucide="chevron-right" class="icon icon-topbar"></i></a>
          @else
            <span aria-disabled="true" class="btn btn-ghost btn-sm opacity-50 cursor-not-allowed"><span>Berikutnya</span><i data-lucide="chevron-right" class="icon icon-topbar"></i></span>
          @endif
        </nav>
      @endif
    </div>
  @endif
</section>

<!-- MODAL KONFIRMASI HAPUS -->
<x-admin.confirm-modal show="deleteOpen" id="delete-modal-title" target="deleteTargetTitle" action="$refs.deleteForm.submit()" />
<form x-ref="deleteForm" method="POST" :action="deleteAction" class="hidden" aria-hidden="true">
  @csrf
  @method('DELETE')
</form>
@endsection
