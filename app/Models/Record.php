<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Appends;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Storage;

#[Guarded(['id', 'created_at', 'updated_at'])]
#[Hidden(['genre'])] // Optionally hide the raw relationship
#[Appends(['genre_name', 'cover', 'listen_url'])] // Append the computed attributes to the model's serialised output
class Record extends Model
{
    // Always embed the genre on every query (only the id and name columns)
    protected $with = ['genre:id,name'];

    // One Record belongs to one Genre
    public function genre(): BelongsTo
    {
        // Eloquent looks for 'genre_id' on the records table
        // and matches it against 'id' on the genres table
        return $this->belongsTo(Genre::class)->withDefault();
    }

    protected function genreName(): Attribute
    {
        return Attribute::get(fn () => $this->genre?->name);
    }

    protected function cover(): Attribute
    {
        return Attribute::get(function () {
            // The path relative to the 'public' disk (storage/app/public/)
            $file = "covers/{$this->mb_id}.jpg";

            // Return the public URL if the file exists on the disk,
            // otherwise fall back to the default image
            return Storage::disk('public')->exists($file)
                ? Storage::disk('public')->url($file)
                : Storage::disk('public')->url('covers/no-cover.png');
        });
    }

    protected function listenUrl(): Attribute
    {
        return Attribute::get(fn () => "https://listenbrainz.org/player/release/{$this->mb_id}");
    }

    #[Scope]
    protected function maxPrice(Builder $query, float $price = 100): void
    {
        $query->where('price', '<=', $price);
    }

    #[Scope]
    public function searchTitleOrArtist(Builder $query, string $search = ''): Builder
    {
        if (empty($search)) {
            return $query;
        }

        $searchTerm = "%{$search}%";

        return $query
            ->where('title', 'like', $searchTerm)
            ->orWhere('artist', 'like', $searchTerm);
    }

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
        ];
    }
}
