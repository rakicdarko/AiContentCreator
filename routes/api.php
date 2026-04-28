<?php

use App\Http\Controllers\ReceiptController;
use Illuminate\Support\Facades\Route;

Route::prefix('receipts')->group(function (): void {
    Route::post('/', [ReceiptController::class, 'store']);
    Route::get('/', [ReceiptController::class, 'index']);
    Route::get('/{id}', [ReceiptController::class, 'show'])->whereNumber('id');
    Route::put('/{id}', [ReceiptController::class, 'update'])->whereNumber('id');
    Route::delete('/{id}', [ReceiptController::class, 'destroy'])->whereNumber('id');
});
