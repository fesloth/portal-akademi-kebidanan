@extends('layouts.admin')

@section('title', 'Dashboard Admin — Akademi Kebidanan Bina Sehat (AKBIS)')
@section('breadcrumb', 'Dashboard')

@section('content')
<section aria-label="Ringkasan Selamat Datang" class="bg-light-surface-container rounded-xl p-gutter-lg lg:p-gutter-xl border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col lg:flex-row lg:items-center justify-between gap-gutter-lg">
  <div class="flex flex-col gap-gutter-xs">
    <span class="font-body text-label-sm text-light-primary">{{ now()->locale('id')->translatedFormat('l, d F Y') }} — Panel Administrator AKBIS</span>
    <h1 class="font-display text-headline-lg text-light-on-surface">Selamat Datang, {{ auth()->user()->name ?? 'Administrator' }}.</h1>
    <p class="font-body text-body-md text-light-on-surface-variant text-pretty">Kelola informasi dan kegiatan AKBIS melalui panel administrator.</p>
  </div>
  <div class="flex flex-col sm:flex-row flex-wrap items-stretch sm:items-center gap-gutter-sm shrink-0">
    <a href="{{ route('admin.berita.create') }}" class="btn btn-primary"><i data-lucide="plus" class="icon icon-button"></i><span>Tambah Berita</span></a>
    <a href="{{ route('admin.pengumuman.create') }}" class="btn btn-outline"><i data-lucide="plus" class="icon icon-button"></i><span>Tambah Pengumuman</span></a>
    <a href="{{ route('admin.pengabdian.create') }}" class="btn btn-secondary"><i data-lucide="plus" class="icon icon-button"></i><span>Tambah Pengabdian</span></a>
  </div>
</section>

@include('admin.partials.flash')

<section aria-label="Statistik Konten AKBIS" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-gutter-md items-stretch">
  <article class="bg-light-surface-container border-light-outline-variant rounded-lg p-gutter-md border shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col justify-between gap-gutter-md">
    <div class="flex items-center justify-between gap-gutter-sm">
      <span class="font-body text-label-sm text-light-on-surface-variant">Total Berita</span>
      <div class="w-9 h-9 rounded-md bg-light-secondary-container text-light-primary flex items-center justify-center shrink-0"><i data-lucide="newspaper" class="icon icon-card"></i></div>
    </div>
    <div class="flex items-center justify-between gap-gutter-xs">
      <span class="font-headline text-headline-lg text-light-on-surface tabular-nums">{{ $stats['news_total'] }}</span>
      <span class="font-body text-label-sm text-light-primary">{{ $stats['news_published'] }} Published</span>
    </div>
  </article>
  <article class="bg-light-surface-container border-light-outline-variant rounded-lg p-gutter-md border shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col justify-between gap-gutter-md">
    <div class="flex items-center justify-between gap-gutter-sm">
      <span class="font-body text-label-sm text-light-on-surface-variant">Total Pengumuman</span>
      <div class="w-9 h-9 rounded-md bg-light-secondary-container text-light-primary flex items-center justify-center shrink-0"><i data-lucide="megaphone" class="icon icon-card"></i></div>
    </div>
    <div class="flex items-center justify-between gap-gutter-xs">
      <span class="font-headline text-headline-lg text-light-on-surface tabular-nums">{{ $stats['announcement_total'] }}</span>
      <span class="font-body text-label-sm text-light-primary">{{ $stats['announcement_published'] }} Published</span>
    </div>
  </article>
  <article class="bg-light-surface-container border-light-outline-variant rounded-lg p-gutter-md border shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col justify-between gap-gutter-md">
    <div class="flex items-center justify-between gap-gutter-sm">
      <span class="font-body text-label-sm text-light-on-surface-variant">Program Studi</span>
      <div class="w-9 h-9 rounded-md bg-light-secondary-container text-light-primary flex items-center justify-center shrink-0"><i data-lucide="graduation-cap" class="icon icon-card"></i></div>
    </div>
    <div class="flex items-center justify-between gap-gutter-xs">
      <span class="font-headline text-headline-lg text-light-on-surface tabular-nums">{{ $stats['program_total'] }}</span>
      <span class="font-body text-label-sm text-light-on-surface-variant">Program</span>
    </div>
  </article>
  <article class="bg-light-surface-container border-light-outline-variant rounded-lg p-gutter-md border shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col justify-between gap-gutter-md">
    <div class="flex items-center justify-between gap-gutter-sm">
      <span class="font-body text-label-sm text-light-on-surface-variant">Total Fasilitas</span>
      <div class="w-9 h-9 rounded-md bg-light-secondary-container text-light-primary flex items-center justify-center shrink-0"><i data-lucide="library" class="icon icon-card"></i></div>
    </div>
    <div class="flex items-center justify-between gap-gutter-xs">
      <span class="font-headline text-headline-lg text-light-on-surface tabular-nums">{{ $stats['facility_total'] }}</span>
      <span class="font-body text-label-sm text-light-on-surface-variant">Unit Kampus</span>
    </div>
  </article>
  <article class="bg-peach-soft border-light-primary-container rounded-lg p-gutter-md border shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col justify-between gap-gutter-md">
    <div class="flex items-center justify-between gap-gutter-sm">
      <span class="font-body text-label-sm text-light-on-primary-container">Pengabdian Masyarakat</span>
      <div class="w-9 h-9 rounded-md bg-light-surface-container text-light-primary flex items-center justify-center shrink-0"><i data-lucide="heart-handshake" class="icon icon-card"></i></div>
    </div>
    <div class="flex items-center justify-between gap-gutter-xs">
      <span class="font-headline text-headline-lg text-light-primary tabular-nums">{{ $totalServices }}</span>
      <span class="font-body text-label-sm text-light-on-primary-container">Kegiatan</span>
    </div>
  </article>
