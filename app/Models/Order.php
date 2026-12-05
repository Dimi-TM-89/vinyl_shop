<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Guarded(['id', 'created_at', 'updated_at'])]
class Order extends Model
{
    // One Order belongs to one User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class)->withDefault();
    }

    // One Order has many Orderlines
    public function orderlines(): HasMany
    {
        return $this->hasMany(Orderline::class);
    }

    protected function casts(): array
    {
        return [
            'total_price' => 'decimal:2',
        ];
    }
}
