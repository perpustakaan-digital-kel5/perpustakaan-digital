<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-extrabold text-sm sm:text-base text-white tracking-wider uppercase">
                HASIL SCAN BARCODE
            </h2>
            <a href="{{ route('scan') }}" class="bg-emerald-900/50 text-white px-3 py-1.5 rounded-xl text-xs font-bold hover:bg-emerald-900 transition">
                ← Scan Lagi
            </a>
        </div>
    </x-slot>

    <div class="max-w-md mx-auto px-4 sm:px-6 py-12 pb-24">
        <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-slate-100">
            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                </div>
                <h2 class="text-2xl font-black text-slate-900">Validasi Sukses!</h2>
                <p class="text-xs text-slate-500 mt-1">Data pesanan ditemukan di sistem.</p>
            </div>

            <div class="space-y-4 bg-slate-50 p-6 rounded-2xl border border-slate-100">
                <div class="border-b border-slate-200 pb-3">
                    <p class="text-[10px] text-slate-500 font-bold uppercase tracking-wider">Kode Order</p>
                    <p class="font-black text-slate-800 text-lg">{{ $order->order_code }}</p>
                </div>
                
                <div class="border-b border-slate-200 pb-3">
                    <p class="text-[10px] text-slate-500 font-bold uppercase tracking-wider">Nama Pemesan (User)</p>
                    <p class="font-semibold text-slate-700">{{ $order->user->name ?? 'Data tidak tersedia' }}</p>
                </div>
                
                <div class="border-b border-slate-200 pb-3">
                    <p class="text-[10px] text-slate-500 font-bold uppercase tracking-wider">Buku yang Dipesan</p>
                    <p class="font-semibold text-slate-700">{{ $order->book->title ?? 'Data tidak tersedia' }}</p>
                </div>

                <div>
                    <p class="text-[10px] text-slate-500 font-bold uppercase tracking-wider">Tanggal Order</p>
                    <p class="font-semibold text-slate-700">{{ $order->created_at->format('d M Y, H:i') }}</p>
                </div>
            </div>

            <div class="mt-8">
                <a href="{{ route('books.index') }}" class="block w-full py-3 bg-emerald-600 hover:bg-emerald-700 text-white text-center rounded-xl font-extrabold text-xs tracking-wider transition shadow-lg shadow-emerald-600/20">
                    Kembali ke Katalog
                </a>
            </div>
        </div>
    </div>
</x-app-layout>