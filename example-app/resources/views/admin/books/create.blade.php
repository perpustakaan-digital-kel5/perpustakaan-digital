<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-extrabold text-white text-base tracking-wider uppercase">
                TAMBAH BUKU BARU & FILE PDF
            </h2>
            <a href="{{ route('admin.books.index') }}" class="bg-white text-emerald-800 px-3 py-1.5 rounded-xl text-xs font-bold hover:bg-slate-100 transition shadow-sm">
                ← Kembali
            </a>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto px-4 sm:px-6 py-8">
        <div class="bg-white rounded-3xl p-8 shadow-sm border border-slate-100">
            <form action="{{ route('admin.books.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
                @csrf

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Judul Buku</label>
                    <input type="text" name="title" value="{{ old('title') }}" required placeholder="Masukkan judul buku" class="w-full rounded-xl border-slate-200 focus:ring-emerald-500 p-3 border text-xs">
                    @error('title') <span class="text-rose-500 text-[10px]">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Penulis / Pengarang</label>
                    <input type="text" name="author" value="{{ old('author') }}" required placeholder="Nama penulis" class="w-full rounded-xl border-slate-200 focus:ring-emerald-500 p-3 border text-xs">
                    @error('author') <span class="text-rose-500 text-[10px]">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Kategori Buku</label>
                    <select name="category_id" required class="w-full rounded-xl border-slate-200 focus:ring-emerald-500 p-3 border text-xs">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id') <span class="text-rose-500 text-[10px]">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Jumlah Stok Buku</label>
                    <input type="number" name="stock" value="{{ old('stock', 10) }}" min="0" required class="w-full rounded-xl border-slate-200 focus:ring-emerald-500 p-3 border text-xs">
                    @error('stock') <span class="text-rose-500 text-[10px]">{{ $message }}</span> @enderror
                </div>

                <!-- Input File Cover -->
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Upload Cover Buku (JPEG, PNG, JPG)</label>
                    <input type="file" name="cover" accept="image/*" class="w-full rounded-xl border-slate-200 focus:ring-emerald-500 p-2.5 border text-xs bg-slate-50">
                    @error('cover') <span class="text-rose-500 text-[10px]">{{ $message }}</span> @enderror
                </div>

                <!-- Input File PDF -->
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Upload Isi Buku (.PDF)</label>
                    <input type="file" name="file_pdf" accept="application/pdf" class="w-full rounded-xl border-slate-200 focus:ring-emerald-500 p-2.5 border text-xs bg-slate-50">
                    <p class="text-[10px] text-slate-400 mt-1">File PDF ini akan otomatis bisa dibaca oleh user saat mengklik "Lihat Buku".</p>
                    @error('file_pdf') <span class="text-rose-500 text-[10px]">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1">Deskripsi / Sinopsis Buku</label>
                    <textarea name="description" rows="4" placeholder="Ceritakan buku ini membahas tentang apa..." class="w-full rounded-xl border-slate-200 focus:ring-emerald-500 p-3 border text-xs">{{ old('description') }}</textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4">
                    <a href="{{ route('admin.books.index') }}" class="px-5 py-2.5 bg-slate-100 text-slate-600 rounded-xl font-bold hover:bg-slate-200 transition">Batal</a>
                    <button type="submit" class="px-6 py-2.5 bg-emerald-600 text-white rounded-xl font-bold hover:bg-emerald-700 transition shadow-lg">Simpan Buku</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>