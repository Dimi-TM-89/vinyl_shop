<?php

use App\Models\Record;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component
{
    use WithPagination;

    public int $perPage = 6;

    #[Computed]
    public function records()
    {
        return Record::query()
            ->orderBy('artist')->orderBy('title')
            ->paginate($this->perPage);
    }
};
