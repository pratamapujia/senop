<!DOCTYPE html>
<html lang="id">

  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('meta_description', 'SMK Senopati Sedati adalah sekolah menengah kejuruan yang berfokus pada pendidikan vokasi dan pengembangan keterampilan praktis untuk mempersiapkan siswa menghadapi dunia kerja. Dengan kurikulum yang relevan dan fasilitas modern, SMK Senopati Sedati berkomitmen untuk mencetak lulusan yang kompeten, kreatif, dan siap bersaing di era globalisasi.')">
    <title>@yield('title', 'SMK Senopati Sedati')</title>

    {{-- =======================================================================
         1. FAVICON & WEB MANIFEST
         ======================================================================= --}}
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/senop/favicon/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/senop/favicon/favicon-16x16.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/senop/favicon/apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('assets/senop/favicon/site.webmanifest') }}">
    <link rel="shortcut icon" href="{{ asset('assets/senop/favicon/favicon.ico') }}">

    {{-- =======================================================================
         2. CORE ASSETS (LARAVEL VITE)
         ======================================================================= --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- =======================================================================
         3. VENDOR & CUSTOM STYLES
         ======================================================================= --}}
    <link rel="stylesheet" href="{{ asset('assets/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/extensions/fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/aos/aos.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/swiper/swiper-bundle.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/senop/senop.css') }}">

    {{-- Slot CSS khusus per halaman --}}
    @yield('css')
    @stack('css')
  </head>

  <body class="font-sans antialiased bg-gray-50 text-gray-800 min-h-screen overflow-x-hidden">

    {{-- =======================================================================
         PRELOADER OVERLAY
         ======================================================================= --}}
    <div id="preloader" class="fixed inset-0 z-9999 bg-gray-50 flex items-center justify-center transition-opacity duration-500">
      <div class="relative flex flex-col items-center">
        <img src="{{ asset('assets/senop/img/logo/icon.webp') }}" alt="Logo SMK Senopati" class="w-32 h-32 md:w-40 md:h-40 object-contain animate-pulse">

        {{-- Indikator Loading (3 Titik) --}}
        <div class="mt-6 flex gap-2">
          <div class="w-3 h-3 bg-primary rounded-full animate-bounce"></div>
          <div class="w-3 h-3 bg-primary rounded-full animate-bounce" style="animation-delay: 0.1s"></div>
          <div class="w-3 h-3 bg-primary rounded-full animate-bounce" style="animation-delay: 0.2s"></div>
        </div>

        <p class="mt-4 text-primary font-bold text-sm tracking-widest uppercase animate-pulse">Memuat Data...</p>
      </div>
    </div>

    {{-- =======================================================================
         LAYOUT STRUCTURE (HEADER, MAIN CONTENT, FOOTER)
         ======================================================================= --}}
    @include('layouts.header')

    <main>
      @yield('main')
    </main>

    @include('layouts.footer')

    {{-- =======================================================================
         FLOATING SCROLL-TO-TOP BUTTON
         ======================================================================= --}}
    <div id="progress-wrap"
      class="fixed right-6 bottom-14 h-12 flex items-center bg-white/90 backdrop-blur-md border border-blue-100 shadow-[0_4px_15px_rgba(0,0,0,0.1)] rounded-full z-9999 opacity-0 invisible transition-all duration-500 transform translate-y-10 group cursor-pointer overflow-hidden">

      <div class="relative w-12 h-12 flex items-center justify-center shrink-0">
        {{-- SVG Progress Circle (Perbaikan: -rotate-90) --}}
        <svg class="progress-circle svg-content absolute inset-0 w-full h-full -rotate-90 p-0.5" viewBox="-1 -1 102 102">
          <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" class="fill-none stroke-gray-200 stroke-5" />
          <path id="progress-path" d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" class="fill-none stroke-primary stroke-5 transition-all duration-100 ease-linear drop-shadow-sm" />
        </svg>

        <i class="bi bi-arrow-up text-lg font-bold text-primary relative z-10 transition-transform duration-300 group-hover:-translate-y-0.5"></i>
      </div>

      <span
        class="max-w-0 opacity-0 group-hover:max-w-25 group-hover:opacity-100 group-hover:pl-2 group-hover:pr-4 transition-all duration-500 ease-in-out whitespace-nowrap text-sm font-bold text-primary overflow-hidden">
        Ke Atas
      </span>
    </div>

    {{-- =======================================================================
         VENDOR & CUSTOM SCRIPTS
         ======================================================================= --}}
    <script src="{{ asset('assets/aos/aos.js') }}"></script>
    <script src="{{ asset('assets/swiper/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('assets/senop/senop.js') }}"></script>

    {{-- Slot JS khusus per halaman --}}
    @yield('js')
    @stack('js')
  </body>

</html>
