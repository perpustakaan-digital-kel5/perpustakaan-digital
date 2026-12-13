<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-white text-base tracking-wider uppercase">
            BUKTI PEMESANAN BUKU
        </h2>
    </x-slot>

    <div class="max-w-md mx-auto px-4 sm:px-6 py-12 text-center">
        <div class="bg-white rounded-3xl p-8 shadow-xl border border-slate-100 space-y-6">
            
            <div class="w-12 h-12 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mx-auto text-xl">
                ✓
            </div>

            <div>
                <h3 class="text-base font-extrabold text-slate-900">Pemesanan Berhasil!</h3>
                <p class="text-xs text-slate-500 mt-1">Tunjukkan QR Code ini ke petugas perpustakaan untuk mengambil buku.</p>
            </div>

            <!-- Tampilan QR Code Bukti Order -->
            <div class="bg-slate-50 p-6 rounded-2xl border border-slate-100 inline-block shadow-inner">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data={{ $order->order_code }}" alt="QR Bukti Order" class="mx-auto rounded-xl shadow-sm">
                <p class="text-[11px] font-mono font-bold text-slate-700 mt-3 tracking-wider">{{ $order->order_code }}</p>
            </div>

            <!-- Detail Data Pemesan -->
            <div class="text-left bg-slate-50 p-4 rounded-2xl text-xs space-y-2 border border-slate-100">
                <div class="flex justify-between"><span class="text-slate-500">Judul Buku:</span> <span class="font-bold text-slate-800">{{ $order->book->title }}</span></div>
                <div class="flex justify-between"><span class="text-slate-500">Nama Pemesan:</span> <span class="font-bold text-slate-800">{{ $order->name }}</span></div>
                <div class="flex justify-between"><span class="text-slate-500">No HP:</span> <span class="font-bold text-slate-800">{{ $order->phone }}</span></div>
                <div class="flex justify-between"><span class="text-slate-500">Gmail:</span> <span class="font-bold text-slate-800">{{ $order->email }}</span></div>
            </div>

            <div class="pt-2">
                <a href="{{ route('books.index') }}" class="block w-full py-3 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-extrabold text-xs tracking-wider transition shadow-lg shadow-emerald-600/25">
                    KEMBALI KE KATALOG
                </a>
            </div>
        </div>
    </div>
</x-app-layout>