<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="#0F4C3A">

        <title>{{ $title ?? 'Beranda' }} - {{ config('app.name', 'Sistem Informasi Portal Pelatihan Terpadu') }}</title>

        <!-- Reveal Ready (non-blocking, inline script) -->
        <script>if(!matchMedia('(prefers-reduced-motion: reduce)').matches)document.documentElement.classList.add('reveal-ready');</script>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <!-- Progress Bar Scroll -->
        <div id="scroll-progress-bar" class="fixed top-0 left-0 z-50 h-1 transition-all" style="background-color: var(--color-primary);"></div>
        
        <!-- Position Indicator (hanya layar lebar dan tamu) -->
        @guest
            <div id="position-indicator" class="hidden lg:block fixed right-6 top-1/2 -translate-y-1/2 z-40 flex flex-col gap-3">
                <!-- Positions akan di-generate oleh JS -->
            </div>
        @endguest
        
        <div class="min-h-screen" style="background-color: var(--color-bg);">
            @include('layouts.navigation')

            <!-- Brand Band (Photo + Header) -->
            <div data-brand="band" id="hero-band" x-data="{ shrink: false }" x-init="window.addEventListener('scroll', () => shrink = window.scrollY > 24)" :style="'background: linear-gradient(180deg, rgba(11, 40, 31, 0.80), rgba(11, 58, 44, 0.94)), url(\"/images/gedung-saraswati.jpeg\") center 35% / cover; color: white; padding-top: ' + (shrink ? '60px' : '72px') + '; margin-top: ' + (shrink ? '-60px' : '-72px') + '; background-attachment: fixed; transition: padding-top 200ms, margin-top 200ms;'" >
                <!-- Page Header (Slot $header) -->
                @isset($header)
                    <header class="py-5" style="padding-top: 20px; padding-bottom: 36px;">
                        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endisset
            </div>

            <!-- Flash Messages -->
            <x-flash type="success" />
            <x-flash type="error" />

            <!-- Page Content -->
            <main class="pb-20">
                {{ $slot }}
            </main>

            <!-- Tombol Naik ke Atas (Back to Top) -->
            <div x-data="{ scrollTop: false }" x-init="window.addEventListener('scroll', () => scrollTop = window.scrollY > 400)" class="fixed bottom-4 right-4 z-40 print:hidden sm:bottom-6 sm:right-6">
                <button 
                    x-show="scrollTop"
                    x-transition
                    @click="window.scrollTo({ top: 0, behavior: 'smooth' })"
                    aria-label="Kembali ke atas"
                    class="w-10 h-10 sm:w-11 sm:h-11 rounded-full flex items-center justify-center transition-colors duration-200 text-white hover:opacity-90 active:scale-[0.97]"
                    style="background-color: var(--color-primary);"
                >
                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="18 15 12 9 6 15"></polyline>
                    </svg>
                </button>
            </div>
        </div>

        @stack('scripts')
    </body>
</html>
