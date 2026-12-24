<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Panel Administrator — Akademi Kebidanan Bina Sehat (AKBIS)')</title>
  <meta name="description" content="Panel administrator Akademi Kebidanan Bina Sehat (AKBIS).">
  <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 36 36'%3E%3Crect width='36' height='36' rx='8' fill='%23FFF5EB'/%3E%3Cpath d='M18 4L6 9.5V17.5C6 25.1 11.1 31.8 18 33.5C24.9 31.8 30 25.1 30 17.5V9.5L18 4Z' stroke='%23B85C4B' stroke-width='2' fill='%23FFF5EB'/%3E%3Cpath d='M18 11C15.8 11 14 12.8 14 15C14 17.5 18 22 18 22C18 22 22 17.5 22 15C22 12.8 20.2 11 18 11Z' fill='%23B85C4B'/%3E%3C/svg%3E">
  @vite(['resources/css/app.css', 'resources/js/admin.js'])
</head>
<body class="min-h-screen bg-light-surface text-light-on-surface font-body antialiased">
  <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-[90] focus:px-gutter-md focus:py-gutter-sm focus:rounded focus:bg-light-primary focus:text-light-on-primary focus:font-body focus:text-label-lg focus:shadow-lg">Lewati ke konten utama</a>

  <div class="min-h-screen" x-data="adminShell()" @keydown.escape.window="sidebarOpen = false; userOpen = false; logoutOpen = false">
    <!-- Overlay sidebar mobile -->
    <div x-show="sidebarOpen" x-cloak x-transition.opacity @click="sidebarOpen = false" class="fixed inset-0 z-40 bg-[#302520]/55 lg:hidden" aria-hidden="true"></div>

    <x-admin.sidebar />

    <div class="lg:pl-[264px] min-h-screen flex flex-col">
      <x-admin.topbar :breadcrumb="$__env->yieldContent('breadcrumb', 'Dashboard')" />

      <main id="main-content" tabindex="-1" class="flex-1 p-gutter-md lg:p-gutter-xl flex flex-col gap-gutter-lg max-w-[1200px] w-full mx-auto focus:outline-none" @yield('main_attrs')>
        @yield('content')
      </main>
    </div>

    <x-admin.logout-modal />
  </div>

  <!-- Kontainer notifikasi -->
  <div id="toast-container" aria-live="polite" aria-atomic="false"></div>
</body>
</html>
