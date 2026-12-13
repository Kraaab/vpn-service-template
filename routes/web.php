<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DownloadController;
use App\Http\Controllers\KitController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SocialAuthController;
use App\Http\Controllers\VerificationController;
use Illuminate\Support\Facades\Route;

Route::get('/robots.txt', [SearchController::class, 'robots'])->withoutMiddleware('web');
Route::get('/sitemap.xml', [SearchController::class, 'sitemap'])->withoutMiddleware('web')->name('sitemap');

Route::view('/', 'home')->name('home');

Route::get('/download/{platform}', [DownloadController::class, 'show'])
    ->whereIn('platform', array_keys(config('downloads')))->name('download.show');
Route::get('/download/{platform}/file', [DownloadController::class, 'file'])
    ->whereIn('platform', array_keys(config('downloads')))->name('download.file');

if (app()->environment('local', 'testing')) {
    Route::get('/ui-kit/{section?}', KitController::class)->name('kit');
}

foreach (config('documents') as $slug => $document) {
    Route::view('/'.$slug, 'document', ['document' => $document])->name('documents.'.$slug);
}

// Apple posts from a different site. Preserve the existing SameSite=Lax session for the GET callback.
Route::post('/auth/apple/callback', [SocialAuthController::class, 'relayApple'])
    ->withoutMiddleware('web')->middleware('throttle:30,1,apple');

Route::middleware('guest')->group(function (): void {
    Route::get('/auth/{provider}', [SocialAuthController::class, 'start'])
        ->whereIn('provider', ['google', 'apple'])->middleware('throttle:15,1,social')->name('social.start');
    Route::get('/auth/{provider}/callback', [SocialAuthController::class, 'callback'])
        ->whereIn('provider', ['google', 'apple'])->middleware('throttle:15,1,callback')->name('social.callback');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1,login')->name('login');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1,register')->name('register');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/email/verify', [VerificationController::class, 'notice'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [VerificationController::class, 'verify'])
        ->middleware(['signed', 'throttle:10,1,verify'])->name('verification.verify');
    Route::post('/email/resend', [VerificationController::class, 'resend'])
        ->middleware('throttle:3,1,resend')->name('verification.send');

    Route::middleware('verified')->group(function (): void {
        Route::view('/account', 'account')->name('account');
        Route::view('/account/devices', 'account')->name('devices');
    });
});

Route::post('/forgot-password', [PasswordController::class, 'send'])->middleware('throttle:5,1,forgot')->name('password.email');
Route::get('/reset-password/{token}', [PasswordController::class, 'open'])->middleware('throttle:10,1,open')->name('password.reset');
Route::post('/reset-password', [PasswordController::class, 'update'])->middleware('throttle:5,1,reset')->name('password.update');

Route::fallback(fn () => response()->view('errors.404', [], 404));
