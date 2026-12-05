<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Guarded(['id', 'created_at', 'updated_at'])]
class Record extends Model
{
    // One Record belongs to one Genre
    public function genre(): BelongsTo
    {
        // Eloquent looks for 'genre_id' on the records table
        // and matches it against 'id' on the genres table
        return $this->belongsTo(Genre::class)->withDefault();
    }

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
        ];
    }
}
