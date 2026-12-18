<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'TRAILHUB') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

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
                            'on-surface-variant': '#3f5249',
                            'on-background': '#10241c',
                            'outline-variant': '#b8d1c4',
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
            @keyframes trailFadeUp {
                from { opacity: 0; transform: translateY(16px); }
                to { opacity: 1; transform: translateY(0); }
            }
            .animate-fade-up {
                animation: trailFadeUp 0.55s cubic-bezier(0.22, 1, 0.36, 1) both;
            }
            .animate-delay-100 { animation-delay: 0.1s; }
            @media (prefers-reduced-motion: reduce) {
                .animate-fade-up {
                    animation: none !important;
                    opacity: 1 !important;
                    transform: none !important;
                }
            }
        </style>
    </head>
    <body class="font-sans text-[#10241c] antialiased bg-[#f4f9f6]">
        <div class="min-h-screen flex flex-col justify-center items-center py-8 px-4 sm:px-6 lg:px-8 relative overflow-hidden">
            <!-- Subtle Green Ambient Background Accent -->
            <div class="pointer-events-none fixed -top-32 -right-32 w-[420px] h-[420px] rounded-full bg-[#b9eed7]/45 blur-[110px] -z-10"></div>
            <div class="pointer-events-none fixed -bottom-32 -left-32 w-[420px] h-[420px] rounded-full bg-[#6ee7b7]/25 blur-[110px] -z-10"></div>

            {{ $slot }}
        </div>
    </body>
</html>
