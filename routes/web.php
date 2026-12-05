<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');    // Change 'welcome' with 'home'
Route::livewire('shop', 'pages::shop')->name('shop');
Route::livewire('itunes', 'pages::itunes')->name('itunes');
Route::view('contact', 'contact')->name('contact');
Route::view('playground', 'playground')->name('playground');
// New version with prefix() and group()
Route::prefix('admin')->group(function () {
    Route::livewire('records', 'pages::demo')->name('admin.records');
    Route::livewire('download-covers', 'pages::admin.download-covers')->name('admin.download-covers');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
