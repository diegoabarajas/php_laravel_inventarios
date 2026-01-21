<?php

namespace App\Jobs;

use App\Domain\Imports\Ports\ImportBatchRepository;
use App\Infrastructure\ImportExport\Products\ProductsImport;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

/**
 * Job: procesa importación de productos.
 *
 * Estrategia:
 * - Marca batch "processing"
 * - Ejecuta import con chunking (Laravel Excel)
 * - Los errores de validación se registran en tabla import_failures
 * - Marca batch "completed" o "failed"
 */
final class ProcessProductsImportJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public readonly string $batchId) {}

    public function handle(ImportBatchRepository $batches): void
    {
        $batch = $batches->find($this->batchId);
        if (!$batch) {
            // Nada que hacer.
            return;
        }

        $batches->markProcessing($this->batchId);

        try {
            if (!$batch->filePath || !Storage::disk('local')->exists($batch->filePath)) {
                throw new \RuntimeException('Archivo de importación no encontrado.');
            }

            // Importación con chunking, headings y validación.
            Excel::import(new ProductsImport($this->batchId), $batch->filePath, 'local');

            $batches->markCompleted($this->batchId);
        } catch (\Throwable $e) {
            $batches->markFailed($this->batchId, $e->getMessage());
            throw $e; // para reintentos/monitoring
        }
    }
}


