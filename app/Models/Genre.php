<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Casts\Attribute; // Import the Attribute casting class
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Guarded(['id', 'created_at', 'updated_at'])]
class Genre extends Model
{
    public function records(): HasMany
    {
        return $this->hasMany(related: Record::class);
    }

    protected function name(): Attribute
    {
        return Attribute::make(
            // Accessor: capitalize each word when retrieving from the database
            get: fn (string $value) => ucwords($value),
            // Mutator: always store in lowercase
            set: fn (string $value) => mb_strtolower($value),
        );
    }
}
