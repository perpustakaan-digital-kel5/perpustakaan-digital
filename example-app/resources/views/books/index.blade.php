<x-app-layout>
    <!-- Background Gambar Perpustakaan Transparan (Dari Desain Kamu) -->
    <div class="fixed inset-0 pointer-events-none z-0">
        <div class="absolute inset-0 bg-cover bg-center opacity-35 mix-blend-multiply" 
             style="background-image: url('https://images.unsplash.com/photo-1521587760476-6c12a4b040da?q=80&w=1600&auto=format&fit=crop');">
        </div>
        <div class="absolute inset-0 bg-gradient-to-b from-slate-100/40 via-slate-50/60 to-slate-100/80"></div>
    </div>

    @php
        $activeCategory = strtolower($selectedCategory ?? request('category') ?? 'semua');
        $kategoriList = [
            'Sains'  => [
                'icon' => 'flask-conical',
                'badgeClass' => 'bg-emerald-100 text-emerald-700',
                'desc' => 'Ilmu pengetahuan, teknologi, matematika & riset',
            ],
            'Fiksi'  => [
                'icon' => 'book-open',
                'badgeClass' => 'bg-sky-100 text-sky-700',
                'desc' => 'Novel, cerpen, sastra & karya imajinatif',
            ],
            'Horror' => [
                'icon' => 'ghost',
                'badgeClass' => 'bg-rose-100 text-rose-700',
                'desc' => 'Cerita misteri, supranatural & ketegangan',
            ],
            'Bahasa' => [
                'icon' => 'languages',
                'badgeClass' => 'bg-amber-100 text-amber-700',
                'desc' => 'Kamus, tata bahasa & pembelajaran bahasa',
            ],
        ];
    @endphp

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 pb-28 space-y-8">

        <!-- 1. HERO BANNER & KOLOM PENCARIAN -->
        <div class="rounded-3xl bg-gradient-to-r from-[#063729] via-[#094735] to-[#0e5c45] p-6 sm:p-8 text-white shadow-lg">
            <div class="flex flex-col gap-5">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-lg sm:text-xl font-black tracking-wide uppercase">
                            PERPUSTAKAAN SIMPATI STAR
                        </h1>
                        <p class="text-xs text-emerald-100/80 mt-0.5">
                            Temukan dan pinjam koleksi buku berdasarkan kategori pilihanmu.
                        </p>
                    </div>
                    <span class="hidden sm:inline-flex items-center gap-1.5 bg-white/10 border border-white/15 px-3.5 py-1.5 rounded-full text-xs font-bold text-emerald-200">
                        <i data-lucide="library" class="w-4 h-4"></i>
                        {{ $books->count() }} Koleksi Buku
                    </span>
                </div>

                <!-- Form Pencarian -->
                <form action="{{ route('books.index') }}" method="GET" class="max-w-xl mx-auto w-full">
                    @if($activeCategory !== 'semua')
                        <input type="hidden" name="category" value="{{ $selectedCategory }}">
                    @endif
                    <div class="relative flex items-center">
                        <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-4"></i>
                        <input type="text"
                               name="search"
                               value="{{ $search ?? '' }}"
                               placeholder="Cari Judul, Penulis, atau Kata Kunci..."
                               class="w-full pl-11 pr-24 py-3 rounded-full bg-white text-slate-800 placeholder-slate-400 text-xs sm:text-sm font-medium border-0 focus:ring-2 focus:ring-emerald-400 shadow-sm">
                        @if(!empty($search))
                            <a href="{{ route('books.index', $activeCategory !== 'semua' ? ['category' => $selectedCategory] : []) }}"
                               class="absolute right-3 bg-slate-100 hover:bg-slate-200 text-slate-600 text-[11px] font-bold px-3 py-1 rounded-full transition">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        <!-- 2. TOMBOL FILTER KATEGORI -->
        <div>
            <div class="flex items-center justify-between mb-3.5">
                <h2 class="text-base font-black text-slate-800">Kategori</h2>
                <a href="{{ route('books.index') }}" class="text-[11px] font-extrabold text-emerald-700 hover:text-emerald-800 uppercase tracking-wider">
                    FILTER ALL
                </a>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <!-- Tombol SEMUA -->
                <a href="{{ route('books.index', !empty($search) ? ['search' => $search] : []) }}"
                   class="px-5 py-2 rounded-full text-xs font-extrabold uppercase tracking-wider transition shadow-2xs {{ $activeCategory === 'semua' ? 'bg-[#094735] text-white' : 'bg-white/90 text-slate-600 border border-slate-200 hover:border-emerald-500 hover:text-emerald-700' }}">
                    SEMUA
                </a>

                <!-- Tombol SAINS, FIKSI, HORROR, BAHASA -->
                @foreach(['Sains', 'Fiksi', 'Horror', 'Bahasa'] as $kat)
                    @php
                        $isActive = $activeCategory === strtolower($kat);
                        $queryParams = array_filter([
                            'category' => strtolower($kat),
                            'search' => $search ?? null,
                        ]);
                    @endphp
                    <a href="{{ route('books.index', $queryParams) }}"
                       class="px-5 py-2 rounded-full text-xs font-extrabold uppercase tracking-wider transition shadow-2xs {{ $isActive ? 'bg-[#094735] text-white' : 'bg-white/90 text-slate-600 border border-slate-200 hover:border-emerald-500 hover:text-emerald-700' }}">
                        {{ strtoupper($kat) }}
                    </a>
                @endforeach
            </div>
        </div>

        <!-- 3. RAK BUKU TERPISAH PER KATEGORI -->
        @foreach($kategoriList as $namaKategori => $meta)
            @if($activeCategory === 'semua' || $activeCategory === strtolower($namaKategori))
                @php
                    $items = $groupedBooks[$namaKategori] ?? collect();
                @endphp

                <section class="space-y-4">
                    <!-- Header Bagian Kategori -->
                    <div class="flex items-center justify-between border-b border-slate-200/80 pb-3">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-2xl {{ $meta['badgeClass'] }} flex items-center justify-center shrink-0">
                                <i data-lucide="{{ $meta['icon'] }}" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <h3 class="text-base sm:text-lg font-black text-slate-800 uppercase tracking-tight">
                                        KATEGORI {{ strtoupper($namaKategori) }}
                                    </h3>
                                    <span class="bg-slate-200/80 text-slate-700 text-[11px] font-extrabold px-2.5 py-0.5 rounded-full">
                                        {{ $items->count() }} Buku
                                    </span>
                                </div>
                                <p class="text-xs text-slate-500">{{ $meta['desc'] }}</p>
                            </div>
                        </div>

                        @if($activeCategory === 'semua' && $items->count() > 0)
                            <a href="{{ route('books.index', ['category' => strtolower($namaKategori)]) }}"
                               class="text-xs font-extrabold text-emerald-700 hover:text-emerald-800 flex items-center gap-1 shrink-0">
                                <span>Lihat Semua</span>
                                <i data-lucide="chevron-right" class="w-4 h-4"></i>
                            </a>
                        @endif
                    </div>

                    <!-- Grid Kartu Buku -->
                    @if($items->count() > 0)
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4 sm:gap-5">
                            @foreach($items as $book)
                                <div class="group bg-white/95 backdrop-blur-xs rounded-2xl p-3 shadow-xs border border-slate-100 hover:shadow-md hover:border-emerald-200 transition flex flex-col">
                                    <a href="{{ route('books.show', $book->slug ?? $book->id) }}" class="relative aspect-[3/4] rounded-xl overflow-hidden bg-slate-100 block">
                                        <img src="{{ $book->cover_url }}"
                                             alt="{{ $book->title }}"
                                             class="w-full h-full object-cover group-hover:scale-105 transition duration-300">

                                        <!-- Badge Kategori -->
                                        <span class="absolute top-2.5 left-2.5 bg-slate-900/75 backdrop-blur-xs text-white text-[10px] font-bold px-2.5 py-0.5 rounded-lg">
                                            {{ $namaKategori }}
                                        </span>

                                        <!-- Badge Stok -->
                                        <span class="absolute bottom-2.5 right-2.5 text-[10px] font-extrabold px-2 py-0.5 rounded-lg {{ $book->stock > 0 ? 'bg-emerald-500/90 text-white' : 'bg-rose-500/90 text-white' }}">
                                            {{ $book->stock > 0 ? 'Stok: ' . $book->stock : 'Habis' }}
                                        </span>
                                    </a>

                                    <div class="mt-3 flex-1 flex flex-col justify-between">
                                        <div>
                                            <h4 class="font-bold text-slate-800 text-xs sm:text-sm line-clamp-1 group-hover:text-emerald-700 transition">
                                                {{ $book->title }}
                                            </h4>
                                            <p class="text-[11px] text-slate-400 truncate mt-0.5">
                                                {{ $book->author ?? 'Penulis tidak diketahui' }}
                                            </p>
                                        </div>

                                        <!-- Tombol Opsi: Lihat Buku & Order Buku -->
                                        <div class="flex items-center gap-1.5 pt-3">
                                            <a href="{{ route('books.show', $book->slug ?? $book->id) }}"
                                               class="flex-1 text-center py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-bold transition">
                                                Lihat
                                            </a>
                                            @if($book->stock > 0)
                                                <a href="{{ route('books.order', $book->id) }}"
                                                   class="flex-1 text-center py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-bold transition">
                                                    Order
                                                </a>
                                            @else
                                                <span class="flex-1 text-center py-1.5 rounded-xl bg-slate-200 text-slate-400 text-[11px] font-bold cursor-not-allowed">
                                                    Habis
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="bg-white/90 backdrop-blur-xs rounded-2xl border border-dashed border-slate-200 p-6 text-center">
                            <p class="text-xs font-semibold text-slate-400">
                                Belum ada buku pada kategori <span class="font-bold text-slate-600">{{ $namaKategori }}</span>.
                            </p>
                        </div>
                    @endif
                </section>
            @endif
        @endforeach

    </div>

    <!-- Bottom Navigation Bar -->
    <nav class="fixed bottom-0 inset-x-0 bg-white/95 backdrop-blur-md border-t border-slate-200/80 z-40">
        <div class="max-w-md mx-auto flex items-center justify-around py-2.5 text-[11px] font-bold">
            <a href="{{ route('dashboard') }}" class="flex flex-col items-center gap-1 text-slate-500 hover:text-emerald-700">
                <i data-lucide="home" class="w-5 h-5"></i>
                <span>Home</span>
            </a>
            <a href="{{ route('books.index') }}" class="flex flex-col items-center gap-1 text-emerald-700">
                <i data-lucide="book-open" class="w-5 h-5"></i>
                <span>Katalog</span>
            </a>
            <a href="{{ route('scan') }}" class="flex flex-col items-center gap-1 text-slate-500 hover:text-emerald-700">
                <i data-lucide="qr-code" class="w-5 h-5"></i>
                <span>Scan</span>
            </a>
            <a href="{{ route('profile.edit') }}" class="flex flex-col items-center gap-1 text-slate-500 hover:text-emerald-700">
                <i data-lucide="user" class="w-5 h-5"></i>
                <span>Akun</span>
            </a>
        </div>
    </nav>

    <script>
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    </script>
</x-app-layout>