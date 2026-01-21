<?php

namespace App\Interfaces\Http\Api\V1\Products;

use App\Interfaces\Http\Api\V1\Shared\ApiController;
use App\Application\Exports\StartProductsExport;
use App\Application\Imports\GetBatchStatus;
use App\Domain\Imports\Ports\ImportBatchRepository;
use App\Jobs\ProcessProductsExportJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Endpoints de exportación de productos.
 *
 * - POST /api/v1/products/export { format: csv|xlsx }
 * - GET  /api/v1/products/export/{batchId}
 * - GET  /api/v1/products/export/{batchId}/download
 */
final class ProductExportController extends ApiController
{
    public function start(Request $request, StartProductsExport $start)
    {
        $data = $request->validate([
            'format' => ['required', 'in:csv,xlsx'],
        ]);

        $batchId = $start->execute($data['format']);

        ProcessProductsExportJob::dispatch($batchId)->onQueue('exports');

        return response()->json([
            'batch_id' => $batchId,
            'status_url' => url("/api/v1/products/export/{$batchId}"),
            'download_url' => url("/api/v1/products/export/{$batchId}/download"),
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

    public function download(string $batchId, ImportBatchRepository $batches)
    {
        $batch = $batches->find($batchId);
        if (!$batch) {
            return $this->error('Batch no encontrado.', 404);
        }
        if ($batch->status !== 'completed') {
            return $this->error('El export aún no está listo.', 409, ['status' => $batch->status]);
        }
        if (!$batch->resultPath) {
            return $this->error('El export no tiene archivo de salida.', 500);
        }
        if (!Storage::disk('local')->exists($batch->resultPath)) {
            return $this->error('Archivo no encontrado en storage.', 404);
        }

        return Storage::disk('local')->download($batch->resultPath);
    }
}


