<?php

use App\Http\Controllers\KitController;
use Illuminate\Support\Facades\Route;

if (app()->environment('local', 'testing')) {
    Route::redirect('/', '/ui-kit');
    Route::get('/ui-kit/{section?}', KitController::class)->name('kit');
}
