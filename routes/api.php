<?php

use App\Http\Controllers\Api\StatusController;
use App\Http\Controllers\MapController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web'])->group(function () {
    Route::get('/agencies', [MapController::class, 'getAgenciesApi'])->name('api.agencies');
    Route::get('/status', [StatusController::class, 'index'])->name('api.status');
});
