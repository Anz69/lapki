<?php

use App\Http\Controllers\MiniAppController;
use App\Http\Controllers\TelegramWebhookController;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;

Route::get('/', MiniAppController::class)->middleware('telegram.webapp');
Route::post('/telegram/webhook', TelegramWebhookController::class)->name('telegram.webhook');
Route::get('/brand/{image}', function (string $image) {
    abort_unless(in_array($image, ['лапки.png', 'Котик.png'], true), 404);

    $path = base_path($image);
    abort_unless(File::exists($path), 404);

    return response()->file($path);
});
