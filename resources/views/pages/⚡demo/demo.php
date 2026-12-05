<?php

use App\Models\Genre;
use App\Models\Record;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component
{
    use WithPagination;

    public float $maxPrice = 100;
    public int $perPage = 8;

    #[Computed]
    public function records()
    {
        return Record::query()
            ->orderBy('artist')->orderBy('title')
//            ->with('genre')
            ->maxPrice($this->maxPrice)
            ->paginate($this->perPage);
    }

    #[Computed]
    public function genres()
    {
        return Genre::query()
            ->orderBy('name')
            ->with('records')
            ->has('records')
            ->get();
    }
};
