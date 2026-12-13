<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Book;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Buat Kategori
        $pemrograman = Category::create([
            'name' => 'Pemrograman',
            'slug' => 'pemrograman'
        ]);

        $novel = Category::create([
            'name' => 'Novel & Fiksi',
            'slug' => 'novel-fiksi'
        ]);

        // Buat Buku Sample
        Book::create([
            'category_id' => $pemrograman->id,
            'title' => 'Belajar Laravel untuk Pemula',
            'slug' => 'belajar-laravel-untuk-pemula',
            'author' => 'John Doe',
            'publisher' => 'Informatika Press',
            'isbn' => '978-602-001',
            'stock' => 5,
            'description' => 'Buku panduan lengkap belajar framework Laravel dari dasar.',
            'qr_code' => 'belajar-laravel-untuk-pemula'
        ]);

        Book::create([
            'category_id' => $novel->id,
            'title' => 'Laskar Pelangi',
            'slug' => 'laskar-pelangi',
            'author' => 'Andrea Hirata',
            'publisher' => 'Bentang Pustaka',
            'isbn' => '978-602-002',
            'stock' => 3,
            'description' => 'Kisah perjuangan sepuluh anak di Belitung.',
            'qr_code' => 'laskar-pelangi'
        ]);
    }
}