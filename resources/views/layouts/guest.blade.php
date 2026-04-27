<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-200 antialiased bg-slate-900 selection:bg-indigo-500 selection:text-white">
        <!-- Background elements for premium feel -->
        <div class="fixed inset-0 z-[-1] overflow-hidden">
            <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] rounded-full bg-indigo-600/20 blur-[120px]"></div>
            <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] rounded-full bg-cyan-600/20 blur-[120px]"></div>
        </div>

        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
            <div class="mb-8 text-center">
                <a href="/" class="inline-block">
                    <img src="{{ asset('logo.png') }}" alt="Logo" class="w-24 h-24 mx-auto object-contain drop-shadow-[0_0_15px_rgba(99,102,241,0.5)] hover:scale-105 transition-transform duration-300">
                </a>
                <h2 class="mt-6 text-3xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-cyan-400 tracking-tight">
                    Sistem Inventaris
                </h2>
                <p class="text-slate-400 mt-2 text-sm font-medium">Masuk untuk mengelola stok Anda</p>
            </div>

            <div class="w-full sm:max-w-md mt-2 px-8 py-8 bg-slate-800/80 backdrop-blur-xl shadow-2xl shadow-indigo-500/10 border border-slate-700/50 sm:rounded-2xl relative">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
