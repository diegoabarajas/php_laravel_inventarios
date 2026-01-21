<?php

use Illuminate\Support\Facades\Route;
use App\Interfaces\Http\Api\V1\Auth\AuthController;
use App\Interfaces\Http\Api\V1\Products\ProductController;
use App\Interfaces\Http\Api\V1\Products\ProductImportController;
use App\Interfaces\Http\Api\V1\Products\ProductExportController;

/*
|--------------------------------------------------------------------------
| API Routes (versioned)
|--------------------------------------------------------------------------
|
| Mantener el versionado desde el inicio evita “romper” clientes.
| Todo lo de esta prueba vive en /api/v1/...
|
*/

Route::prefix('v1')->group(function () {
    // Auth (tokens)
    Route::prefix('auth')->group(function () {
        Route::post('/register', [AuthController::class, 'register']);
        Route::post('/login', [AuthController::class, 'login']);

        Route::middleware('auth:sanctum')->group(function () {
            Route::post('/logout', [AuthController::class, 'logout']);
            Route::get('/me', [AuthController::class, 'me']);
        });
    });

    // Productos (protegido)
    Route::middleware('auth:sanctum')->group(function () {
        Route::apiResource('products', ProductController::class);

        // Importación / exportación (grandes volúmenes)
        Route::post('products/import', [ProductImportController::class, 'start']);
        Route::get('products/import/{batchId}', [ProductImportController::class, 'status']);

        Route::post('products/export', [ProductExportController::class, 'start']);
        Route::get('products/export/{batchId}', [ProductExportController::class, 'status']);
        Route::get('products/export/{batchId}/download', [ProductExportController::class, 'download']);
    });
});


