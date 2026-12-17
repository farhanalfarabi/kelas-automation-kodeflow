<?php

use App\Http\Controllers\MidtransWebhookController;
use Illuminate\Support\Facades\Route;

Route::get('/webhook/midtrans', [MidtransWebhookController::class, 'health'])->name('webhook.midtrans.health');
Route::post('/webhook/midtrans', [MidtransWebhookController::class, 'handle'])->name('webhook.midtrans.handle');
