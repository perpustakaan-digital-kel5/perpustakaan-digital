<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-extrabold text-sm sm:text-base text-white tracking-wider uppercase">
                HASIL SCAN BARCODE & PENGEMBALIAN
            </h2>
            <a href="{{ route('scan') }}" class="bg-emerald-900/50 hover:bg-emerald-900 text-white px-3.5 py-1.5 rounded-xl text-xs font-bold transition flex items-center gap-1.5">
                <i data-lucide="qr-code" class="w-3.5 h-3.5"></i>
                <span>Scan Lagi</span>
            </a>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 pb-24 space-y-6">

        <!-- Notifikasi Sukses / Error -->
        @if(session('success'))
            <div class="bg-emerald-50 border-l-4 border-emerald-500 text-emerald-900 p-4 rounded-2xl text-xs font-bold shadow-sm flex items-center gap-3">
                <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-600 shrink-0"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif
        @if(session('error'))
            <div class="bg-rose-50 border-l-4 border-rose-500 text-rose-900 p-4 rounded-2xl text-xs font-bold shadow-sm flex items-center gap-3">
                <i data-lucide="alert-circle" class="w-5 h-5 text-rose-600 shrink-0"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <!-- Banner Status Validasi Barcode -->
        <div class="rounded-3xl bg-gradient-to-r from-[#063729] via-[#094735] to-[#0e5c45] p-6 sm:p-8 text-white shadow-lg flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-white/10 border border-white/15 flex items-center justify-center shrink-0">
                    <i data-lucide="badge-check" class="w-8 h-8 text-emerald-300"></i>
                </div>
                <div>
                    <span class="inline-block bg-emerald-500/20 border border-emerald-400/30 text-emerald-300 text-[10px] font-extrabold px-3 py-0.5 rounded-full uppercase tracking-widest mb-1">
                        VALIDASI SUKSES • DATA DITEMUKAN
                    </span>
                    <h1 class="text-lg sm:text-xl font-black tracking-wide font-mono">
                        {{ $order->order_code }}
                    </h1>
                    <p class="text-xs text-emerald-100/80 mt-0.5">
                        Spesifikasi buku dan jadwal peminjaman terverifikasi di sistem.
                    </p>
                </div>
            </div>

            <!-- Badge Status Peminjaman -->
            <div>
                @if($order->status === 'dikembalikan')
                    <span class="inline-flex items-center gap-2 bg-emerald-400 text-slate-950 text-xs font-black px-4 py-2 rounded-full shadow-sm uppercase">
                        <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                        ✓ Sudah Dikembalikan
                    </span>
                @elseif($order->late_days > 0)
                    <span class="inline-flex items-center gap-2 bg-rose-500 text-white text-xs font-black px-4 py-2 rounded-full shadow-sm uppercase">
                        <i data-lucide="alert-triangle" class="w-4 h-4"></i>
                        ! Terlambat {{ $order->late_days }} Hari
                    </span>
                @else
                    <span class="inline-flex items-center gap-2 bg-amber-400 text-slate-950 text-xs font-black px-4 py-2 rounded-full shadow-sm uppercase">
                        <i data-lucide="clock" class="w-4 h-4"></i>
                        Sedang Dipinjam
                    </span>
                @endif
            </div>
        </div>

        <!-- Grid 2 Kolom: Spesifikasi Buku & Jadwal Pinjam/Kembali -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

            <!-- KOLOM KIRI: SPESIFIKASI BUKU -->
            <div class="lg:col-span-5 bg-white rounded-3xl p-6 shadow-xs border border-slate-100 flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-2 text-xs font-black text-slate-800 uppercase tracking-wider pb-3 mb-4 border-b border-slate-100">
                        <i data-lucide="book-open" class="w-4 h-4 text-emerald-700"></i>
                        <span>Spesifikasi Buku</span>
                    </div>

                    <div class="flex gap-4">
                        <div class="w-24 sm:w-28 aspect-[3/4] rounded-2xl overflow-hidden bg-slate-100 border border-slate-200 shrink-0 shadow-xs">
                            <img src="{{ $order->book->cover_url ?? 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?q=80&w=500&auto=format&fit=crop' }}"
                                 onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1544947950-fa07a98d237f?q=80&w=500&auto=format&fit=crop';"
                                 alt="{{ $order->book->title ?? 'Cover Buku' }}"
                                 class="w-full h-full object-cover">
                        </div>

                        <div class="space-y-2 min-w-0">
                            <span class="inline-block bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-extrabold px-2.5 py-0.5 rounded-lg uppercase">
                                {{ $order->book->category->name ?? 'Umum' }}
                            </span>
                            <h2 class="text-base font-black text-slate-900 leading-snug">
                                {{ $order->book->title ?? 'Data buku tidak ditemukan' }}
                            </h2>
                            <p class="text-xs font-semibold text-slate-500">
                                Penulis: <span class="text-slate-800">{{ $order->book->author ?? '-' }}</span>
                            </p>
                            <p class="text-xs font-semibold text-slate-500">
                                Sisa Stok: <span class="font-extrabold text-emerald-700">{{ $order->book->stock ?? 0 }} Eksemplar</span>
                            </p>
                            @if(!empty($order->book->file_pdf))
                                <span class="inline-flex items-center gap-1 bg-sky-50 text-sky-700 border border-sky-200 text-[10px] font-bold px-2 py-0.5 rounded-md">
                                    <i data-lucide="file-text" class="w-3 h-3"></i> E-Book PDF Tersedia
                                </span>
                            @endif
                        </div>
                    </div>

                    @if(!empty($order->book->description))
                        <div class="mt-4 pt-4 border-t border-slate-100">
                            <p class="text-[11px] font-extrabold text-slate-400 uppercase tracking-wider mb-1">Deskripsi / Sinopsis</p>
                            <p class="text-xs text-slate-600 leading-relaxed line-clamp-5">
                                {{ $order->book->description }}
                            </p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- KOLOM KANAN: TANGGAL PINJAM, TANGGAL PENGEMBALIAN & AKSI ADMIN -->
            <div class="lg:col-span-7 bg-white rounded-3xl p-6 shadow-xs border border-slate-100 space-y-5">
                <div class="flex items-center gap-2 text-xs font-black text-slate-800 uppercase tracking-wider pb-3 border-b border-slate-100">
                    <i data-lucide="calendar-range" class="w-4 h-4 text-emerald-700"></i>
                    <span>Jadwal Peminjaman & Pengembalian</span>
                </div>

                <!-- Kotak Tanggal Pinjam & Batas Pengembalian -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="bg-slate-50 border border-slate-200/70 rounded-2xl p-4">
                        <div class="flex items-center gap-2 text-[11px] font-extrabold text-slate-400 uppercase">
                            <i data-lucide="calendar-plus" class="w-3.5 h-3.5 text-emerald-600"></i>
                            <span>Tanggal Pinjam</span>
                        </div>
                        <p class="text-sm font-black text-slate-800 mt-1.5">
                            {{ $order->created_at->format('d M Y') }}
                        </p>
                        <p class="text-[11px] text-slate-500 mt-0.5">
                            Pukul {{ $order->created_at->format('H:i') }} WIB
                        </p>
                    </div>

                    <div class="bg-amber-50/70 border border-amber-200/80 rounded-2xl p-4">
                        <div class="flex items-center gap-2 text-[11px] font-extrabold text-amber-800 uppercase">
                            <i data-lucide="calendar-check-2" class="w-3.5 h-3.5 text-amber-600"></i>
                            <span>Batas Kembali</span>
                        </div>
                        <p class="text-sm font-black text-slate-900 mt-1.5">
                            {{ $order->effective_due_date->format('d M Y') }}
                        </p>
                        <p class="text-[11px] text-amber-700 font-semibold mt-0.5">
                            Masa pinjam maksimal 7 hari
                        </p>
                    </div>
                </div>

                <!-- Tanggal Dikembalikan Aktual & Denda -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="bg-slate-50 border border-slate-200/70 rounded-2xl p-4">
                        <p class="text-[11px] font-extrabold text-slate-400 uppercase">Tanggal Dikembalikan</p>
                        @if($order->returned_at)
                            <p class="text-sm font-black text-emerald-700 mt-1">
                                {{ $order->returned_at->format('d M Y, H:i') }}
                            </p>
                        @else
                            <p class="text-xs font-bold text-slate-500 mt-1.5">
                                Belum dikembalikan
                            </p>
                        @endif
                    </div>

                    <div class="{{ $order->current_fine > 0 ? 'bg-rose-50 border-rose-200' : 'bg-slate-50 border-slate-200/70' }} border rounded-2xl p-4">
                        <p class="text-[11px] font-extrabold {{ $order->current_fine > 0 ? 'text-rose-600' : 'text-slate-400' }} uppercase">
                            Denda Keterlambatan
                        </p>
                        <p class="text-base font-black {{ $order->current_fine > 0 ? 'text-rose-600' : 'text-emerald-600' }} mt-1">
                            Rp {{ number_format($order->current_fine, 0, ',', '.') }}
                        </p>
                        <p class="text-[10px] text-slate-500 mt-0.5">
                            {{ $order->late_days > 0 ? $order->late_days . ' hari × Rp 2.000' : 'Tidak ada keterlambatan' }}
                        </p>
                    </div>
                </div>

                <!-- Data Pemesan -->
                <div class="bg-slate-50/80 rounded-2xl p-4 border border-slate-100 space-y-2 text-xs">
                    <p class="text-[11px] font-extrabold text-slate-400 uppercase tracking-wider mb-1">Data Pemesan</p>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Nama Pemesan</span>
                        <span class="font-bold text-slate-800">{{ $order->name }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Kontak (HP / Email)</span>
                        <span class="font-bold text-slate-800">{{ $order->phone }} / {{ $order->email }}</span>
                    </div>
                </div>

                <!-- Tombol Proses Pengembalian Khusus Admin -->
                @if(auth()->check() && auth()->user()->role === 'admin' && $order->status !== 'dikembalikan')
                    <form action="{{ route('admin.orders.return', $order->id) }}" method="POST"
                          onsubmit="return confirm('Konfirmasi pengembalian buku ini?{{ $order->current_fine > 0 ? ' Pastikan denda sebesar Rp ' . number_format($order->current_fine, 0, ',', '.') . ' sudah dibayarkan.' : '' }}')">
                        @csrf
                        <button type="submit" class="w-full py-3.5 bg-amber-400 hover:bg-amber-500 text-slate-950 rounded-xl font-extrabold text-xs uppercase tracking-wider transition shadow-md shadow-amber-500/20 cursor-pointer">
                            ✓ Konfirmasi Pengembalian {{ $order->current_fine > 0 ? '& Lunasi Denda' : 'Buku' }}
                        </button>
                    </form>
                @endif

                <!-- Tombol Navigasi Bawah -->
                <div class="flex flex-wrap items-center gap-3 pt-1">
                    @if(auth()->check() && auth()->user()->role === 'admin')
                        <a href="{{ route('admin.reports.index') }}" class="flex-1 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 text-center rounded-xl font-extrabold text-xs tracking-wider transition">
                            Lihat Laporan
                        </a>
                    @endif
                    <a href="{{ route('dashboard') }}" class="flex-1 py-3 bg-emerald-600 hover:bg-emerald-700 text-white text-center rounded-xl font-extrabold text-xs tracking-wider transition shadow-md shadow-emerald-600/20">
                        Kembali ke Dashboard
                    </a>
                </div>
            </div>

        </div>
    </div>

    <script>
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    </script>
</x-app-layout>