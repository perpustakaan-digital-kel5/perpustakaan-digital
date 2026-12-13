<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\BookController;
use App\Http\Controllers\AdminBookController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ReportController;

// 1. Landing Page
Route::get('/', function () {
    return view('welcome');
});

// 2. Pengalihan Cerdas Pasca-Login
Route::middleware(['auth'])->group(function () {
    Route::get('/home', function () {
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.books.index');
        }
        return redirect()->route('books.index');
    })->name('home');

    Route::get('/dashboard', function () {
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.books.index');
        }
        return redirect()->route('books.index');
    })->name('dashboard');
});

// 3. KELOMPOK ROUTE USER
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', function () {
        return redirect('/books');
    })->name('profile.edit');

    Route::get('/books', [BookController::class, 'index'])->name('books.index');
    Route::get('/books/{slug}', [BookController::class, 'show'])->name('books.show');

    Route::get('/books/{book}/order', [OrderController::class, 'create'])->name('books.order');
    Route::post('/books/{book}/order', [OrderController::class, 'store'])->name('books.order.store');
    Route::get('/orders/{order}/success', [OrderController::class, 'success'])->name('orders.success');

    Route::get('/scan', [BookController::class, 'scan'])->name('scan');

    Route::post('/logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    })->name('logout');
});

// 4. KELOMPOK ROUTE KHUSUS ADMIN
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
        return redirect()->route('admin.books.index');
    })->name('dashboard');

    Route::get('/books', [AdminBookController::class, 'index'])->name('books.index');
    Route::get('/books/create', [AdminBookController::class, 'create'])->name('books.create');
    Route::post('/books', [AdminBookController::class, 'store'])->name('books.store');
    Route::get('/books/{book}/edit', [AdminBookController::class, 'edit'])->name('books.edit');
    Route::put('/books/{book}', [AdminBookController::class, 'update'])->name('books.update');
    
    Route::post('/books/{book}/increment', [AdminBookController::class, 'incrementStock'])->name('books.increment');
    Route::post('/books/{book}/decrement', [AdminBookController::class, 'decrementStock'])->name('books.decrement');

    Route::delete('/books/{book}', [AdminBookController::class, 'destroy'])->name('books.destroy');

    // Laporan & Pengembalian Buku + Denda
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::post('/orders/{order}/return', [OrderController::class, 'returnBook'])->name('orders.return');
});

require __DIR__.'/auth.php';