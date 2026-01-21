<?php

namespace App\Jobs;

use App\Domain\Imports\Ports\ImportBatchRepository;
use App\Infrastructure\ImportExport\Products\ProductsExport;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Excel as ExcelFormat;

/**
 * Job: procesa exportación masiva.
 *
 * Se guarda el archivo en storage/app/exports/.
 */
final class ProcessProductsExportJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public readonly string $batchId) {}

    public function handle(ImportBatchRepository $batches): void
    {
        $batch = $batches->find($this->batchId);
        if (!$batch) {
            return;
        }

        $batches->markProcessing($this->batchId);

        try {
            if (!$batch->resultPath) {
                throw new \RuntimeException('No se definió result_path para export.');
            }

            $ext = strtolower(pathinfo($batch->resultPath, PATHINFO_EXTENSION));
            $writerType = $ext === 'csv' ? ExcelFormat::CSV : ExcelFormat::XLSX;

            // La export usa query (stream/chunk) para volúmenes grandes.
            Excel::store(new ProductsExport(), $batch->resultPath, 'local', $writerType);

            $batches->markCompleted($this->batchId);
        } catch (\Throwable $e) {
            $batches->markFailed($this->batchId, $e->getMessage());
            throw $e;
        }
    }
}