</section>

<section id="tabel-pengabdian" aria-labelledby="table-heading" class="bg-light-surface-container rounded-xl border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] overflow-hidden min-w-0">
  <div class="p-gutter-lg border-b border-light-outline-variant flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-sm">
    <div class="flex flex-col gap-gutter-xs">
      <h2 id="table-heading" class="font-headline text-title-lg text-light-on-surface">Kegiatan Pengabdian Masyarakat Terbaru</h2>
      <p class="font-body text-body-md text-light-on-surface-variant">Daftar kegiatan pengabdian masyarakat yang terdaftar di portal AKBIS.</p>
    </div>
    <a href="{{ route('admin.pengabdian.index') }}" class="self-start sm:self-auto inline-flex items-center gap-2 font-body text-label-lg text-light-primary hover:text-light-secondary transition-colors shrink-0">
      <span>Lihat Semua</span><i data-lucide="arrow-right" class="icon icon-button"></i>
    </a>
  </div>
  <div class="table-scroll w-full">
    <table class="admin-table min-w-[820px]">
      <thead>
        <tr>
          <th scope="col">Judul Kegiatan</th>
          <th scope="col">Kategori</th>
          <th scope="col">Tanggal</th>
          <th scope="col">Status</th>
          <th scope="col" class="!text-right">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($latestServices as $service)
          <tr class="hover:bg-light-surface-container-low transition-colors duration-state-change">
            <td class="px-gutter-lg py-gutter-md">
              <div class="flex items-center gap-gutter-sm min-w-[240px]">
                <img src="{{ $service->imageUrl() }}" alt="Foto kegiatan {{ $service->title }}" class="w-14 h-10 object-cover rounded border border-light-outline-variant shrink-0" loading="lazy">
                <span class="font-body text-body-md text-light-on-surface">{{ $service->title }}</span>
              </div>
            </td>
            <td class="px-gutter-md py-gutter-md"><span class="admin-badge badge-neutral">{{ $service->category }}</span></td>
            <td class="px-gutter-md py-gutter-md font-body text-body-md text-light-on-surface-variant tabular-nums whitespace-nowrap">{{ $service->formattedEventDate('d M Y') }}</td>
            <td class="px-gutter-md py-gutter-md"><span class="admin-badge {{ $service->status === 'published' ? 'badge-published' : 'badge-draft' }}">{{ $service->statusLabel() }}</span></td>
            <td class="px-gutter-lg py-gutter-md text-right">
              <div class="inline-flex items-center justify-end gap-2">
                @if ($service->status === 'published')
                  <a href="{{ route('pengabdian.show', $service->slug) }}" target="_blank" rel="noopener" class="table-action"><i data-lucide="eye" class="icon icon-topbar"></i><span>Lihat</span></a>
                @endif
                <a href="{{ route('admin.pengabdian.edit', $service) }}" class="table-action"><i data-lucide="pencil" class="icon icon-topbar"></i><span>Ubah</span></a>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="5" class="px-gutter-lg py-gutter-xl text-center font-body text-body-md text-light-on-surface-variant">Belum ada kegiatan pengabdian masyarakat. <a href="{{ route('admin.pengabdian.create') }}" class="text-light-primary hover:text-light-secondary underline">Tambah kegiatan</a>.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</section>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-gutter-lg">
  <section aria-labelledby="berita-terbaru" class="bg-light-surface-container rounded-xl p-gutter-lg border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col gap-gutter-sm min-w-0">
    <div class="flex items-center justify-between gap-gutter-sm pb-gutter-sm border-b border-light-outline-variant">
      <div class="flex items-center gap-2">
        <span class="w-9 h-9 rounded-md bg-light-secondary-container text-light-primary flex items-center justify-center shrink-0"><i data-lucide="newspaper" class="icon icon-card"></i></span>
        <h2 id="berita-terbaru" class="font-headline text-title-lg text-light-on-surface">Berita Terbaru</h2>
      </div>
      <span class="admin-badge badge-neutral">{{ $stats['news_total'] }} Artikel</span>
    </div>
    <ul class="divide-y divide-light-outline-variant">
      @forelse ($latestNews as $news)
        <li class="py-gutter-sm flex items-start justify-between gap-gutter-md">
          <div class="flex flex-col gap-0.5 min-w-0">
            <span class="font-body text-label-sm text-light-on-surface-variant tabular-nums">{{ $news->formattedDate('d M Y') }}</span>
            <a href="{{ route('admin.berita.edit', $news) }}" class="font-body text-body-md text-light-on-surface hover:text-light-primary transition-colors">{{ $news->title }}</a>
          </div>
          <span class="admin-badge {{ $news->status === 'published' ? 'badge-published' : 'badge-draft' }} shrink-0">{{ $news->statusLabel() }}</span>
        </li>
      @empty
        <li class="py-gutter-md font-body text-body-md text-light-on-surface-variant">Belum ada berita.</li>
      @endforelse
    </ul>
    <a href="{{ route('admin.berita') }}" class="inline-flex items-center gap-2 font-body text-label-lg text-light-primary hover:text-light-secondary transition-colors self-start mt-auto pt-gutter-sm">
      <span>Kelola Berita</span><i data-lucide="arrow-right" class="icon icon-button"></i>
    </a>
  </section>

  <section aria-labelledby="pengumuman-terbaru" class="bg-light-surface-container rounded-xl p-gutter-lg border border-light-outline-variant shadow-[0_8px_28px_rgba(48,37,32,0.06)] flex flex-col gap-gutter-sm min-w-0">
    <div class="flex items-center justify-between gap-gutter-sm pb-gutter-sm border-b border-light-outline-variant">
      <div class="flex items-center gap-2">
        <span class="w-9 h-9 rounded-md bg-light-secondary-container text-light-primary flex items-center justify-center shrink-0"><i data-lucide="megaphone" class="icon icon-card"></i></span>
        <h2 id="pengumuman-terbaru" class="font-headline text-title-lg text-light-on-surface">Pengumuman Terbaru</h2>
      </div>
      <span class="admin-badge badge-neutral">{{ $stats['announcement_published'] }} Published</span>
    </div>
    <ul class="divide-y divide-light-outline-variant">
      @forelse ($latestAnnouncements as $announcement)
        <li class="py-gutter-sm flex items-start justify-between gap-gutter-md">
          <div class="flex flex-col gap-0.5 min-w-0">
            <span class="font-body text-label-sm text-light-on-surface-variant tabular-nums">{{ $announcement->formattedDate('d M Y') }}</span>
            <a href="{{ route('admin.pengumuman.edit', $announcement) }}" class="font-body text-body-md text-light-on-surface hover:text-light-primary transition-colors">{{ $announcement->title }}</a>
          </div>
          @if ($announcement->is_priority)
            <span class="admin-badge badge-priority shrink-0">Prioritas</span>
          @else
            <span class="admin-badge {{ $announcement->status === 'published' ? 'badge-published' : 'badge-draft' }} shrink-0">{{ $announcement->statusLabel() }}</span>
          @endif
        </li>
      @empty
        <li class="py-gutter-md font-body text-body-md text-light-on-surface-variant">Belum ada pengumuman.</li>
      @endforelse
    </ul>
    <a href="{{ route('admin.pengumuman') }}" class="inline-flex items-center gap-2 font-body text-label-lg text-light-primary hover:text-light-secondary transition-colors self-start mt-auto pt-gutter-sm">
      <span>Kelola Pengumuman</span><i data-lucide="arrow-right" class="icon icon-button"></i>
    </a>
  </section>
</div>
@endsection
