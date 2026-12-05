<?php

use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Sleep;
use Livewire\Livewire;

/**
 * @return array{feed: array{updated: string, results: array<int, array<string, mixed>>}}
 */
function itunesFeed(string $artistName, string $name): array
{
    return [
        'feed' => [
            'updated' => 'Sat, 5 Dec 2026 15:20:20 +0000',
            'results' => [[
                'id' => '6842044292',
                'artistName' => $artistName,
                'name' => $name,
                'releaseDate' => '2026-12-04',
                'artworkUrl100' => 'https://is1-ssl.mzstatic.com/image/thumb/cover.jpg/100x100bb.jpg',
                'genres' => [['name' => 'Music'], ['name' => 'Pop']],
                'url' => 'https://music.apple.com/be/album/6842044292',
            ]],
        ],
    ];
}

test('the itunes page shows the top 10 belgian albums by default', function () {
    Http::preventStrayRequests();
    Http::fake([
        'rss.applemarketingtools.com/api/v2/be/music/most-played/10/albums.json' => Http::response(itunesFeed('Pommelien Thijs', 'Wachten op Gedoe')),
    ]);

    $response = $this->get(route('itunes'));

    $response->assertOk()
        ->assertSee('Pommelien Thijs')
        ->assertSee('Wachten op Gedoe')
        ->assertSee('Last updated: December 05 2026')
        ->assertSee('https://is1-ssl.mzstatic.com/image/thumb/cover.jpg/300x300bb.jpg');
});

test('the itunes page loads the feed for the selected country, limit and type', function () {
    Http::preventStrayRequests();
    Http::fake([
        'rss.applemarketingtools.com/api/v2/be/music/most-played/10/albums.json' => Http::response(itunesFeed('Belgian Artist', 'Belgian Album')),
        'rss.applemarketingtools.com/api/v2/nl/music/most-played/6/songs.json' => Http::response(itunesFeed('Dutch Artist', 'Dutch Song')),
    ]);

    Livewire::test('pages::itunes')
        ->set('country', 'nl')
        ->set('limit', 6)
        ->set('type', 'songs')
        ->assertSee('Dutch Song')
        ->assertSee('Top 6 songs - Netherlands');
});

test('the itunes page falls back to the default feed for unknown select values', function () {
    Http::preventStrayRequests();
    Http::fake([
        'rss.applemarketingtools.com/api/v2/be/music/most-played/10/albums.json' => Http::response(itunesFeed('Belgian Artist', 'Belgian Album')),
    ]);

    Livewire::test('pages::itunes')
        ->set('country', '../../evil')
        ->set('limit', 999)
        ->set('type', 'podcasts')
        ->assertSee('Belgian Album');
});

test('the itunes page shows an error message when the feed is unavailable', function () {
    Exceptions::fake();
    Sleep::fake();
    Http::preventStrayRequests();
    Http::fake([
        'rss.applemarketingtools.com/api/v2/be/music/most-played/10/albums.json' => Http::response('Gateway Time-out', 504),
    ]);

    $response = $this->get(route('itunes'));

    $response->assertOk()
        ->assertSee('The iTunes feed is not available right now. Please try again later.');
    Exceptions::assertReported(RequestException::class);
});
