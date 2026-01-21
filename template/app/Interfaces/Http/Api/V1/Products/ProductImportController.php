<?php

namespace App\Interfaces\Http\Api\V1\Products;

use App\Interfaces\Http\Api\V1\Shared\ApiController;
use App\Application\Imports\StartProductsImport;
use App\Application\Imports\GetBatchStatus;
use App\Jobs\ProcessProductsImportJob;
use Illuminate\Http\Request;

/**
 * Endpoints de importación de productos.
 *
 * - POST /api/v1/products/import (multipart file)
 * - GET  /api/v1/products/import/{batchId}
 */
final class ProductImportController extends ApiController
{
    public function start(Request $request, StartProductsImport $start)
    {
        $validated = $request->validate([
            'file' => ['required', 'file', 'max:51200'], // 50MB
        ]);

        // Guardamos archivo en storage/app/imports
        $path = $validated['file']->store('imports');

        $batchId = $start->execute($path);

        // Procesamiento asíncrono
        ProcessProductsImportJob::dispatch($batchId)->onQueue('imports');

        return response()->json([
            'batch_id' => $batchId,
            'status_url' => url("/api/v1/products/import/{$batchId}"),
        ], 202);
    }

    public function status(string $batchId, GetBatchStatus $status)
    {
        try {
            return response()->json($status->execute($batchId));
        } catch (\RuntimeException $e) {
            return $this->error($e->getMessage(), 404);
        }
    }
}


