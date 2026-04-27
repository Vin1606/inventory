<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Sistem Inventaris') }}</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Inter', sans-serif; background: #0f172a; color: #f8fafc; }
        .glass { background: rgba(30, 41, 59, 0.7); backdrop-filter: blur(12px); border: 1px solid rgba(255, 255, 255, 0.05); }
        .glass-card { background: #1e293b; border-radius: 1rem; border: 1px solid rgba(255, 255, 255, 0.05); box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06); transition: transform 0.2s ease; }
        .glass-card:hover { transform: translateY(-3px); box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.2), 0 4px 6px -2px rgba(0, 0, 0, 0.1); }
        .sidebar-link { transition: all 0.3s ease; color: #94a3b8; }
        .sidebar-link:hover { background: rgba(51, 65, 85, 0.5); color: #f8fafc; }
        .sidebar-link.active { background: linear-gradient(to right, #4f46e5, #06b6d4); color: #ffffff; font-weight: 600; box-shadow: 0 0 15px rgba(79, 70, 229, 0.3); border: none; }
        
        /* Table overrides for dark theme */
        table { border-collapse: collapse; width: 100%; }
        table th { border: 1px solid #334155 !important; color: #94a3b8 !important; background-color: rgba(30, 41, 59, 0.8) !important; }
        table td { border: 1px solid #334155 !important; color: #e2e8f0 !important; }
        table tr:hover td { background-color: rgba(51, 65, 85, 0.5) !important; }
        
        /* Input overrides */
        input, select, textarea { background-color: #0f172a !important; border-color: #334155 !important; color: #f8fafc !important; }
        input:focus, select:focus, textarea:focus { border-color: #6366f1 !important; ring-color: #6366f1 !important; }
    </style>
</head>
<body class="font-sans antialiased text-gray-200">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside class="w-64 glass fixed h-full z-10 flex flex-col justify-between border-r border-slate-800">
            <div>
                <div class="h-20 flex items-center justify-center border-b border-slate-700/50 gap-3 px-4">
                    <img src="{{ asset('logo.png') }}" alt="Logo" class="w-10 h-10 object-contain drop-shadow-[0_0_10px_rgba(99,102,241,0.5)]">
                    <h1 class="text-xl font-bold tracking-tight text-white">Inventaris</h1>
                </div>
                <nav class="mt-6 flex flex-col gap-1 px-3">
                    <a href="{{ route('dashboard') }}" class="sidebar-link px-4 py-2.5 rounded-lg flex items-center gap-3 {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                        Dashboard
                    </a>
                    <a href="{{ route('categories.index') }}" class="sidebar-link px-4 py-2.5 rounded-lg flex items-center gap-3 {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                        Kategori
                    </a>
                    <a href="{{ route('products.index') }}" class="sidebar-link px-4 py-2.5 rounded-lg flex items-center gap-3 {{ request()->routeIs('products.*') ? 'active' : '' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                        Data Barang
                    </a>
                    <a href="{{ route('transactions.index') }}" class="sidebar-link px-4 py-2.5 rounded-lg flex items-center gap-3 {{ request()->routeIs('transactions.*') ? 'active' : '' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
                        Transaksi
                    </a>
                    <a href="{{ route('reports.index') }}" class="sidebar-link px-4 py-2.5 rounded-lg flex items-center gap-3 {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        Laporan
                    </a>
                </nav>
            </div>
            <div class="p-4 border-t border-slate-700/50">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2 text-rose-400 hover:bg-slate-800 rounded-lg transition-colors flex items-center gap-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 ml-64 flex flex-col min-h-screen">
            <!-- Header -->
            <header class="min-h-[5rem] py-5 bg-slate-900/80 backdrop-blur-md sticky top-0 z-10 flex flex-col md:flex-row md:items-center justify-between px-8 border-b border-slate-800 gap-4">
                <div class="flex-1 w-full">
                    @isset($header)
                        {{ $header }}
                    @endisset
                </div>
                <div class="flex items-center gap-4 self-start md:self-auto mt-2 md:mt-0">
                    <span class="text-xs font-semibold bg-slate-800 text-slate-300 px-3 py-1.5 rounded-md border border-slate-700 shadow-sm">{{ strtoupper(Auth::user()->role) }}</span>
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-500 to-cyan-500 text-white flex items-center justify-center font-bold shadow-md ring-2 ring-slate-800">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                </div>
            </header>

            <!-- Content -->
            <main class="flex-1 p-8">
                @if (session('success'))
                    <div class="mb-6 p-4 rounded-lg bg-emerald-900/30 border border-emerald-800 text-emerald-400 flex items-center gap-3 text-sm">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                        {{ session('success') }}
                    </div>
                @endif
                @if ($errors->any())
                    <div class="mb-6 p-4 rounded-lg bg-rose-900/30 border border-rose-800 text-rose-400 text-sm">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
