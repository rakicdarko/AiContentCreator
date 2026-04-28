<?php

use App\Http\Controllers\ReceiptController;
use Illuminate\Support\Facades\Route;

Route::post('/receipts', [ReceiptController::class, 'store']);

Route::post('/receipts/ai/metadata', [ReceiptController::class, 'generateMetadata']);

Route::get('/receipts', [ReceiptController::class, 'index']);

Route::get('/receipts/{id}', [ReceiptController::class, 'show'])
    ->whereNumber('id');
