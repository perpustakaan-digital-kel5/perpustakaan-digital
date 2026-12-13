<x-app-layout>
    @php
        $pendingFines = $orders->where('status', '!=', 'dikembalikan')->sum('current_fine');
    @endphp

    <div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        <!-- Notifikasi Sukses / Error -->
        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-900 px-5 py-4 rounded-2xl text-xs font-bold shadow-xs flex items-center gap-3 print:hidden">
                <span class="w-7 h-7 rounded-xl bg-emerald-500 text-white flex items-center justify-center shrink-0">
                    <i data-lucide="check" class="w-4 h-4"></i>
                </span>
                <span>{{ session('success') }}</span>
            </div>
        @endif
        @if(session('error'))
            <div class="bg-rose-50 border border-rose-200 text-rose-900 px-5 py-4 rounded-2xl text-xs font-bold shadow-xs flex items-center gap-3 print:hidden">
                <span class="w-7 h-7 rounded-xl bg-rose-500 text-white flex items-center justify-center shrink-0">
                    <i data-lucide="alert-circle" class="w-4 h-4"></i>
                </span>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <!-- Header Khusus Tampilan Cetak Print -->
        <div class="hidden print:block mb-6 text-center border-b pb-4">
            <h1 class="text-2xl font-bold uppercase tracking-wider">Laporan Transaksi & Denda Perpustakaan</h1>
            <p class="text-sm text-gray-600">Perpustakaan Simpati Star</p>
            @if($startDate || $endDate)
                <p class="text-xs text-gray-500 mt-1">Periode: {{ $startDate ?? 'Awal' }} s/d {{ $endDate ?? 'Hari Ini' }}</p>
            @endif
        </div>

        <!-- 1. HERO BANNER HEADER (Senada dengan Dashboard) -->
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-[#063729] via-[#094735] to-[#0e5c45] p-6 sm:p-8 text-white shadow-lg print:hidden">
            <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                <div class="flex items-start sm:items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-white/10 border border-white/15 flex items-center justify-center shrink-0">
                        <i data-lucide="bar-chart-3" class="w-7 h-7 text-emerald-300"></i>
                    </div>
                    <div>
                        <span class="inline-block bg-emerald-500/20 border border-emerald-400/30 text-emerald-300 text-[10px] font-extrabold px-3 py-0.5 rounded-full uppercase tracking-widest mb-1.5">
                            REKAPITULASI & KEUANGAN
                        </span>
                        <h1 class="text-xl sm:text-2xl font-black tracking-tight uppercase">
                            LAPORAN TRANSAKSI & DENDA
                        </h1>
                        <p class="text-xs sm:text-sm text-emerald-100/80 mt-0.5">
                            Pantau riwayat peminjaman, status keterlambatan pengembalian, dan pemasukan denda.
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <a href="{{ route('admin.books.index') }}" class="bg-white/10 hover:bg-white/20 border border-white/15 text-white font-bold px-4 py-2.5 rounded-full text-xs transition flex items-center gap-2">
                        <i data-lucide="arrow-left" class="w-4 h-4"></i>
                        <span>Kelola Buku</span>
                    </a>
                    <button onclick="window.print()" class="bg-emerald-400 hover:bg-emerald-300 text-slate-950 font-extrabold px-5 py-2.5 rounded-full text-xs shadow-md transition flex items-center gap-2 cursor-pointer">
                        <i data-lucide="printer" class="w-4 h-4"></i>
                        <span>Cetak / Export PDF</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- 2. STATISTIK KPI CARDS DENGAN IKON -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 print:hidden">
            <!-- Card 1: Total Pesanan -->
            <div class="bg-white p-6 rounded-3xl shadow-xs border border-slate-100 flex items-center justify-between hover:shadow-md transition">
                <div>
                    <p class="text-[11px] font-extrabold text-slate-400 uppercase tracking-wider">Total Pesanan</p>
                    <div class="flex items-baseline gap-2 mt-2">
                        <h3 class="text-3xl font-black text-slate-800">{{ $totalOrders }}</h3>
                        <span class="text-xs font-semibold text-emerald-600">Transaksi</span>
                    </div>
                    <p class="text-[11px] text-slate-400 mt-1">Seluruh data tercatat</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                    <i data-lucide="book-open-check" class="w-6 h-6"></i>
                </div>
            </div>

            <!-- Card 2: Pesanan Hari Ini -->
            <div class="bg-white p-6 rounded-3xl shadow-xs border border-slate-100 flex items-center justify-between hover:shadow-md transition">
                <div>
                    <p class="text-[11px] font-extrabold text-slate-400 uppercase tracking-wider">Pesanan Hari Ini</p>
                    <div class="flex items-baseline gap-2 mt-2">
                        <h3 class="text-3xl font-black text-slate-800">{{ $todayOrders }}</h3>
                        <span class="text-xs font-semibold text-sky-600">Order</span>
                    </div>
                    <p class="text-[11px] text-slate-400 mt-1">Masuk hari ini</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-sky-50 text-sky-600 flex items-center justify-center shrink-0">
                    <i data-lucide="calendar-clock" class="w-6 h-6"></i>
                </div>
            </div>

            <!-- Card 3: Total Denda Masuk & Berjalan -->
            <div class="bg-white p-6 rounded-3xl shadow-xs border border-slate-100 flex items-center justify-between hover:shadow-md transition">
                <div>
                    <p class="text-[11px] font-extrabold text-slate-400 uppercase tracking-wider">Denda Lunas</p>
                    <h3 class="text-2xl font-black text-emerald-600 mt-2">
                        Rp {{ number_format($totalFines, 0, ',', '.') }}
                    </h3>
                    <p class="text-[11px] font-bold text-rose-500 mt-1">
                        Belum dibayar: Rp {{ number_format($pendingFines, 0, ',', '.') }}
                    </p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                    <i data-lucide="banknote" class="w-6 h-6"></i>
                </div>
            </div>

            <!-- Card 4: Buku Terfavorit -->
            <div class="bg-white p-6 rounded-3xl shadow-xs border border-slate-100 flex items-center justify-between hover:shadow-md transition">
                <div class="min-w-0 pr-2">
                    <p class="text-[11px] font-extrabold text-slate-400 uppercase tracking-wider">Buku Terfavorit</p>
                    <h3 class="text-base font-black text-slate-800 mt-2 truncate" title="{{ $mostOrderedBook->book->title ?? 'Belum ada data' }}">
                        {{ $mostOrderedBook->book->title ?? 'Belum ada data' }}
                    </h3>
                    <p class="text-[11px] font-semibold text-amber-600 mt-1">
                        {{ $mostOrderedBook ? $mostOrderedBook->total . 'x dipinjam' : 'Belum ada transaksi' }}
                    </p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                    <i data-lucide="award" class="w-6 h-6"></i>
                </div>
            </div>
        </div>

        <!-- 3. FILTER PERIODE TANGGAL -->
        <div class="bg-white p-5 sm:p-6 rounded-3xl shadow-xs border border-slate-100 print:hidden">
            <form method="GET" action="{{ route('admin.reports.index') }}" class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div class="flex flex-wrap items-end gap-4">
                    <div>
                        <label class="block text-[11px] font-extrabold text-slate-500 uppercase tracking-wider mb-1.5">Tanggal Mulai</label>
                        <input type="date" name="start_date" value="{{ $startDate }}" class="rounded-xl border-slate-200 bg-slate-50/70 text-xs font-semibold text-slate-700 focus:ring-emerald-500 focus:border-emerald-500">
                    </div>
                    <div>
                        <label class="block text-[11px] font-extrabold text-slate-500 uppercase tracking-wider mb-1.5">Tanggal Selesai</label>
                        <input type="date" name="end_date" value="{{ $endDate }}" class="rounded-xl border-slate-200 bg-slate-50/70 text-xs font-semibold text-slate-700 focus:ring-emerald-500 focus:border-emerald-500">
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="submit" class="bg-[#094735] hover:bg-[#063729] text-white font-bold px-5 py-2.5 rounded-xl text-xs transition flex items-center gap-1.5 shadow-xs cursor-pointer">
                            <i data-lucide="filter" class="w-3.5 h-3.5"></i>
                            <span>Terapkan Filter</span>
                        </button>
                        @if($startDate || $endDate)
                            <a href="{{ route('admin.reports.index') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold px-4 py-2.5 rounded-xl text-xs transition flex items-center gap-1.5">
                                <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                                <span>Reset</span>
                            </a>
                        @endif
                    </div>
                </div>

                <div class="text-[11px] text-slate-400 font-medium">
                    Tarif denda keterlambatan: <span class="font-bold text-slate-600">Rp 2.000 / hari</span> (masa pinjam 7 hari)
                </div>
            </form>
        </div>

        <!-- 4. TABEL DATA TRANSAKSI & DENDA -->
        <div class="bg-white rounded-3xl shadow-xs border border-slate-100 overflow-hidden">
            <!-- Header Tabel -->
            <div class="px-6 py-5 border-b border-slate-100 flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center">
                        <i data-lucide="clipboard-list" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h2 class="text-sm font-black text-slate-800 uppercase tracking-wide">
                            DAFTAR RIWAYAT PEMINJAMAN & DENDA
                        </h2>
                        <p class="text-[11px] text-slate-400">
                            Konfirmasi pengembalian buku untuk melunasi denda dan mengembalikan stok otomatis.
                        </p>
                    </div>
                </div>
                <span class="bg-emerald-50 text-emerald-700 border border-emerald-200/70 text-xs font-extrabold px-3.5 py-1.5 rounded-full">
                    Total {{ $orders->count() }} Data Terdata
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50/80 text-[11px] font-extrabold uppercase text-slate-400 border-b border-slate-100">
                        <tr>
                            <th class="py-4 px-5">No</th>
                            <th class="py-4 px-4">Peminjam & Kode</th>
                            <th class="py-4 px-4">Buku Dipinjam</th>
                            <th class="py-4 px-4">Waktu Pinjam & Batas</th>
                            <th class="py-4 px-4">Status</th>
                            <th class="py-4 px-4">Denda</th>
                            <th class="py-4 px-5 text-center print:hidden">Aksi Admin</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($orders as $index => $item)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="py-4 px-5 font-bold text-slate-400">{{ $index + 1 }}</td>
                                <td class="py-4 px-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-full bg-emerald-100 text-emerald-800 font-black flex items-center justify-center text-xs shrink-0 uppercase">
                                            {{ substr($item->name ?? 'U', 0, 1) }}
                                        </div>
                                        <div>
                                            <span class="font-mono text-[11px] font-extrabold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md inline-block mb-0.5">
                                                {{ $item->order_code }}
                                            </span>
                                            <p class="font-bold text-slate-800 text-xs">{{ $item->name }}</p>
                                            <p class="text-[11px] text-slate-400">{{ $item->phone }} • {{ $item->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-4">
                                    <div class="flex items-center gap-2 font-bold text-slate-700">
                                        <i data-lucide="book" class="w-3.5 h-3.5 text-slate-400 shrink-0"></i>
                                        <span>{{ $item->book->title ?? 'Buku Dihapus' }}</span>
                                    </div>
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap">
                                    <div class="text-[11px] text-slate-500">
                                        Pinjam: <span class="font-semibold text-slate-700">{{ $item->created_at->format('d/m/Y H:i') }}</span>
                                    </div>
                                    <div class="text-[11px] text-slate-500 mt-0.5">
                                        Batas: <span class="font-bold text-slate-800">{{ $item->effective_due_date->format('d/m/Y') }}</span>
                                    </div>
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap">
                                    @if($item->status === 'dikembalikan')
                                        <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-700 border border-emerald-200 text-[11px] font-extrabold px-3 py-1 rounded-full">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            Dikembalikan ({{ $item->returned_at->format('d/m/Y') }})
                                        </span>
                                    @elseif($item->late_days > 0)
                                        <span class="inline-flex items-center gap-1.5 bg-rose-50 text-rose-700 border border-rose-200 text-[11px] font-extrabold px-3 py-1 rounded-full">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500 animate-ping"></span>
                                            Telat {{ $item->late_days }} Hari
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 bg-amber-50 text-amber-700 border border-amber-200 text-[11px] font-extrabold px-3 py-1 rounded-full">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                            Sedang Dipinjam
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap">
                                    @if($item->current_fine > 0)
                                        <span class="inline-block font-black text-xs px-2.5 py-1 rounded-lg {{ $item->status === 'dikembalikan' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-600' }}">
                                            Rp {{ number_format($item->current_fine, 0, ',', '.') }}
                                        </span>
                                    @else
                                        <span class="font-bold text-slate-400">Rp 0</span>
                                    @endif
                                </td>
                                <td class="py-4 px-5 text-center whitespace-nowrap print:hidden">
                                    @if($item->status !== 'dikembalikan')
                                        <form action="{{ route('admin.orders.return', $item->id) }}" method="POST"
                                              onsubmit="return confirm('Proses pengembalian buku {{ $item->book->title ?? '' }}?{{ $item->current_fine > 0 ? ' Denda: Rp ' . number_format($item->current_fine, 0, ',', '.') : '' }}')">
                                            @csrf
                                            <button type="submit" class="bg-amber-400 hover:bg-amber-500 text-slate-950 font-extrabold px-3.5 py-2 rounded-xl text-[11px] transition shadow-xs inline-flex items-center gap-1.5 cursor-pointer">
                                                <i data-lucide="check-circle-2" class="w-3.5 h-3.5"></i>
                                                <span>Kembalikan</span>
                                            </button>
                                        </form>
                                    @else
                                        <span class="inline-flex items-center gap-1 bg-slate-100 text-slate-500 text-[11px] font-bold px-3 py-1.5 rounded-xl">
                                            <i data-lucide="check" class="w-3 h-3"></i>
                                            Selesai
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-12 text-center text-slate-400">
                                    <i data-lucide="inbox" class="w-10 h-10 mx-auto mb-2 text-slate-300"></i>
                                    <p class="font-semibold">Tidak ada data pemesanan pada periode ini.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <script>
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    </script>
</x-app-layout>