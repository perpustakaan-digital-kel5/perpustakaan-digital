<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookOrder extends Model
{
    use HasFactory;

    // Tarif denda Rp 2.000 per hari
    public const FINE_PER_DAY = 2000;

    protected $fillable = [
        'book_id',
        'name',
        'phone',
        'email',
        'order_code',
        'due_date',
        'returned_at',
        'status',
        'fine_amount',
    ];

    protected $casts = [
        'due_date' => 'datetime',
        'returned_at' => 'datetime',
    ];

    // Relasi ke tabel books
    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    // Batas waktu pengembalian (default 7 hari dari tanggal pinjam)
    public function getEffectiveDueDateAttribute()
    {
        if ($this->due_date) {
            return $this->due_date;
        }

        $baseDate = $this->created_at ?? now();
        return $baseDate->copy()->addDays(7);
    }

    // Hitung jumlah hari keterlambatan
    public function getLateDaysAttribute(): int
    {
        $dueDate = $this->effective_due_date->copy()->startOfDay();
        $compareDate = ($this->returned_at ?? now())->copy()->startOfDay();

        if ($compareDate->gt($dueDate)) {
            return $dueDate->diffInDays($compareDate);
        }

        return 0;
    }

    // Hitung total denda keterlambatan
    public function getCurrentFineAttribute(): int
    {
        if ($this->status === 'dikembalikan') {
            return (int) $this->fine_amount;
        }

        return $this->late_days * self::FINE_PER_DAY;
    }
}