@props(['for', 'label', 'required' => false, 'errorKey' => null, 'errorExpr' => null, 'errorText' => null])
<div class="flex flex-col gap-gutter-xs">
  <label for="{{ $for }}" class="form-label">{{ $label }} @if ($required)<span class="text-light-primary" aria-hidden="true">*</span>@endif</label>
  {{ $slot }}
  @if ($errorKey)
    <p class="form-error" role="alert" x-show="errors.{{ $errorKey }}" x-cloak><i data-lucide="circle-alert" class="icon icon-button"></i><span @if ($errorExpr) x-text="{{ $errorExpr }}" @else>{{ $errorText }}@endif</span></p>
  @endif
</div>
