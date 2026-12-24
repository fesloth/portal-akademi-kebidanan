@if ($paginator->hasPages())
<nav aria-label="Navigasi Halaman Kegiatan" class="flex items-center justify-center gap-2 sm:gap-gutter-sm flex-wrap">
  @if ($paginator->onFirstPage())
    <span aria-disabled="true" class="min-h-[44px] inline-flex items-center gap-2 px-gutter-md py-gutter-sm rounded border border-light-outline-variant bg-light-surface-container text-light-on-surface font-body text-label-lg opacity-60 cursor-not-allowed">
      <i data-lucide="chevron-left" class="icon icon-button"></i>
      <span class="hidden sm:inline">Sebelumnya</span>
    </span>
  @else
    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Halaman sebelumnya" class="min-h-[44px] inline-flex items-center gap-2 px-gutter-md py-gutter-sm rounded border border-light-outline-variant bg-light-surface-container text-light-on-surface font-body text-label-lg transition-colors duration-state-change hover:bg-light-secondary-container">
      <i data-lucide="chevron-left" class="icon icon-button"></i>
      <span class="hidden sm:inline">Sebelumnya</span>
    </a>
  @endif

  @foreach ($elements as $element)
    @if (is_string($element))
      <span aria-disabled="true" class="w-11 h-11 inline-flex items-center justify-center font-body text-label-lg text-light-on-surface-variant">{{ $element }}</span>
    @endif

    @if (is_array($element))
      @foreach ($element as $page => $url)
        @if ($page == $paginator->currentPage())
          <span aria-current="page" aria-label="Halaman {{ $page }}" class="w-11 h-11 rounded bg-light-primary text-light-on-primary shadow-[0_4px_12px_rgba(153,68,53,0.2)] font-body text-label-lg tabular-nums inline-flex items-center justify-center">{{ $page }}</span>
        @else
          <a href="{{ $url }}" aria-label="Halaman {{ $page }}" class="w-11 h-11 rounded border border-light-outline-variant bg-light-surface-container text-light-on-surface hover:bg-light-secondary-container font-body text-label-lg tabular-nums inline-flex items-center justify-center transition-colors duration-state-change">{{ $page }}</a>
        @endif
      @endforeach
    @endif
  @endforeach

  @if ($paginator->hasMorePages())
    <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Halaman berikutnya" class="min-h-[44px] inline-flex items-center gap-2 px-gutter-md py-gutter-sm rounded border border-light-outline-variant bg-light-surface-container text-light-on-surface font-body text-label-lg transition-colors duration-state-change hover:bg-light-secondary-container">
      <span class="hidden sm:inline">Berikutnya</span>
      <i data-lucide="chevron-right" class="icon icon-button"></i>
    </a>
  @else
    <span aria-disabled="true" class="min-h-[44px] inline-flex items-center gap-2 px-gutter-md py-gutter-sm rounded border border-light-outline-variant bg-light-surface-container text-light-on-surface font-body text-label-lg opacity-60 cursor-not-allowed">
      <span class="hidden sm:inline">Berikutnya</span>
      <i data-lucide="chevron-right" class="icon icon-button"></i>
    </span>
  @endif
</nav>
@endif
