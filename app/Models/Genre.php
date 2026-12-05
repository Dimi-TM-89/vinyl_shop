<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Guarded(['id', 'created_at', 'updated_at'])]
class Genre extends Model
{
    // One Genre has many Records
    public function records(): HasMany
    {
        // Eloquent derives the foreign key as 'genre_id' from the model name
        return $this->hasMany(Record::class);
    }
}
