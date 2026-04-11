<?php

use App\Http\Controllers\TelegramWebhookController;

Route::match(['get', 'post'], '/telegram/webhook', [TelegramWebhookController::class, 'handle'])
    ->middleware('verify.telegram');

Route::match(['get', 'post'], '/telegram/fil/webhook', [TelegramWebhookController::class, 'handle'])
    ->middleware('verify.telegram');
