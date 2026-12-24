<!-- FOOTER -->
<footer id="kontak" class="bg-light-secondary text-light-on-secondary pt-section-lg pb-gutter-xl">
  <div class="max-w-[1240px] mx-auto px-gutter-lg lg:px-page-margin flex flex-col gap-gutter-xl">
    <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter-xl pb-gutter-xl border-b border-light-outline">
      <div class="md:col-span-5 flex flex-col gap-gutter-md">
        <div class="flex items-center gap-gutter-md">
          <div class="w-11 h-11 rounded-md bg-light-surface flex items-center justify-center shrink-0">
            <svg class="w-7 h-7" viewBox="0 0 36 36" fill="none" aria-hidden="true">
              <path d="M18 4L6 9.5V17.5C6 25.1 11.1 31.8 18 33.5C24.9 31.8 30 25.1 30 17.5V9.5L18 4Z" stroke="#B85C4B" stroke-width="2" fill="#FFF5EB"></path>
              <path d="M18 11C15.8 11 14 12.8 14 15C14 17.5 18 22 18 22C18 22 22 17.5 22 15C22 12.8 20.2 11 18 11Z" fill="#B85C4B"></path>
              <path d="M12.5 24.5C14.2 26.2 16 27 18 27C20 27 21.8 26.2 23.5 24.5" stroke="#70483D" stroke-width="2" stroke-linecap="round"></path>
            </svg>
          </div>
          <div class="flex flex-col">
            <span class="font-headline text-title-lg text-light-on-secondary">{{ $profile->name }}</span>
            <span class="font-body text-label-sm text-light-primary-container">Pendidikan Vokasi Kebidanan</span>
          </div>
        </div>
        <p class="font-body text-body-md text-light-on-secondary max-w-sm text-pretty">
          Mencetak bidan yang kompeten secara klinis, berintegritas moral, serta hadir mendampingi kesehatan ibu dan anak di tengah masyarakat.
        </p>
        <p class="font-body text-label-sm text-light-primary-container">{{ $profile->tagline }}</p>
      </div>

      <div class="md:col-span-3 flex flex-col gap-gutter-md">
        <h3 class="font-headline text-title-md text-light-on-secondary">Navigasi</h3>
        <ul class="flex flex-col gap-gutter-sm">
          <li><a href="{{ route('home') }}" class="font-body text-body-md text-light-on-secondary hover:text-light-primary-container transition-colors duration-state-change">Beranda</a></li>
          <li><a href="{{ route('profil') }}" class="font-body text-body-md text-light-on-secondary hover:text-light-primary-container transition-colors duration-state-change">Profil &amp; Visi Misi</a></li>
          <li><a href="{{ route('program-studi') }}" class="font-body text-body-md text-light-on-secondary hover:text-light-primary-container transition-colors duration-state-change">Program Studi D3 Kebidanan</a></li>
          <li><a href="{{ route('fasilitas') }}" class="font-body text-body-md text-light-on-secondary hover:text-light-primary-container transition-colors duration-state-change">Fasilitas Kampus</a></li>
          <li><a href="{{ route('berita.index') }}" class="font-body text-body-md text-light-on-secondary hover:text-light-primary-container transition-colors duration-state-change">Berita</a></li>
          <li><a href="{{ route('pengumuman') }}" class="font-body text-body-md text-light-on-secondary hover:text-light-primary-container transition-colors duration-state-change">Pengumuman</a></li>
          <li><a href="{{ route('pengabdian.index') }}" class="font-body text-body-md text-light-on-secondary hover:text-light-primary-container transition-colors duration-state-change">Pengabdian Masyarakat</a></li>
          <li><a href="{{ route('kontak') }}" class="font-body text-body-md text-light-on-secondary hover:text-light-primary-container transition-colors duration-state-change">Kontak</a></li>
        </ul>
      </div>

      <div class="md:col-span-4 flex flex-col gap-gutter-md">
        <h3 class="font-headline text-title-md text-light-on-secondary">Hubungi Kami</h3>
        <div class="flex flex-col gap-gutter-sm">
          <div class="flex items-start gap-gutter-sm">
            <i data-lucide="map-pin" class="icon icon-card"></i>
            <span class="font-body text-body-md text-light-on-secondary">{{ $profile->address }}</span>
          </div>
          <div class="flex items-center gap-gutter-sm">
            <i data-lucide="phone" class="icon icon-card"></i>
            <a href="{{ $profile->phoneHref() }}" class="font-body text-body-md text-light-on-secondary tabular-nums hover:text-light-primary-container transition-colors">{{ $profile->phone }}</a>
          </div>
          <div class="flex items-center gap-gutter-sm">
            <i data-lucide="mail" class="icon icon-card"></i>
            <a href="mailto:{{ $profile->email }}" class="font-body text-body-md text-light-on-secondary hover:text-light-primary-container transition-colors break-all">{{ $profile->email }}</a>
          </div>
        </div>

        <div class="flex items-center gap-gutter-md pt-gutter-xs" aria-label="Tautan Media Sosial">
          <a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer" aria-label="Instagram AKBIS" class="w-9 h-9 rounded-full bg-light-surface/15 text-light-on-secondary border border-light-outline flex items-center justify-center hover:bg-light-surface/25 transition-colors duration-state-change"><svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M7.8 2h8.4C19.4 2 22 4.6 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8C4.6 22 2 19.4 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2m-.2 2A3.6 3.6 0 0 0 4 7.6v8.8C4 18.39 5.61 20 7.6 20h8.8a3.6 3.6 0 0 0 3.6-3.6V7.6C20 5.61 18.39 4 16.4 4H7.6m9.65 1.5a1.25 1.25 0 0 1 1.25 1.25A1.25 1.25 0 0 1 17.25 8 1.25 1.25 0 0 1 16 6.75a1.25 1.25 0 0 1 1.25-1.25M12 7a5 5 0 0 1 5 5 5 5 0 0 1-5 5 5 5 0 0 1-5-5 5 5 0 0 1 5-5m0 2a3 3 0 0 0-3 3 3 3 0 0 0 3 3 3 3 0 0 0 3-3 3 3 0 0 0-3-3z"></path></svg></a>
          <a href="https://www.facebook.com/" target="_blank" rel="noopener noreferrer" aria-label="Facebook AKBIS" class="w-9 h-9 rounded-full bg-light-surface/15 text-light-on-secondary border border-light-outline flex items-center justify-center hover:bg-light-surface/25 transition-colors duration-state-change"><svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2.04c-5.5 0-10 4.49-10 10.02 0 5 3.66 9.15 8.44 9.9v-7H7.9v-2.9h2.54V9.85c0-2.51 1.49-3.89 3.78-3.89 1.09 0 2.23.19 2.23.19v2.47h-1.26c-1.24 0-1.63.77-1.63 1.56v1.88h2.78l-.45 2.9h-2.33v7a10 10 0 0 0 8.44-9.9c0-5.53-4.5-10.02-10-10.02z"></path></svg></a>
          <a href="https://www.youtube.com/" target="_blank" rel="noopener noreferrer" aria-label="YouTube AKBIS" class="w-9 h-9 rounded-full bg-light-surface/15 text-light-on-secondary border border-light-outline flex items-center justify-center hover:bg-light-surface/25 transition-colors duration-state-change"><svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M10 15l5.19-3L10 9v6m11.56-7.83c.13.47.22 1.1.28 1.9.07.8.1 1.49.1 2.09L22 12c0 2.19-.16 3.8-.44 4.83-.25.9-.83 1.48-1.73 1.73-.47.13-1.33.22-2.65.28-1.3.07-2.49.1-3.59.1L12 19c-4.19 0-6.8-.16-7.83-.44-.9-.25-1.48-.83-1.73-1.73-.13-.47-.22-1.1-.28-1.9-.07-.8-.1-1.49-.1-2.09L2 12c0-2.19.16-3.8.44-4.83.25-.9.83-1.48 1.73-1.73.47-.13 1.33-.22 2.65-.28 1.3-.07 2.49-.1 3.59-.1L12 5c4.19 0 6.8.16 7.83.44.9.25 1.48.83 1.73 1.73z"></path></svg></a>
        </div>
      </div>
    </div>

    <div class="flex flex-wrap items-center justify-between gap-gutter-md">
      <p class="font-body text-label-sm text-light-on-secondary">© {{ now()->year }} {{ $profile->name }}. Hak Cipta Dilindungi.</p>
      <p class="font-body text-label-sm text-light-primary-container">Terakreditasi {{ $profile->accreditation ?: 'LAM-PTKes' }} • Yogyakarta, Indonesia</p>
    </div>
  </div>
</footer>
