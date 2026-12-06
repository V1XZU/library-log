<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Borrowing extends Model
{
    use HasFactory;

    protected $fillable = ['book_id', 'borrower_name', 'borrower_id_number', 'borrowed_at', 'due_date', 'returned_at'];

    protected $casts = [
        'borrowed_at' => 'date',
        'due_date'    => 'date',
        'returned_at' => 'date',
    ];

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    /* ---------- Scopes (used by the log filter) ---------- */
    public function scopeUnreturned($q) { return $q->whereNull('returned_at'); }
    public function scopeReturned($q)   { return $q->whereNotNull('returned_at'); }
    public function scopeOverdue($q)    { return $q->whereNull('returned_at')->where('due_date', '<', today()); }
    public function scopeBorrowed($q)   { return $q->whereNull('returned_at')->where('due_date', '>=', today()); }

    public function scopeStatus($q, string $status)
    {
        return match ($status) {
            'borrowed' => $q->borrowed(),
            'overdue'  => $q->overdue(),
            'returned' => $q->returned(),
            default    => $q,
        };
    }

    /* ---------- Accessors ---------- */
    public function getStatusAttribute(): string
    {
        if ($this->returned_at) return 'returned';
        return $this->due_date->lt(today()) ? 'overdue' : 'borrowed';
    }

    public function getBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'returned' => 'text-bg-success',
            'overdue'  => 'text-bg-danger',
            default    => 'text-bg-warning',
        };
    }

    public function getDaysOverdueAttribute(): int
    {
        return $this->status === 'overdue' ? (int) $this->due_date->diffInDays(today(), true) : 0;
    }

    public function getDaysLeftAttribute(): ?int
    {
        return $this->status === 'borrowed' ? (int) today()->diffInDays($this->due_date, true) : null;
    }
}
