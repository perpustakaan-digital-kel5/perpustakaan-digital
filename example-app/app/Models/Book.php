<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'author',
        'category_id',
        'cover',
        'file_pdf',
        'description',
        'stock',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function getCoverUrlAttribute()
    {
        if (!empty($this->cover)) {
            return asset('storage/' . $this->cover);
        }

        if (!empty($this->attributes['cover_url'])) {
            return $this->attributes['cover_url'];
        }

        return 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?q=80&w=500&auto=format&fit=crop';
    }

    public function getPdfUrlAttribute()
    {
        if (!empty($this->file_pdf)) {
            return asset('storage/' . $this->file_pdf);
        }
        return null;
    }
}