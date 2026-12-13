<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-white text-base tracking-wider uppercase">
            FORMULIR PEMESANAN BUKU
        </h2>
    </x-slot>

    <div class="max-w-xl mx-auto px-4 sm:px-6 py-8">
        <div class="bg-white rounded-3xl p-8 shadow-sm border border-slate-100 space-y-6">
            
            <!-- Informasi Buku yang Dipilih -->
            <div class="flex items-center gap-4 bg-slate-50 p-4 rounded-2xl border border-slate-100">
                <img src="{{ $book->cover_url }}" alt="" class="w-16 h-20 object-cover rounded-xl shadow-sm">
                <div>
                    <span class="bg-emerald-100 text-emerald-800 text-[10px] font-extrabold px-2.5 py-1 rounded-md">Buku Dipilih</span>
                    <h3 class="font-bold text-slate-800 text-sm mt-1">{{ $book->title }}</h3>
                    <p class="text-xs text-slate-500">Penulis: {{ $book->author }}</p>
                </div>
            </div>

            <!-- Form Data Pemesan -->
            <form action="{{ route('books.order.store', $book->id) }}" method="POST" class="space-y-4 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Nama Pemesan</label>
                    <input type="text" name="name" value="{{ auth()->user()->name ?? '' }}" required placeholder="Masukkan nama lengkap" class="w-full rounded-xl border-slate-200 focus:ring-emerald-500 p-3 border text-xs">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Nomor WhatsApp / HP</label>
                    <input type="text" name="phone" required placeholder="Contoh: 081234567890" class="w-full rounded-xl border-slate-200 focus:ring-emerald-500 p-3 border text-xs">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Alamat Gmail</label>
                    <input type="email" name="email" value="{{ auth()->user()->email ?? '' }}" required placeholder="email@gmail.com" class="w-full rounded-xl border-slate-200 focus:ring-emerald-500 p-3 border text-xs">
                </div>

                <div class="flex items-center justify-end gap-3 pt-4">
                    <a href="{{ route('books.index') }}" class="px-5 py-2.5 bg-slate-100 text-slate-600 rounded-xl font-bold hover:bg-slate-200 transition">Batal</a>
                    <button type="submit" class="px-6 py-2.5 bg-emerald-600 text-white rounded-xl font-bold hover:bg-emerald-700 transition shadow-lg shadow-emerald-600/20">Konfirmasi & Buat QR</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>