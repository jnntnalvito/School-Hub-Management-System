<?php

use App\Http\Controllers\InformationController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->group(function () {
    Route::get('/information', [InformationController::class, 'index'])->name('information.index');
});
