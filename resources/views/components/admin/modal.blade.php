@props(['show' => 'modalOpen', 'maxWidth' => 'max-w-2xl', 'labelledBy' => null])
<div x-show="{{ $show }}" x-cloak class="fixed inset-0 z-[70] flex items-center justify-center p-gutter-md" role="dialog" aria-modal="true" @if ($labelledBy) aria-labelledby="{{ $labelledBy }}" @endif>
  <div x-show="{{ $show }}" x-transition.opacity class="absolute inset-0 admin-modal-backdrop" @click="{{ $show }} = false"></div>
  <div x-show="{{ $show }}" x-transition.scale.origin.center class="relative w-full {{ $maxWidth }} max-h-[90vh] overflow-y-auto admin-card p-gutter-lg flex flex-col gap-gutter-md">
    {{ $slot }}
  </div>
</div>
