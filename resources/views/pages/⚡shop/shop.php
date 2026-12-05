<?php

use App\Models\Record;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component
{
    use WithPagination;

    public int $perPage = 6;
    public ?Record $selectedRecord = null;

    public function addToBasket(Record $record): void
    {
        $this->js("alert('Basket not implemented yet')");
    }

    public function showTracks(Record $record): void
    {
        $this->selectedRecord = $record;

        $url = "https://musicbrainz.org/ws/2/release/{$record->mb_id}?inc=recordings&fmt=json";
        try {
            $response = Http::timeout(10)
                ->get($url)
                ->throw()   // Exception thrown if the request fails
                ->json();

            $tracks = collect($response['media'][0]['tracks'] ?? [])
                ->map(fn ($track) => [
                    'position' => $track['position'] ?? null,
                    'title'    => $track['title'] ?? 'Unknown Title',
                    'length'   => isset($track['length']) ? gmdate('i:s', $track['length'] / 1000) : '00:00',
                ]);
            $this->selectedRecord->tracks = $tracks;

        } catch (Exception $e) {
            report($e);
            $this->selectedRecord->tracks = [];
        }

        Flux::modal('tracksModal')->show();
    }

    #[Computed]
    public function records()
    {
        return Record::query()
            ->orderBy('artist')->orderBy('title')
            ->paginate($this->perPage);
    }
};
