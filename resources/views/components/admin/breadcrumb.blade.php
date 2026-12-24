@props(['current' => 'Dashboard'])
<nav aria-label="Breadcrumb" class="flex items-center gap-2 flex-wrap min-w-0">
  <a href="{{ route('admin.dashboard') }}" class="font-body text-body-md text-light-on-surface-variant hover:text-light-primary transition-colors">Panel Admin</a>
  <span class="text-light-outline" aria-hidden="true">/</span>
  <span aria-current="page" class="font-body text-body-md font-medium text-light-primary truncate max-w-[150px] sm:max-w-none">{{ $current }}</span>
</nav>
