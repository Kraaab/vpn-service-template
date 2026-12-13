<?php

use App\Http\Controllers\KitController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

if (app()->environment('local', 'testing')) {
    Route::get('/ui-kit/{section?}', KitController::class)->name('kit');
}
