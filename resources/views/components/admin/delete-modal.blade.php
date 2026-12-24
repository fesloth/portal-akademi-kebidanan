@props(['id' => 'delete-modal-title'])
{{-- Modal konfirmasi hapus dengan formulir sungguhan (metode DELETE) --}}
<x-admin.modal show="deleteOpen" max-width="max-w-md" :labelled-by="$id">
  <div class="flex items-start gap-gutter-md">
    <span class="w-12 h-12 rounded-full bg-light-secondary-container text-light-primary flex items-center justify-center shrink-0">
      <i data-lucide="trash-2" class="icon icon-card"></i>
    </span>
    <div class="flex flex-col gap-gutter-xs min-w-0">
      <h2 id="{{ $id }}" class="font-headline text-title-lg text-light-on-surface">Konfirmasi Hapus</h2>
      <p class="font-body text-body-md text-light-on-surface-variant">
        Apakah Anda yakin ingin menghapus <span class="font-semibold text-light-on-surface break-words" x-text="deleteTargetTitle"></span>? Tindakan ini tidak dapat dibatalkan.
      </p>
    </div>
  </div>
  <form method="POST" :action="deleteAction" class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center sm:justify-end gap-gutter-sm">
    @csrf
    @method('DELETE')
    <button type="button" @click="deleteOpen = false" class="btn btn-ghost">Batal</button>
    <button type="submit" class="btn btn-danger">
      <i data-lucide="trash-2" class="icon icon-button"></i><span>Ya, Hapus</span>
    </button>
  </form>
</x-admin.modal>
