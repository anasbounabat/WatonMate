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
        <link href="https://fonts.googleapis.com/css2?family=DynaPuff:wght@400..700&family=Outfit:wght@100..900&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-brand-text antialiased selection:bg-brand-primary selection:text-white">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-brand-bg relative overflow-hidden">
            <!-- Dynamic Background -->
            <div class="fixed inset-0 overflow-hidden pointer-events-none -z-10">
                <div class="absolute top-[-10%] left-[-10%] w-[50%] h-[50%] bg-blue-400/20 rounded-full blur-[120px] animate-pulse"></div>
                <div class="absolute bottom-[-10%] right-[-10%] w-[50%] h-[50%] bg-brand-primary/20 rounded-full blur-[120px] animate-pulse" style="animation-delay: 2s;"></div>
                <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[60%] h-[60%] bg-purple-400/10 rounded-full blur-[100px] animate-pulse" style="animation-delay: 4s;"></div>
            </div>

            <!-- Logo/Brand Section -->
            <div class="mb-8 text-center relative z-10 animate-fade-in-down">
                <a href="/" wire:navigate class="inline-flex items-center justify-center mb-6 group">
                    <div class="relative">
                        <div class="w-24 h-24 bg-gradient-to-br from-brand-primary to-blue-600 rounded-[32px] shadow-lg shadow-brand-primary/30 flex items-center justify-center transform group-hover:scale-110 transition-all duration-300 ease-out border-[3px] border-white/20 backdrop-blur-sm">
                            <span class="text-5xl">🚇</span>
                        </div>
                        <!-- Decorative ring -->
                        <div class="absolute -inset-3 border-2 border-brand-primary/20 rounded-[40px] -z-10 scale-90 group-hover:scale-100 transition-transform duration-500"></div>
                    </div>
                </a>
                <h1 class="font-display text-5xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-brand-text to-brand-primary mb-2 tracking-tight">
                    Wagon<span class="text-brand-primary">Mate</span>
                </h1>
                <p class="text-slate-500 font-body text-lg max-w-xs mx-auto leading-relaxed">Voyagez connectés, <br>arrivez ensemble.</p>
            </div>

            <!-- Form Container -->
            <div class="w-full sm:max-w-md px-8 py-10 bg-white/80 backdrop-blur-xl shadow-2xl overflow-hidden sm:rounded-[32px] border border-white/50 relative z-10 transform hover:shadow-brand-primary/10 transition-shadow duration-500 mx-4">
                {{ $slot }}
            </div>

            <!-- Footer -->
            <div class="mt-8 text-center text-xs text-slate-400 font-body relative z-10">
                <p>&copy; 2026 WagonMate. Tous droits réservés.</p>
            </div>
        </div>
    </body>
</html>
