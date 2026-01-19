<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


Route::group(['prefix' => 'export-csv'], function () {
    Route::get('/', 'App\Http\Controllers\ExportCSV@index')->name('export-csv.index');
    Route::get('/download', 'App\Http\Controllers\ExportCSV@download')->name('export-csv.download');
});

require __DIR__.'/settings.php';
