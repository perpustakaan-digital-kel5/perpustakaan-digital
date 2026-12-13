<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class AdminBookController extends Controller
{
    private function ensureStandardCategoriesExist()
    {
        $categories = ['Sains', 'Fiksi', 'Horror', 'Bahasa'];
        foreach ($categories as $name) {
            Category::firstOrCreate(
                ['name' => $name],
                ['slug' => Str::slug($name)]
            );
        }
    }

    public function index()
    {
        $books = Book::with('category')->latest()->paginate(10);
        $totalBooks = Book::count();
        $totalStock = Book::sum('stock');
        $totalCategories = Category::count();

        return view('admin.books.index', compact('books', 'totalBooks', 'totalStock', 'totalCategories'));
    }

    public function create()
    {
        $this->ensureStandardCategoriesExist();
        $categories = Category::all();
        return view('admin.books.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'cover' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'file_pdf' => 'nullable|mimes:pdf|max:10240',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
        ]);

        $coverPath = null;
        if ($request->hasFile('cover')) {
            $coverPath = $request->file('cover')->store('covers', 'public');
        }

        $pdfPath = null;
        if ($request->hasFile('file_pdf')) {
            $pdfPath = $request->file('file_pdf')->store('pdfs', 'public');
        }

        Book::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title) . '-' . time(),
            'author' => $request->author,
            'category_id' => $request->category_id,
            'cover' => $coverPath,
            'file_pdf' => $pdfPath,
            'stock' => $request->stock,
            'description' => $request->description,
        ]);

        return redirect()->route('admin.books.index')->with('success', 'Buku baru dan file PDF berhasil ditambahkan!');
    }

    public function edit(Book $book)
    {
        $this->ensureStandardCategoriesExist();
        $categories = Category::all();
        return view('admin.books.edit', compact('book', 'categories'));
    }

    public function update(Request $request, Book $book)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'cover' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'file_pdf' => 'nullable|mimes:pdf|max:10240',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
        ]);

        $coverPath = $book->cover;
        if ($request->hasFile('cover')) {
            if ($book->cover) {
                Storage::disk('public')->delete($book->cover);
            }
            $coverPath = $request->file('cover')->store('covers', 'public');
        }

        $pdfPath = $book->file_pdf;
        if ($request->hasFile('file_pdf')) {
            if ($book->file_pdf) {
                Storage::disk('public')->delete($book->file_pdf);
            }
            $pdfPath = $request->file('file_pdf')->store('pdfs', 'public');
        }

        $book->update([
            'title' => $request->title,
            'author' => $request->author,
            'category_id' => $request->category_id,
            'cover' => $coverPath,
            'file_pdf' => $pdfPath,
            'stock' => $request->stock,
            'description' => $request->description,
        ]);

        return redirect()->route('admin.books.index')->with('success', 'Data buku berhasil diperbarui!');
    }

    public function incrementStock(Book $book)
    {
        $book->increment('stock');
        return back()->with('success', 'Stok berhasil ditambah (+1).');
    }

    public function decrementStock(Book $book)
    {
        if ($book->stock > 0) {
            $book->decrement('stock');
            return back()->with('success', 'Stok berhasil dikurangi (-1).');
        }
        return back()->with('error', 'Stok sudah 0.');
    }

    public function destroy(Book $book)
    {
        if ($book->cover) {
            Storage::disk('public')->delete($book->cover);
        }
        if ($book->file_pdf) {
            Storage::disk('public')->delete($book->file_pdf);
        }
        $book->delete();
        return redirect()->route('admin.books.index')->with('success', 'Buku berhasil dihapus!');
    }
}