<x-app-layout>
    <!-- Background Gambar Perpustakaan Transparan Kelihatan -->
    <div class="fixed inset-0 pointer-events-none z-0">
        <div class="absolute inset-0 bg-cover bg-center opacity-35 mix-blend-multiply" 
             style="background-image: url('https://images.unsplash.com/photo-1521587760476-6c12a4b040da?q=80&w=1600&auto=format&fit=crop');">
        </div>
        <div class="absolute inset-0 bg-gradient-to-b from-slate-100/40 via-slate-50/60 to-slate-100/80"></div>
    </div>

    <!-- Header Admin dengan Background Emerald Transparan/Glassmorphic -->
    <x-slot name="header">
        <div class="relative z-10 bg-gradient-to-r from-emerald-950/90 via-emerald-900/90 to-slate-900/90 backdrop-blur-md rounded-3xl p-6 sm:p-8 shadow-xl border border-emerald-700/30">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                
                <!-- Judul & Status Perpustakaan -->
                <div class="flex items-center gap-4">
                    <div class="p-3.5 bg-white/10 backdrop-blur-md rounded-2xl text-emerald-300 border border-white/10 shadow-inner">
                        <i data-lucide="library" class="w-8 h-8"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="bg-emerald-500/20 text-emerald-300 text-[10px] font-black px-2.5 py-0.5 rounded-full border border-emerald-400/30 uppercase tracking-widest">
                                System Admin
                            </span>
                        </div>
                        <h2 class="font-black text-white text-xl sm:text-2xl tracking-wide uppercase">
                            MANAJEMEN PERPUSTAKAAN
                        </h2>
                        <p class="text-emerald-100/80 text-xs font-medium mt-0.5">Kelola inventaris koleksi buku, stok fisik, dan file literasi digital.</p>
                    </div>
                </div>

                <!-- Tombol Aksi Samping (Laporan, Tambah Buku & Keluar) -->
                <div class="flex items-center gap-3 shrink-0">
                    <!-- Tombol Laporan Transaksi (BARU) -->
                    <a href="{{ route('admin.reports.index') }}" 
                       class="bg-emerald-600/80 hover:bg-emerald-600 text-white px-4 py-2.5 rounded-2xl text-xs font-bold transition-all duration-200 shadow-md flex items-center gap-2 active:scale-95 border border-emerald-500/30">
                        <i data-lucide="file-text" class="w-4 h-4"></i>
                        <span>Laporan Transaksi</span>
                    </a>

                    <a href="{{ route('admin.books.create') }}" 
                       class="bg-emerald-400 hover:bg-emerald-300 text-slate-950 px-5 py-2.5 rounded-2xl text-xs font-extrabold transition-all duration-200 shadow-lg shadow-emerald-500/20 flex items-center gap-2 active:scale-95">
                        <i data-lucide="plus-circle" class="w-4 h-4 text-slate-950"></i>
                        <span>Tambah Buku Baru</span>
                    </a>
                    
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" 
                                class="bg-rose-600/90 hover:bg-rose-600 text-white px-4 py-2.5 rounded-2xl text-xs font-bold transition-all duration-200 shadow-md flex items-center gap-2 active:scale-95 border border-rose-500/30">
                            <i data-lucide="log-out" class="w-4 h-4"></i>
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </x-slot>

    <!-- Konten Utama Dashboard -->
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 py-8 pb-24">
        
        <!-- Notifikasi Pesan -->
        @if(session('success'))
            <div class="mb-6 bg-emerald-50/90 backdrop-blur-sm border-l-4 border-emerald-500 text-emerald-900 p-4 rounded-2xl text-xs font-bold shadow-sm flex items-center gap-3">
                <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-600 shrink-0"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif
        @if(session('error'))
            <div class="mb-6 bg-rose-50/90 backdrop-blur-sm border-l-4 border-rose-500 text-rose-900 p-4 rounded-2xl text-xs font-bold shadow-sm flex items-center gap-3">
                <i data-lucide="alert-circle" class="w-5 h-5 text-rose-600 shrink-0"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <!-- Kartu Statistik Ringkasan -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8">
            
            <!-- Card Total Judul -->
            <div class="bg-white/85 backdrop-blur-md rounded-3xl p-6 shadow-sm border border-slate-200/80 hover:shadow-md hover:bg-white/95 transition-all duration-200 group">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-[11px] font-extrabold text-slate-500 uppercase tracking-wider mb-1">Total Judul Buku</p>
                        <h3 class="text-2xl font-black text-slate-900">{{ $totalBooks ?? 0 }} <span class="text-xs font-semibold text-slate-400">Judul</span></h3>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-emerald-100/80 text-emerald-700 flex items-center justify-center shadow-inner group-hover:scale-110 transition duration-300">
                        <i data-lucide="book-open" class="w-6 h-6"></i>
                    </div>
                </div>
            </div>

            <!-- Card Total Stok Fisik -->
            <div class="bg-white/85 backdrop-blur-md rounded-3xl p-6 shadow-sm border border-slate-200/80 hover:shadow-md hover:bg-white/95 transition-all duration-200 group">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-[11px] font-extrabold text-slate-500 uppercase tracking-wider mb-1">Total Stok Fisik</p>
                        <h3 class="text-2xl font-black text-slate-900">{{ $totalStock ?? 0 }} <span class="text-xs font-semibold text-slate-400">Eksemplar</span></h3>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-amber-100/80 text-amber-700 flex items-center justify-center shadow-inner group-hover:scale-110 transition duration-300">
                        <i data-lucide="archive" class="w-6 h-6"></i>
                    </div>
                </div>
            </div>

            <!-- Card Kategori Aktif -->
            <div class="bg-white/85 backdrop-blur-md rounded-3xl p-6 shadow-sm border border-slate-200/80 hover:shadow-md hover:bg-white/95 transition-all duration-200 group">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-[11px] font-extrabold text-slate-500 uppercase tracking-wider mb-1">Kategori Aktif</p>
                        <h3 class="text-2xl font-black text-slate-900">{{ $totalCategories ?? 0 }} <span class="text-xs font-semibold text-slate-400">Kategori</span></h3>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-indigo-100/80 text-indigo-700 flex items-center justify-center shadow-inner group-hover:scale-110 transition duration-300">
                        <i data-lucide="layers" class="w-6 h-6"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel Koleksi Buku Perpustakaan -->
        <div class="bg-white/85 backdrop-blur-md rounded-3xl shadow-sm border border-slate-200/80 overflow-hidden">
            <!-- Header Tabel -->
            <div class="p-6 border-b border-slate-200/60 bg-slate-100/70 backdrop-blur-xs flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div>
                    <h3 class="font-extrabold text-slate-900 text-sm uppercase tracking-wider flex items-center gap-2">
                        <i data-lucide="book-marked" class="w-4 h-4 text-emerald-700"></i> Daftar Koleksi Buku Perpustakaan
                    </h3>
                    <p class="text-[11px] text-slate-500 font-medium mt-0.5">Kelola stok, berkas PDF, serta informasi buku.</p>
                </div>
                
                <div class="flex items-center gap-2 w-full sm:w-auto">
                    <span class="text-[11px] font-bold text-emerald-900 bg-emerald-100/80 px-3 py-1.5 rounded-xl border border-emerald-200">
                        Total {{ $books->total() }} Data Terdata
                    </span>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-200/50 text-slate-600 font-extrabold uppercase tracking-wider text-[10px] border-b border-slate-200/60">
                            <th class="p-4 pl-6">Cover & Status</th>
                            <th class="p-4">Informasi Buku</th>
                            <th class="p-4">Penulis</th>
                            <th class="p-4">Kategori</th>
                            <th class="p-4 text-center">Kelola Stok</th>
                            <th class="p-4 text-center pr-6">Aksi Admin</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/60">
                        @forelse($books as $book)
                            <tr class="hover:bg-emerald-50/40 transition group">
                                <td class="p-4 pl-6">
                                    <div class="relative w-12 h-16 rounded-xl overflow-hidden shadow-sm bg-slate-100 border border-slate-300 group-hover:shadow-md transition">
                                        <img src="{{ $book->cover_url }}" 
                                             onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1544947950-fa07a98d237f?q=80&w=500&auto=format&fit=crop';" 
                                             alt="Cover" 
                                             class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                        
                                        @if($book->file_pdf)
                                            <span class="absolute bottom-0 inset-x-0 bg-emerald-600/90 backdrop-blur-xs text-white text-[8px] font-extrabold py-0.5 text-center uppercase tracking-tighter" title="PDF Terunggah">
                                                PDF
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td class="p-4">
                                    <span class="font-extrabold text-slate-900 text-sm block mb-0.5 group-hover:text-emerald-700 transition">{{ $book->title }}</span>
                                    <span class="text-[10px] text-slate-500 font-mono">Slug: {{ Str::limit($book->slug, 28) }}</span>
                                </td>
                                <td class="p-4 font-bold text-slate-700">{{ $book->author }}</td>
                                <td class="p-4">
                                    <span class="bg-emerald-100/90 text-emerald-900 px-3 py-1 rounded-xl font-extrabold text-[10px] border border-emerald-300/60 shadow-2xs inline-block">
                                        {{ $book->category->name ?? 'Umum' }}
                                    </span>
                                </td>
                                <!-- Manajemen Stok Cepat -->
                                <td class="p-4 text-center">
                                    <div class="inline-flex items-center gap-2 bg-slate-200/70 p-1.5 rounded-2xl border border-slate-300/80 shadow-inner">
                                        <form action="{{ route('admin.books.decrement', $book->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="w-7 h-7 bg-white hover:bg-rose-50 text-rose-600 rounded-xl font-black shadow-xs flex items-center justify-center transition active:scale-95 border border-slate-300/80" title="Kurangi Stok">
                                                -
                                            </button>
                                        </form>
                                        
                                        <span class="font-mono font-black text-slate-900 text-sm w-7 text-center">{{ $book->stock ?? 0 }}</span>
                                        
                                        <form action="{{ route('admin.books.increment', $book->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="w-7 h-7 bg-white hover:bg-emerald-50 text-emerald-600 rounded-xl font-black shadow-xs flex items-center justify-center transition active:scale-95 border border-slate-300/80" title="Tambah Stok">
                                                +
                                            </button>
                                        </form>
                                    </div>
                                </td>
                                <td class="p-4 text-center pr-6">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('admin.books.edit', $book->id) }}" class="bg-amber-100/80 hover:bg-amber-200/90 text-amber-900 px-3 py-2 rounded-xl font-extrabold transition flex items-center gap-1.5 border border-amber-300/60 shadow-2xs">
                                            <i data-lucide="edit-3" class="w-3.5 h-3.5"></i> Edit
                                        </a>
                                        <form action="{{ route('admin.books.destroy', $book->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus buku ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="bg-rose-100/80 hover:bg-rose-200/90 text-rose-900 px-3 py-2 rounded-xl font-extrabold transition flex items-center gap-1.5 border border-rose-300/60 shadow-2xs">
                                                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-12 text-center text-slate-500">
                                    <div class="flex flex-col items-center justify-center gap-2">
                                        <i data-lucide="folder-open" class="w-10 h-10 text-slate-400"></i>
                                        <p class="text-xs font-semibold">Belum ada data koleksi buku di perpustakaan.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination Footer -->
            @if($books->hasPages())
                <div class="p-4 border-t border-slate-200/60 bg-slate-100/60">
                    {{ $books->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>