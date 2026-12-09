<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MarksheetController;

Route::get('/', [MarksheetController::class, 'create']);

Route::get('/marksheet/create',
    [MarksheetController::class, 'create']
);

Route::post('/marksheet/store',
    [MarksheetController::class, 'store']
)->name('marksheet.store');

Route::get('/marksheet/{id}',
    [MarksheetController::class, 'show']
)->name('marksheet.show');