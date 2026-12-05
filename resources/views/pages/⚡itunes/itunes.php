<?php

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Livewire\Attributes\Computed;
use Livewire\Component;

new class extends Component
{
    /** @var array<string, string> Storefronts supported by the Apple RSS feed generator */
    public const array COUNTRIES = [
        'at' => 'Austria',
        'be' => 'Belgium',
        'dk' => 'Denmark',
        'fr' => 'France',
        'de' => 'Germany',
        'it' => 'Italy',
        'lu' => 'Luxembourg',
        'nl' => 'Netherlands',
        'no' => 'Norway',
        'pl' => 'Poland',
        'pt' => 'Portugal',
        'es' => 'Spain',
        'se' => 'Sweden',
        'ch' => 'Switzerland',
        'gb' => 'United Kingdom',
        'us' => 'United States',
    ];

    /** @var array<int, int> */
    public const array LIMITS = [6, 10, 12, 25];

    /** @var array<string, string> */
    public const array TYPES = [
        'albums' => 'Albums',
        'songs' => 'Songs',
    ];

    public string $country = 'be';

    public int $limit = 10;

    public string $type = 'albums';

    /**
     * Fetch the most played albums or songs for the selected storefront.
     * Unknown select values (e.g. tampered requests) fall back to the defaults.
     *
     * @return array{updated: ?Carbon, items: array<int, array<string, mixed>>, error: ?string}
     */
    #[Computed]
    public function feed(): array
    {
        $country = array_key_exists($this->country, self::COUNTRIES) ? $this->country : 'be';
        $limit = in_array($this->limit, self::LIMITS, true) ? $this->limit : 10;
        $type = array_key_exists($this->type, self::TYPES) ? $this->type : 'albums';

        $url = "https://rss.applemarketingtools.com/api/v2/{$country}/music/most-played/{$limit}/{$type}.json";

        try {
            // The Apple feed regularly answers with a 502/504, so retry a couple of times
            $feed = Http::timeout(10)
                ->retry(3, 500)
                ->get($url)
                ->throw()
                ->json('feed');

            return [
                'updated' => isset($feed['updated']) ? Carbon::parse($feed['updated']) : null,
                'items' => $feed['results'] ?? [],
                'error' => null,
            ];
        } catch (Exception $e) {
            report($e);

            return [
                'updated' => null,
                'items' => [],
                'error' => 'The iTunes feed is not available right now. Please try again later.',
            ];
        }
    }
};
