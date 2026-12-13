<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookOrder;
use App\Models\Category;
use Illuminate\Http\Request;

class BookController extends Controller
{
    // Fitur Cari Buku, Filter Kategori, & Daftar Buku Terpisah per Kategori
    public function index(Request $request)
    {
        $search = $request->query('search');
        $selectedCategory = $request->query('category');

        $categories = Category::all();

        $query = Book::with('category')->latest();

        // Filter pencarian judul, penulis, atau deskripsi
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter jika user mengklik salah satu tombol kategori
        if ($selectedCategory && strtolower($selectedCategory) !== 'semua') {
            $query->whereHas('category', function ($q) use ($selectedCategory) {
                $q->where('name', 'like', $selectedCategory);
            });
        }

        $books = $query->get();

        // Pisahkan buku ke dalam 4 kelompok kategori
        $groupedBooks = [
            'Sains'  => $books->filter(fn($b) => strtolower($b->category->name ?? '') === 'sains'),
            'Fiksi'  => $books->filter(fn($b) => strtolower($b->category->name ?? '') === 'fiksi'),
            'Horror' => $books->filter(fn($b) => strtolower($b->category->name ?? '') === 'horror'),
            'Bahasa' => $books->filter(fn($b) => strtolower($b->category->name ?? '') === 'bahasa'),
        ];

        return view('books.index', compact(
            'books',
            'categories',
            'groupedBooks',
            'search',
            'selectedCategory'
        ));
    }

    // Fitur Detail Buku & Baca Barcode / QR Code
    public function show($slug)
    {
        // 1. Jika URL diawali 'LIB-', tampilkan detail peminjaman & spesifikasi buku hasil scan
        if (str_starts_with($slug, 'LIB-')) {
            $order = BookOrder::with('book.category')
                ->where('order_code', $slug)
                ->firstOrFail();

            return view('orders.show', compact('order'));
        }

        // 2. Jika bukan barcode, cari slug buku seperti biasa
        $book = Book::with('category')->where('slug', $slug)->firstOrFail();
        return view('books.show', compact('book'));
    }

    // Fitur Halaman Scan QR Code
    public function scan()
    {
        return view('books.scan');
    }
}