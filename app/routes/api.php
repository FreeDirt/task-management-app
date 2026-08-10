<?php

use App\Http\Controllers\Api\ProjectController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| Client Project Tracker REST API
| All routes are prefixed with /api automatically.
*/

Route::prefix('projects')->group(function () {
    Route::get('/',         [ProjectController::class, 'index']);
    Route::get('/{id}',    [ProjectController::class, 'show']);
    Route::post('/',        [ProjectController::class, 'store']);
    Route::put('/{id}',    [ProjectController::class, 'update']);
    Route::delete('/{id}', [ProjectController::class, 'destroy']);
});
