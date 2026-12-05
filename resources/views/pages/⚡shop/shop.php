<?php

use App\Models\Genre;
use App\Models\Record;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component
{
    use WithPagination;

    public int $perPage = 6;
    public ?Record $selectedRecord = null;

    #[Url(as: 'q', except: '')]
    public string $filter = '';
    #[Url(except: '%')]
    public string $genre = '%';
    public int $price;
    public int $priceMin;
    public int $priceMax;

    public function mount(): void
    {
        $this->priceMin = (int) ceil(Record::min('price') ?? 0);
        $this->priceMax = (int) ceil(Record::max('price') ?? 100);
        $this->price = $this->priceMax;
    }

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
            ->searchTitleOrArtist($this->filter)    // Search titles and artists using the scope in the Record model.
            ->when($this->genre !== '%')            // Apply the next method ONLY when a specific genre is selected.
            ->where('genre_id', $this->genre)   // Filter records by the selected genre.
            ->where('price', '<=', $this->price)    // Keep records priced at or below the selected maximum.
            ->paginate($this->perPage);
    }

    #[Computed]
    public function genres(): Collection
    {
        return Genre::query()
            ->has('records')
            ->withCount('records')
            ->orderBy('name')
            ->get();
    }

    public function updated(string $property): void
    {
        if (in_array($property, ['perPage', 'filter', 'genre', 'price'])) {
            $this->resetPage();
        }
    }
};
