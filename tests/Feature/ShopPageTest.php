<?php

use App\Models\Genre;
use App\Models\Record;
use Livewire\Livewire;

/**
 * Create a genre with one record priced at € 20 so the shop has data to filter on.
 */
function createJazzRecord(): Genre
{
    $genre = Genre::create(['name' => 'jazz']);
    Record::create([
        'genre_id' => $genre->id,
        'artist' => 'Miles Davis',
        'title' => 'Kind of Blue',
        'mb_id' => '11111111-2222-3333-4444-555555555555',
        'price' => 20,
    ]);

    return $genre;
}

test('the no records message names the search term, selected genre and maximum price', function () {
    $genre = createJazzRecord();

    Livewire::test('pages::shop')
        ->set('genre', (string) $genre->id)
        ->set('filter', 'Beatles')
        ->assertSeeHtml("with <b>'Beatles'</b>")
        ->assertSeeHtml('in the genre <b>Jazz</b>')
        ->assertSeeHtml("with a price of <b>€\u{00A0}20,00</b> or less");
});

test('the no records message leaves out the genre when all genres are selected', function () {
    createJazzRecord();

    Livewire::test('pages::shop')
        ->set('filter', 'Beatles')
        ->assertSeeHtml("with a price of <b>€\u{00A0}20,00</b> or less")
        ->assertDontSee('in the genre');
});
