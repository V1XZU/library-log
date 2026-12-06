<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'author', 'isbn', 'category', 'copies_available'];

    public function borrowings(): HasMany
    {
        return $this->hasMany(Borrowing::class);
    }

    public function scopeAvailable($query)
    {
        return $query->where('copies_available', '>', 0);
    }

    // Business Rule #4 helper
    public function hasUnreturnedBorrowings(): bool
    {
        return $this->borrowings()->whereNull('returned_at')->exists();
    }

    // Each category gets its own colour chip
    public function getCategoryColorAttribute(): string
    {
        $palette = ['#1f5c46', '#b3402a', '#c8923a', '#3b5b8c', '#6b4a7a', '#2f7f8a'];
        return $palette[crc32(strtolower($this->category)) % count($palette)];
    }
}
