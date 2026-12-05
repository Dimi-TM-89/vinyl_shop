<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Guarded(['id', 'created_at', 'updated_at'])]
class Orderline extends Model
{
    // One Orderline belongs to one Order
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class)->withDefault();
    }
    protected function casts(): array
    {
        return [
            'total_price' => 'decimal:2',
        ];
    }
}
