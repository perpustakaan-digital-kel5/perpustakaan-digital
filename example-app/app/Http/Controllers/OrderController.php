<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    // Tampilkan Form Order Buku
    public function create(Book $book)
    {
        return view('orders.create', compact('book'));
    }

    // Simpan Data Order, Generate Kode, Set Batas Kembali, & Kurangi Stok
    public function store(Request $request, Book $book)
    {
        // 1. Cek apakah stok masih ada sebelum memproses order
        if ($book->stock < 1) {
            return back()->with('error', 'Maaf, stok buku ini sedang habis.');
        }

        // 2. Validasi inputan user
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
        ]);

        // 3. Generate Kode Unik
        $orderCode = 'LIB-' . strtoupper(Str::random(8)) . '-' . time();

        // 4. Simpan ke database book_orders (otomatis set batas kembali 7 hari)
        $order = BookOrder::create([
            'book_id' => $book->id,
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'order_code' => $orderCode,
            'due_date' => now()->addDays(7),
            'status' => 'dipinjam',
            'fine_amount' => 0,
        ]);

        // 5. Kurangi stok buku sebanyak 1
        $book->decrement('stock');

        // 6. Redirect ke halaman sukses
        return redirect()->route('orders.success', $order->id);
    }

    // Tampilkan Halaman QR Code Bukti Order
    public function success(BookOrder $order)
    {
        return view('orders.success', compact('order'));
    }

    // Proses Pengembalian Buku & Pencatatan Denda Keterlambatan (Khusus Admin)
    public function returnBook(BookOrder $order)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Hanya admin yang dapat memproses pengembalian buku.');
        }

        if ($order->status === 'dikembalikan') {
            return back()->with('error', 'Buku untuk transaksi ini sudah dikembalikan sebelumnya.');
        }

        // Ambil nominal denda berjalan otomatis dari Model BookOrder
        $fine = $order->current_fine;

        // Update status menjadi dikembalikan dan kunci nominal denda
        $order->update([
            'returned_at' => now(),
            'status' => 'dikembalikan',
            'fine_amount' => $fine,
        ]);

        // Tambahkan kembali stok buku fisik sebanyak 1
        if ($order->book) {
            $order->book->increment('stock');
        }

        $pesanDenda = $fine > 0
            ? ' dengan denda keterlambatan Rp ' . number_format($fine, 0, ',', '.')
            : ' tepat waktu (tanpa denda)';

        return back()->with('success', 'Buku berhasil dikembalikan' . $pesanDenda . '. Stok buku telah ditambahkan kembali.');
    }
}