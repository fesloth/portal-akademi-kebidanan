<!-- TOP BAR -->
<aside aria-label="Kontak cepat dan media sosial" class="bg-light-secondary text-light-on-secondary border-b border-light-outline-variant">
  <div class="max-w-[1240px] mx-auto px-gutter-lg lg:px-page-margin py-gutter-sm flex flex-wrap items-center justify-between gap-gutter-md">
    <div class="flex flex-wrap items-center gap-x-gutter-lg gap-y-gutter-xs">
      <a href="{{ $profile->phoneHref() }}" class="inline-flex items-center gap-2 text-light-on-secondary hover:opacity-85 transition-opacity duration-state-change">
        <i data-lucide="phone" class="icon icon-topbar"></i>
        <span class="font-body text-label-sm tabular-nums">{{ $profile->phone }}</span>
      </a>
      <a href="mailto:{{ $profile->email }}" class="inline-flex items-center gap-2 text-light-on-secondary hover:opacity-85 transition-opacity duration-state-change">
        <i data-lucide="mail" class="icon icon-topbar"></i>
        <span class="font-body text-label-sm">{{ $profile->email }}</span>
      </a>
      <span class="hidden md:inline-flex items-center gap-2 text-light-on-secondary min-w-0">
        <i data-lucide="map-pin" class="icon icon-topbar"></i>
        <span class="font-body text-label-sm">{{ $profile->address }}</span>
      </span>
    </div>
    <div class="flex items-center gap-gutter-md" aria-label="Media Sosial AKBIS">
      <a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer" aria-label="Instagram AKBIS" class="text-light-on-secondary hover:opacity-80 transition-opacity duration-state-change"><svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M7.8 2h8.4C19.4 2 22 4.6 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8C4.6 22 2 19.4 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2m-.2 2A3.6 3.6 0 0 0 4 7.6v8.8C4 18.39 5.61 20 7.6 20h8.8a3.6 3.6 0 0 0 3.6-3.6V7.6C20 5.61 18.39 4 16.4 4H7.6m9.65 1.5a1.25 1.25 0 0 1 1.25 1.25A1.25 1.25 0 0 1 17.25 8 1.25 1.25 0 0 1 16 6.75a1.25 1.25 0 0 1 1.25-1.25M12 7a5 5 0 0 1 5 5 5 5 0 0 1-5 5 5 5 0 0 1-5-5 5 5 0 0 1 5-5m0 2a3 3 0 0 0-3 3 3 3 0 0 0 3 3 3 3 0 0 0 3-3 3 3 0 0 0-3-3z"></path></svg></a>
      <a href="https://www.facebook.com/" target="_blank" rel="noopener noreferrer" aria-label="Facebook AKBIS" class="text-light-on-secondary hover:opacity-80 transition-opacity duration-state-change"><svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2.04c-5.5 0-10 4.49-10 10.02 0 5 3.66 9.15 8.44 9.9v-7H7.9v-2.9h2.54V9.85c0-2.51 1.49-3.89 3.78-3.89 1.09 0 2.23.19 2.23.19v2.47h-1.26c-1.24 0-1.63.77-1.63 1.56v1.88h2.78l-.45 2.9h-2.33v7a10 10 0 0 0 8.44-9.9c0-5.53-4.5-10.02-10-10.02z"></path></svg></a>
      <a href="https://www.youtube.com/" target="_blank" rel="noopener noreferrer" aria-label="YouTube AKBIS" class="text-light-on-secondary hover:opacity-80 transition-opacity duration-state-change"><svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M10 15l5.19-3L10 9v6m11.56-7.83c.13.47.22 1.1.28 1.9.07.8.1 1.49.1 2.09L22 12c0 2.19-.16 3.8-.44 4.83-.25.9-.83 1.48-1.73 1.73-.47.13-1.33.22-2.65.28-1.3.07-2.49.1-3.59.1L12 19c-4.19 0-6.8-.16-7.83-.44-.9-.25-1.48-.83-1.73-1.73-.13-.47-.22-1.1-.28-1.9-.07-.8-.1-1.49-.1-2.09L2 12c0-2.19.16-3.8.44-4.83.25-.9.83-1.48 1.73-1.73.47-.13 1.33-.22 2.65-.28 1.3-.07 2.49-.1 3.59-.1L12 5c4.19 0 6.8.16 7.83.44.9.25 1.48.83 1.73 1.73z"></path></svg></a>
    </div>
  </div>
</aside>
