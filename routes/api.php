<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\RekapKknController;

Route::get('/rekap', [RekapKknController::class, 'index']);

Route::prefix('rekap/kkn')->group(function () {
    Route::get('/layak', [RekapKknController::class, 'layak']);
    Route::get('/tidak-layak', [RekapKknController::class, 'tidakLayak']);
});