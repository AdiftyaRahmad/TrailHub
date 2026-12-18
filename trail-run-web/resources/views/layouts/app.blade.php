<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />

        <!-- Tailwind CDN & Config -->
        <script src="https://cdn.tailwindcss.com"></script>
        <script id="tailwind-config">
            tailwind.config = {
                theme: {
                    extend: {
                        colors: {
                            'primary-container': '#164a3a',
                            'on-primary': '#ffffff',
                            'primary-fixed': '#b9eed7',
                            'primary-fixed-dim': '#9dd1bc',
                            'surface-container-lowest': '#ffffff',
                            'surface-container-low': '#ebf5ef',
                            'surface-container': '#e0efe7',
                            'surface-container-high': '#d5eadf',
                            'surface-container-highest': '#c7e3d4',
                            'on-surface-variant': '#3f5249',
                            'on-background': '#10241c',
                            'outline-variant': '#b8d1c4',
                            'secondary-container': '#d8ede2',
                            'on-secondary-fixed': '#10241c',
                            'secondary': '#4f685c'
                        },
                        fontFamily: {
                            sans: ['Inter', 'sans-serif']
                        }
                    }
                }
            }
        </script>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            html { scroll-behavior: smooth; }
            [x-cloak] { display: none !important; }

            @keyframes trailFadeUp {
                from { opacity: 0; transform: translateY(18px); }
                to { opacity: 1; transform: translateY(0); }
            }

            .animate-fade-up {
                animation: trailFadeUp 0.65s cubic-bezier(0.22, 1, 0.36, 1) both;
            }
            .animate-delay-100 { animation-delay: 0.10s; }
            .animate-delay-200 { animation-delay: 0.20s; }
            .animate-delay-300 { animation-delay: 0.30s; }

            .js-reveal-enabled [data-reveal] {
                opacity: 0;
                transform: translateY(22px);
                transition: opacity 0.65s cubic-bezier(0.22, 1, 0.36, 1),
                            transform 0.65s cubic-bezier(0.22, 1, 0.36, 1);
                will-change: opacity, transform;
            }
            .js-reveal-enabled [data-reveal].is-visible {
                opacity: 1;
                transform: translateY(0);
            }

            .smooth-card {
                transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1),
                            box-shadow 0.35s cubic-bezier(0.22, 1, 0.36, 1),
                            border-color 0.25s ease;
            }
            .smooth-card:hover {
                transform: translateY(-4px);
            }

            @media (prefers-reduced-motion: reduce) {
                html { scroll-behavior: auto; }
                .animate-fade-up,
                .js-reveal-enabled [data-reveal],
                .smooth-card {
                    animation: none !important;
                    transition: none !important;
                    opacity: 1 !important;
                    transform: none !important;
                }
            }
        </style>
        <script>
            if ('IntersectionObserver' in window) {
                document.documentElement.classList.add('js-reveal-enabled');
            }
        </script>
    </head>
    <body class="font-sans antialiased bg-[#f4f9f6] text-[#10241c]">
        <div class="min-h-screen flex flex-col bg-[#f4f9f6]">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white border-b border-[#cde0d5]">
                    <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main class="flex-1">
                {{ $slot }}
            </main>

            <!-- TRAILHUB Footer -->
            <footer class="w-full bg-[#002117] text-white pt-14 pb-8 border-t border-[#164a3a]/40 mt-auto">
                <div class="max-w-[1280px] mx-auto px-6 sm:px-12">
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-10 mb-10">
                        <div class="md:col-span-5 flex flex-col gap-4">
                            <a href="{{ route('home') }}" class="font-black text-2xl text-white tracking-tight w-max hover:text-[#b9eed7] transition-colors">
                                TRAILHUB
                            </a>
                            <p class="text-sm text-[#b9eed7]/80 max-w-sm leading-relaxed">
                                Platform manajemen & pendaftaran event trail running terpadu di Indonesia. Daftar cepat, bayar resmi, dan check-in instan dengan E-Ticket QR.
                            </p>
                        </div>

                        <div class="md:col-span-3 flex flex-col gap-3">
                            <span class="text-xs font-bold text-[#6ee7b7] uppercase tracking-widest">Jelajahi</span>
                            <a class="text-sm text-white/80 hover:text-[#b9eed7] transition-colors" href="{{ route('home') }}">Beranda</a>
                            <a class="text-sm text-white/80 hover:text-[#b9eed7] transition-colors" href="{{ route('events.index') }}">Katalog Event</a>
                            <a class="text-sm text-white/80 hover:text-[#b9eed7] transition-colors" href="{{ route('favorites.index') }}">Event Favorit</a>
                        </div>

                        <div class="md:col-span-4 flex flex-col gap-3">
                            <span class="text-xs font-bold text-[#6ee7b7] uppercase tracking-widest">Akun & Penyelenggara</span>
                            @auth
                                @if(auth()->user()->role === 'admin')
                                    <a class="text-sm text-white/80 hover:text-[#b9eed7] transition-colors" href="{{ route('admin.dashboard') }}">Dashboard Admin</a>
                                @elseif(auth()->user()->role === 'organizer')
                                    <a class="text-sm text-white/80 hover:text-[#b9eed7] transition-colors" href="{{ route('organizer.dashboard') }}">Dashboard Organizer</a>
                                @elseif(auth()->user()->role === 'officer')
                                    <a class="text-sm text-white/80 hover:text-[#b9eed7] transition-colors" href="{{ route('officer.portal') }}">Portal Petugas</a>
                                @else
                                    <a class="text-sm text-white/80 hover:text-[#b9eed7] transition-colors" href="{{ route('dashboard') }}">Tiket Saya</a>
                                @endif
                                <a class="text-sm text-white/80 hover:text-[#b9eed7] transition-colors" href="{{ route('profile.edit') }}">Pengaturan Profil</a>
                                @if(auth()->user()->role === 'user')
                                    <a class="text-sm text-white/80 hover:text-[#b9eed7] transition-colors" href="{{ route('organizer.register-form') }}">Daftar Jadi Organizer</a>
                                @endif
                            @else
                                <a class="text-sm text-white/80 hover:text-[#b9eed7] transition-colors" href="{{ route('login') }}">Masuk ke Akun</a>
                                <a class="text-sm text-white/80 hover:text-[#b9eed7] transition-colors" href="{{ route('register') }}">Buat Akun Pelari</a>
                                <a class="text-sm text-white/80 hover:text-[#b9eed7] transition-colors" href="{{ route('login') }}">Portal Event Organizer</a>
                            @endauth
                        </div>
                    </div>

                    <div class="pt-6 border-t border-white/10 flex flex-col sm:flex-row justify-between items-center gap-4 text-xs text-[#b9eed7]/75">
                        <p>© {{ date('Y') }} TRAILHUB Indonesia. Built for the wild.</p>
                        <div class="flex flex-wrap items-center gap-5">
                            <span class="inline-flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-[16px] text-[#6ee7b7]">verified_user</span>
                                Pembayaran Aman Midtrans
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-[16px] text-[#b9eed7]">qr_code_scanner</span>
                                Mobile QR Check-in
                            </span>
                        </div>
                    </div>
                </div>
            </footer>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const revealEls = document.querySelectorAll('[data-reveal]');
                if (!revealEls.length) return;

                if (!('IntersectionObserver' in window)) {
                    revealEls.forEach(el => el.classList.add('is-visible'));
                    return;
                }

                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            const delay = entry.target.getAttribute('data-reveal-delay');
                            if (delay) {
                                entry.target.style.transitionDelay = delay + 'ms';
                            }
                            entry.target.classList.add('is-visible');
                            observer.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.08, rootMargin: '0px 0px -30px 0px' });

                revealEls.forEach(el => observer.observe(el));
            });
        </script>
    </body>
</html>
