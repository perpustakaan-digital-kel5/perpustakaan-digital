<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Perpustakaan Simpati Star') }}</title>

        <!-- Tailwind CSS CDN -->
        <script src="https://cdn.tailwindcss.com"></script>
        <!-- Google Fonts (Plus Jakarta Sans) -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        <!-- Lucide Icons -->
        <script src="https://unpkg.com/lucide@latest"></script>
        <style>
            body { font-family: 'Plus Jakarta Sans', sans-serif; }
        </style>
    </head>
    <body class="font-sans antialiased bg-slate-100 text-slate-800">
        <div class="min-h-screen pb-20">
            
            <!-- TOP NAVIGATION BAR (SELALU MUNCUL & MENEMPEL DI ATAS) -->
            <nav class="sticky top-0 z-50 bg-emerald-950/95 backdrop-blur-md text-white border-b border-emerald-800/60 shadow-lg print:hidden">
                <div class="max-w-7xl mx-auto px-4 sm:px-6">
                    <div class="flex items-center justify-between h-16">
                        
                        <!-- Logo & Nama Perpustakaan (Klik untuk ke Dashboard) -->
                        <div class="flex items-center gap-3">
                            <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 group">
                                <div class="p-2 bg-emerald-500/20 border border-emerald-400/30 rounded-xl text-emerald-300 group-hover:bg-emerald-500/30 transition">
                                    <i data-lucide="book-open-check" class="w-5 h-5"></i>
                                </div>
                                <div>
                                    <span class="font-extrabold text-xs sm:text-sm tracking-wider uppercase block leading-none text-white">
                                        PERPUSTAKAAN SIMPATI STAR
                                    </span>
                                    <span class="text-[10px] text-emerald-300/80 font-medium">
                                        Sistem Informasi Perpustakaan
                                    </span>
                                </div>
                            </a>
                        </div>

                        <!-- Menu Navigasi Desktop -->
                        @auth
                            <div class="hidden md:flex items-center gap-2">
                                <!-- Tombol Kembali ke Dashboard -->
                                <a href="{{ route('dashboard') }}" 
                                   class="px-3.5 py-2 rounded-xl text-xs font-bold flex items-center gap-1.5 transition {{ request()->routeIs('dashboard') || request()->routeIs('books.index') || request()->routeIs('admin.books.index') ? 'bg-emerald-500 text-slate-950 shadow-md shadow-emerald-500/20' : 'text-emerald-100 hover:bg-emerald-900/70' }}">
                                    <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                                    <span>Dashboard</span>
                                </a>

                                @if(auth()->user()->role === 'admin')
                                    <!-- Menu Khusus Admin -->
                                    <a href="{{ route('admin.reports.index') }}" 
                                       class="px-3.5 py-2 rounded-xl text-xs font-bold flex items-center gap-1.5 transition {{ request()->routeIs('admin.reports.*') ? 'bg-emerald-500 text-slate-950 shadow-md' : 'text-emerald-100 hover:bg-emerald-900/70' }}">
                                        <i data-lucide="file-bar-chart-2" class="w-4 h-4"></i>
                                        <span>Laporan</span>
                                    </a>
                                @else
                                    <!-- Menu Khusus User / Peminjam -->
                                    <a href="{{ route('books.index') }}" 
                                       class="px-3.5 py-2 rounded-xl text-xs font-bold flex items-center gap-1.5 transition {{ request()->routeIs('books.show') || request()->routeIs('books.order') ? 'bg-emerald-800 text-white' : 'text-emerald-100 hover:bg-emerald-900/70' }}">
                                        <i data-lucide="library" class="w-4 h-4"></i>
                                        <span>Katalog</span>
                                    </a>
                                @endif

                                <!-- Tombol Scan Barcode -->
                                <a href="{{ route('scan') }}" 
                                   class="px-3.5 py-2 rounded-xl text-xs font-bold flex items-center gap-1.5 transition {{ request()->routeIs('scan') ? 'bg-emerald-500 text-slate-950 shadow-md' : 'text-emerald-100 hover:bg-emerald-900/70' }}">
                                    <i data-lucide="qr-code" class="w-4 h-4"></i>
                                    <span>Scan QR</span>
                                </a>
                            </div>

                            <!-- Info User & Logout Desktop -->
                            <div class="hidden md:flex items-center gap-3 pl-4 border-l border-emerald-800/80">
                                <div class="text-right">
                                    <p class="text-xs font-bold text-white leading-tight">{{ Auth::user()->name }}</p>
                                    <p class="text-[10px] text-emerald-300 uppercase font-semibold">{{ Auth::user()->role ?? 'Member' }}</p>
                                </div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" title="Keluar" class="p-2 bg-rose-500/20 hover:bg-rose-600 text-rose-200 hover:text-white rounded-xl border border-rose-500/30 transition">
                                        <i data-lucide="log-out" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            </div>

                            <!-- Tombol Cepat Mobile (Dashboard + Hamburger) -->
                            <div class="flex items-center gap-2 md:hidden">
                                <a href="{{ route('dashboard') }}" class="bg-emerald-500 text-slate-950 px-3 py-1.5 rounded-xl text-xs font-extrabold flex items-center gap-1">
                                    <i data-lucide="layout-dashboard" class="w-3.5 h-3.5"></i>
                                    <span>Dashboard</span>
                                </a>
                                <button type="button" onclick="document.getElementById('mobile-nav-menu').classList.toggle('hidden')" class="p-2 rounded-xl bg-emerald-900/80 text-emerald-200 hover:text-white border border-emerald-700/50">
                                    <i data-lucide="menu" class="w-5 h-5"></i>
                                </button>
                            </div>
                        @endauth
                    </div>
                </div>

                <!-- Dropdown Menu Mobile -->
                @auth
                    <div id="mobile-nav-menu" class="hidden md:hidden bg-emerald-900/95 border-t border-emerald-800 px-4 pt-3 pb-4 space-y-2">
                        <a href="{{ route('dashboard') }}" class="flex items-center gap-2 px-3 py-2 rounded-xl text-xs font-bold text-white hover:bg-emerald-800">
                            <i data-lucide="layout-dashboard" class="w-4 h-4 text-emerald-300"></i> Dashboard
                        </a>
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('admin.reports.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-xl text-xs font-bold text-white hover:bg-emerald-800">
                                <i data-lucide="file-bar-chart-2" class="w-4 h-4 text-emerald-300"></i> Laporan Transaksi
                            </a>
                        @else
                            <a href="{{ route('books.index') }}" class="flex items-center gap-2 px-3 py-2 rounded-xl text-xs font-bold text-white hover:bg-emerald-800">
                                <i data-lucide="library" class="w-4 h-4 text-emerald-300"></i> Katalog Buku
                            </a>
                        @endif
                        <a href="{{ route('scan') }}" class="flex items-center gap-2 px-3 py-2 rounded-xl text-xs font-bold text-white hover:bg-emerald-800">
                            <i data-lucide="qr-code" class="w-4 h-4 text-emerald-300"></i> Scan Barcode
                        </a>
                        <div class="pt-2 border-t border-emerald-800 flex items-center justify-between px-3">
                            <span class="text-xs text-emerald-200 font-semibold">{{ Auth::user()->name }}</span>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="text-xs font-bold text-rose-300 hover:text-rose-200 flex items-center gap-1">
                                    <i data-lucide="log-out" class="w-3.5 h-3.5"></i> Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                @endauth
            </nav>

            <!-- Header Sub-Halaman (Jika Halaman Memakai x-slot="header") -->
            @if (isset($header))
                <header class="bg-emerald-800 shadow-sm pt-4 pb-3 px-4 sm:px-6 print:hidden">
                    <div class="max-w-7xl mx-auto">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>

        <!-- Initialize Lucide Icons -->
        <script>
            lucide.createIcons();
        </script>
    </body>
</html>