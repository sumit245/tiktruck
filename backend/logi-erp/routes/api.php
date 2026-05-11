<?php

use App\Http\Controllers\Api\UiSchemaController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1/ui')->group(function (): void {
    Route::get('/mobile/home', [UiSchemaController::class, 'mobileHome']);
    Route::get('/components', [UiSchemaController::class, 'components']);
});
