<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-extrabold text-sm sm:text-base text-white tracking-wider uppercase">
                DETAIL BUKU & BACA
            </h2>
            <a href="{{ route('books.index') }}" class="bg-emerald-900/50 text-white px-3 py-1.5 rounded-xl text-xs font-bold hover:bg-emerald-900 transition">
                ← Kembali ke Katalog
            </a>
        </div>
    </x-slot>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 py-8 pb-24">
        <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-slate-100 grid grid-cols-1 md:grid-cols-12 gap-8">
            
            <!-- Cover Buku -->
            <div class="md:col-span-4 flex flex-col items-center">
                <div class="w-full aspect-[3/4] rounded-2xl overflow-hidden shadow-md bg-slate-100 border border-slate-100">
                    <img src="{{ $book->cover_url }}" alt="{{ $book->title }}" class="w-full h-full object-cover">
                </div>
                
                <div class="mt-4 w-full text-center">
                    <span class="inline-block bg-emerald-50 text-emerald-800 text-xs font-extrabold px-3 py-1 rounded-full mb-2">
                        Stok Tersedia: {{ $book->stock }}
                    </span>
                    <a href="{{ route('books.order', $book->id) }}" class="block w-full py-3 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-extrabold text-xs tracking-wider transition shadow-lg shadow-emerald-600/20">
                        Order Buku Ini
                    </a>
                </div>
            </div>

            <!-- Informasi & Deskripsi Buku -->
            <div class="md:col-span-8 space-y-4">
                <div>
                    <span class="bg-slate-100 text-slate-700 text-[10px] font-bold px-2.5 py-1 rounded-md uppercase">
                        {{ $book->category->name ?? 'Umum' }}
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-black text-slate-900 mt-2">{{ $book->title }}</h1>
                    <p class="text-xs sm:text-sm text-slate-500 font-semibold mt-1">Penulis: <span class="text-slate-800">{{ $book->author }}</span></p>
                </div>

                <!-- Deskripsi -->
                <div class="border-t border-slate-100 pt-4">
                    <h3 class="font-extrabold text-slate-900 text-xs uppercase tracking-wider mb-2">Deskripsi Buku</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed whitespace-pre-line">
                        {{ $book->description ?: 'Belum ada deskripsi untuk buku ini.' }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Tampilan PDF Viewer (Isi Buku) -->
        <div class="mt-8 bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-slate-100">
            <h3 class="font-extrabold text-slate-900 text-sm uppercase tracking-wider mb-4 flex items-center justify-between">
                <span>Isi Buku (Pratinjau PDF)</span>
                @if($book->file_pdf)
                    <a href="{{ $book->pdf_url }}" target="_blank" class="text-xs text-emerald-600 hover:underline font-semibold">
                        Buka di Tab Baru ↗
                    </a>
                @endif
            </h3>

            @if($book->file_pdf)
                <div class="w-full h-[600px] rounded-2xl overflow-hidden border border-slate-200 bg-slate-50">
                    <iframe src="{{ $book->pdf_url }}" class="w-full h-full" type="application/pdf">
                        <p class="p-4 text-xs text-slate-500 text-center">Browser kamu tidak mendukung pratinjau PDF. Silakan <a href="{{ $book->pdf_url }}" class="text-emerald-600 underline" target="_blank">unduh PDF di sini</a>.</p>
                    </iframe>
                </div>
            @else
                <div class="p-8 text-center bg-slate-50 rounded-2xl border border-slate-100">
                    <p class="text-xs text-slate-400">File PDF untuk buku ini belum diunggah oleh admin.</p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>