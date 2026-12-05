<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');    // Change 'welcome' with 'home'
Route::view('contact', 'contact')->name('contact');
Route::view('playground', 'playground')->name('playground');
// New version with prefix() and group()
Route::prefix('admin')->group(function () {
    Route::view('records', 'admin.records.index', [     // Change the uri `'admin/records'` to `'records'`
        'records' => [
            'Queen - <b>Greatest Hits</b>',
            'The Rolling Stones - <em>Sticky Fingers</em>',
            'The Beatles - Abbey Road',
        ],
    ])->name('admin.records');
    Route::livewire('download-covers', 'pages::admin.download-covers')->name('admin.download-covers');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
