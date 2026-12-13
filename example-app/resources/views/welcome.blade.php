<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Library - Kelompok 5</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts (Caveat & Plus Jakarta Sans) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@600;700&family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <!-- Alpine.js untuk Carousel/Slider -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-handwriting { font-family: 'Caveat', cursive; }
    </style>
</head>
<body class="bg-gradient-to-b from-sky-100 via-blue-50 to-white min-h-screen text-gray-800 antialiased">

    <!-- 1. NAVBAR HEADER -->
    <header class="sticky top-0 z-50 bg-sky-100/80 backdrop-blur-md border-b border-sky-200/50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
            
            <!-- Logo & Fitur Admin Login Terintegrasi di Atas Kiri -->
            <div class="flex items-center gap-4">
                <div class="flex items-center gap-3">
                    <div class="bg-blue-600 text-white p-2.5 rounded-xl shadow-md">
                        <i data-lucide="book-open" class="w-6 h-6"></i>
                    </div>
                    <span class="text-2xl font-extrabold text-blue-900 tracking-tight">KELOMPOK 5</span>
                </div>

                <!-- Tombol Khusus Admin Login -->
                <a href="{{ route('login') }}" class="flex items-center gap-1.5 text-xs font-bold text-slate-700 bg-white border border-slate-200 px-3 py-2 rounded-xl hover:bg-emerald-50 hover:text-emerald-700 hover:border-emerald-300 transition shadow-sm">
                    <i data-lucide="shield-check" class="w-4 h-4 text-emerald-600"></i>
                    <span>Admin Login</span>
                </a>
            </div>

            <!-- Navigation Links -->
            <nav class="hidden md:flex items-center bg-white/80 backdrop-blur-md px-6 py-2 rounded-full shadow-sm border border-white">
                <a href="#home" class="px-5 py-2 rounded-full bg-blue-300 text-blue-950 font-bold text-sm">HOME</a>
                <a href="#tentang" class="px-5 py-2 text-gray-600 font-semibold text-sm hover:text-blue-600 transition">ABOUT</a>
                <a href="#fitur" class="px-5 py-2 text-gray-600 font-semibold text-sm hover:text-blue-600 transition">SERVICE</a>
                <a href="#galeri" class="px-5 py-2 text-gray-600 font-semibold text-sm hover:text-blue-600 transition">GALERI</a>
            </nav>

            <!-- Right Actions (Khusus User) -->
            <div class="flex items-center gap-3">
                <a href="{{ route('books.index') }}" class="p-2 hover:bg-white/60 rounded-full transition" title="Katalog & Cari Buku">
                    <i data-lucide="search" class="w-6 h-6 text-gray-700"></i>
                </a>
                <a href="{{ route('login') }}" class="p-2 hover:bg-white/60 rounded-full transition" title="Login User">
                    <i data-lucide="user" class="w-6 h-6 text-gray-700"></i>
                </a>
            </div>
        </div>
    </header>

    <!-- 2. HERO SECTION UTAMA -->
    <section id="home" class="max-w-7xl mx-auto px-6 pt-8 pb-16 min-h-[calc(100vh-80px)] flex flex-col md:flex-row items-center justify-between gap-12">
        
        <!-- Left Side: Visual Frame -->
        <div class="w-full md:w-1/2 flex justify-center">
            <div class="relative w-full max-w-lg bg-white p-4 rounded-3xl shadow-2xl border-4 border-white transform hover:scale-[1.01] transition duration-300">
                <img src="https://images.unsplash.com/photo-1521587760476-6c12a4b040da?q=80&w=1000&auto=format&fit=crop" 
                     alt="Interior Perpustakaan Modern" 
                     class="w-full h-[380px] md:h-[420px] rounded-2xl object-cover shadow-inner">
                
                <div class="absolute bottom-8 left-8 bg-black/60 backdrop-blur-md text-white px-4 py-2 rounded-xl text-xs font-semibold flex items-center gap-2">
                    <i data-lucide="map-pin" class="w-4 h-4 text-amber-400"></i>
                    <span>Ruang Baca Utama</span>
                </div>
            </div>
        </div>

        <!-- Right Side: Content Text -->
        <div class="w-full md:w-1/2 space-y-5 text-center md:text-left">
            <div class="inline-block relative">
                <span class="font-handwriting text-3xl md:text-4xl text-gray-800 -rotate-2 inline-block">
                    Banyak Buku,<br class="hidden md:inline"> Lebih Banyak Ilmu
                </span>
                <span class="absolute -top-3 -right-6 text-amber-400 text-2xl">✨</span>
            </div>

            <div class="space-y-1">
                <h1 class="text-5xl md:text-7xl font-black text-blue-950 tracking-tight leading-none">
                    ONLINE
                </h1>
                <h1 class="text-5xl md:text-7xl font-black text-blue-600 tracking-tight leading-none">
                    LIBRARY
                </h1>
            </div>

            <!-- Tombol KATALOG Khusus User -->
            <div class="pt-1">
                <a href="{{ route('books.index') }}" class="inline-block bg-emerald-500 hover:bg-emerald-600 text-white font-extrabold text-lg px-6 py-2 rounded-full tracking-wider shadow-md uppercase transition transform hover:scale-105">
                    KATALOG 📚
                </a>
            </div>

            <!-- Tombol Start Ordering Khusus User -->
            <div class="pt-4 flex flex-col sm:flex-row items-center gap-4 justify-center md:justify-start">
                <a href="{{ route('books.index') }}" class="inline-flex items-center gap-3 bg-amber-400 hover:bg-amber-500 text-gray-900 font-extrabold px-8 py-4 rounded-full text-lg shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition duration-200 border-2 border-amber-300">
                    <i data-lucide="book-open" class="w-6 h-6"></i>
                    <span>Start ordering</span>
                    <i data-lucide="arrow-right" class="w-6 h-6"></i>
                </a>
                <a href="#tentang" class="text-blue-900 font-bold px-6 py-3 hover:underline">
                    Pelajari Selengkapnya ↓
                </a>
            </div>
        </div>
    </section>

    <!-- 3. BAGIAN BAWAH: MENGENAL ONLINE LIBRARY -->
    <section id="tentang" class="py-16 md:py-20 bg-white border-t border-sky-100">
        <div class="max-w-6xl mx-auto px-6">
            
            <div class="text-center mb-12">
                <span class="text-xs font-bold uppercase tracking-widest text-blue-600 bg-blue-100 px-3 py-1 rounded-full">
                    • TENTANG KAMI
                </span>
                <h2 class="text-3xl md:text-5xl font-extrabold text-slate-900 mt-3">
                    Mengenal <span class="text-blue-600">OnlineLibrary</span>
                </h2>
                <p class="text-slate-500 text-sm md:text-base mt-2 max-w-xl mx-auto">
                    Platform booking & peminjaman buku perpustakaan online yang modern, cepat, dan terpercaya.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-5 relative">
                    <div class="relative rounded-3xl overflow-hidden shadow-2xl border-4 border-white">
                        <img src="https://images.unsplash.com/photo-1521587760476-6c12a4b040da?q=80&w=1000&auto=format&fit=crop" 
                             alt="Interior Perpustakaan" 
                             class="w-full h-[350px] object-cover">
                    </div>
                    <div class="absolute -bottom-6 -right-4 bg-blue-600 text-white p-5 rounded-2xl shadow-xl text-center border-4 border-white">
                        <span class="block text-2xl font-black leading-none">2026</span>
                        <span class="text-[10px] font-semibold tracking-wider uppercase opacity-90">Tahun Berdiri</span>
                    </div>
                </div>

                <div class="lg:col-span-7 space-y-4">
                    <div class="flex items-center gap-2 text-blue-600 font-bold">
                        <i data-lucide="book-open" class="w-5 h-5"></i>
                        <span class="text-lg">OnlineLibrary</span>
                    </div>
                    
                    <p class="text-slate-600 text-sm md:text-base leading-relaxed">
                        <strong>OnlineLibrary</strong> adalah platform berbasis web yang dirancang untuk memudahkan masyarakat dan mahasiswa dalam melakukan peminjaman buku secara online.
                    </p>
                    
                    <p class="text-slate-600 text-sm md:text-base leading-relaxed">
                        Website ini dikembangkan oleh <strong>Kelompok 5</strong> sebagai solusi digital untuk mengatasi kendala proses peminjaman buku manual.
                    </p>
                </div>
            </div>

            <div id="fitur" class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-16 pt-8">
                <div class="bg-slate-50 p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition">
                    <div class="w-10 h-10 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center mb-4">
                        <i data-lucide="eye" class="w-5 h-5"></i>
                    </div>
                    <h3 class="font-bold text-slate-900 text-base mb-2">a. Visi</h3>
                    <p class="text-slate-500 text-xs leading-relaxed">
                        Menjadi platform perpustakaan digital terkemuka yang memberikan kemudahan dan kenyamanan akses literasi bagi pengguna.
                    </p>
                </div>

                <div class="bg-slate-50 p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition">
                    <div class="w-10 h-10 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center mb-4">
                        <i data-lucide="target" class="w-5 h-5"></i>
                    </div>
                    <h3 class="font-bold text-slate-900 text-base mb-2">b. Misi</h3>
                    <p class="text-slate-500 text-xs leading-relaxed">
                        Menyediakan layanan peminjaman buku yang cepat, transparan, dan terintegrasi dengan sistem validasi digital.
                    </p>
                </div>

                <div class="bg-slate-50 p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition">
                    <div class="w-10 h-10 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center mb-4">
                        <i data-lucide="thumbs-up" class="w-5 h-5"></i>
                    </div>
                    <h3 class="font-bold text-slate-900 text-base mb-2">c. Komitmen Layanan</h3>
                    <p class="text-slate-500 text-xs leading-relaxed">
                        Memberikan pengalaman terbaik bagi pengguna melalui antarmuka yang intuitif dan responsif.
                    </p>
                </div>

                <div class="bg-slate-50 p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition">
                    <div class="w-10 h-10 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center mb-4">
                        <i data-lucide="shield-check" class="w-5 h-5"></i>
                    </div>
                    <h3 class="font-bold text-slate-900 text-base mb-2">d. Keamanan Data</h3>
                    <p class="text-slate-500 text-xs leading-relaxed">
                        Menjamin keamanan data pengguna dengan sistem enkripsi dan perlindungan privasi yang ketat.
                    </p>
                </div>
            </div>

        </div>
    </section>

    <!-- 4. GALERI SLIDER / CAROUSEL -->
    <section id="galeri" class="py-16 bg-slate-50 border-t border-slate-200/60">
        <div class="max-w-6xl mx-auto px-6">
            <div class="mb-8">
                <h2 class="text-2xl md:text-3xl font-extrabold text-slate-900">D. Galeri</h2>
                <p class="text-slate-500 text-sm mt-1">
                    Galeri menggunakan tampilan slider/carousel sehingga terlihat interaktif dan modern.
                </p>
            </div>

            <div x-data="{ 
                activeSlide: 0, 
                slides: [
                    { title: 'a. Ruang Baca Utama', desc: 'Suasana membaca yang nyaman dengan fasilitas pencahayaan LED ergonomis.', img: 'https://images.unsplash.com/photo-1568667256549-094345857637?q=80&w=1000&auto=format&fit=crop' },
                    { title: 'b. Pencahayaan LED', desc: 'Lampu hemat energi yang dirancang khusus menjaga kenyamanan mata.', img: 'https://images.unsplash.com/photo-1507842217343-583bb7270b66?q=80&w=1000&auto=format&fit=crop' },
                    { title: 'c. Rak Koleksi Terstruktur', desc: 'Pengelompokan buku rapi memudahkan pencarian fisik dan QR Scanning.', img: 'https://images.unsplash.com/photo-1481627834876-b7833e8f5570?q=80&w=1000&auto=format&fit=crop' }
                ] 
            }" class="relative bg-slate-900 rounded-3xl overflow-hidden shadow-xl text-white">
                
                <template x-for="(slide, index) in slides" :key="index">
                    <div x-show="activeSlide === index" 
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         class="relative h-[350px] md:h-[420px] w-full">
                        <img :src="slide.img" :alt="slide.title" class="w-full h-full object-cover opacity-60">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/20 to-transparent flex flex-col justify-end p-8">
                            <h3 class="text-xl md:text-2xl font-bold text-white" x-text="slide.title"></h3>
                            <p class="text-slate-300 text-xs md:text-sm mt-1 max-w-lg" x-text="slide.desc"></p>
                        </div>
                    </div>
                </template>

                <button @click="activeSlide = activeSlide === 0 ? slides.length - 1 : activeSlide - 1" 
                        class="absolute left-4 top-1/2 -translate-y-1/2 bg-white/20 hover:bg-white/40 backdrop-blur-md text-white p-3 rounded-full transition">
                    <i data-lucide="chevron-left" class="w-6 h-6"></i>
                </button>
                <button @click="activeSlide = activeSlide === slides.length - 1 ? 0 : activeSlide + 1" 
                        class="absolute right-4 top-1/2 -translate-y-1/2 bg-white/20 hover:bg-white/40 backdrop-blur-md text-white p-3 rounded-full transition">
                    <i data-lucide="chevron-right" class="w-6 h-6"></i>
                </button>

                <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-2">
                    <template x-for="(slide, index) in slides" :key="index">
                        <button @click="activeSlide = index" 
                                :class="activeSlide === index ? 'bg-blue-500 w-8' : 'bg-white/50 w-2.5'" 
                                class="h-2.5 rounded-full transition-all duration-300"></button>
                    </template>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="bg-blue-950 text-white py-10 border-t border-blue-900">
        <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row items-center justify-between gap-6 text-center md:text-left">
            <div>
                <h3 class="text-xl font-bold tracking-wide">ONLINE LIBRARY - KELOMPOK 5</h3>
                <p class="text-xs text-blue-200 mt-1">Sistem Informasi Perpustakaan Berbasis Laravel & Docker.</p>
            </div>
            <p class="font-handwriting text-2xl text-amber-300">
                ✈ Membaca hari ini, membangun masa depan ✏️
            </p>
        </div>
    </footer>

    <!-- Init Icons -->
    <script>
        lucide.createIcons();
    </script>
</body>
</html>