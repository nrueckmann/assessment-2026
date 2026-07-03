<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Interview\LaravelClientNotes\Http\Controllers\ClientNoteController;

Route::prefix('api')->group(function (): void {
    Route::get('clients/{client}/notes', [ClientNoteController::class, 'index']);
    Route::post('clients/{client}/notes', [ClientNoteController::class, 'store']);
    Route::patch('clients/{client}/notes/{note}', [ClientNoteController::class, 'update']);
});
