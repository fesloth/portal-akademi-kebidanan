@props([
    'show' => 'deleteOpen',
    'id' => 'delete-modal-title',
    'action' => 'confirmDelete()',
    'target' => '',
    'prefix' => 'Apakah Anda yakin ingin menghapus',
    'title' => 'Konfirmasi Hapus',
    'icon' => 'trash-2',
    'confirmLabel' => 'Ya, Hapus',
    'suffix' => '',
])
<div x-show="{{ $show }}" x-cloak class="fixed inset-0 z-[70] flex items-center justify-center p-gutter-md" role="dialog" aria-modal="true" aria-labelledby="{{ $id }}">
  <div x-show="{{ $show }}" x-transition.opacity class="absolute inset-0 admin-modal-backdrop" @click="{{ $show }} = false"></div>
  <div x-show="{{ $show }}" x-transition.scale.origin.center class="relative w-full max-w-md admin-card p-gutter-lg flex flex-col gap-gutter-md">
    <div class="flex items-start gap-gutter-md">
      <span class="w-12 h-12 rounded-full bg-light-secondary-container text-light-primary flex items-center justify-center shrink-0">
        <i data-lucide="{{ $icon }}" class="icon icon-card"></i>
      </span>
      <div class="flex flex-col gap-gutter-xs min-w-0">
        <h2 id="{{ $id }}" class="font-headline text-title-lg text-light-on-surface">{{ $title }}</h2>
        <p class="font-body text-body-md text-light-on-surface-variant">{{ $prefix }} @if ($target !== '')<span class="font-semibold text-light-on-surface break-words" x-text="{{ $target }}"></span>@endif{{ $suffix }}? Tindakan ini tidak dapat dibatalkan.</p>
      </div>
    </div>
    <div class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center sm:justify-end gap-gutter-sm">
      <button type="button" @click="{{ $show }} = false" class="btn btn-ghost">Batal</button>
      <button type="button" @click="{{ $action }}" class="btn btn-danger">
        <i data-lucide="{{ $icon }}" class="icon icon-button"></i><span>{{ $confirmLabel }}</span>
      </button>
    </div>
  </div>
</div>
