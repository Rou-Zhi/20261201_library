<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BookCopy extends Model
{
    protected $table = 'book_copies';

    protected $fillable = [
        'book_id',
        'copy_code',
        'status',
    ];

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    public function lendings(): HasMany
    {
        return $this->hasMany(Lending::class);
    }
}