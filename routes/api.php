<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\GambarUploadController;

Route::get('ping', fn () => response()->json(['ok' => true]));
// upload gambar controller
Route::prefix('v1')->group(function () {
    Route::post('gambars/upload', [GambarUploadController::class, 'store']);
    Route::get('gambars/{id}', [GambarUploadController::class, 'show']);
    Route::delete('gambars/{id}', [GambarUploadController::class, 'destroy']);
});
