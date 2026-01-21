<?php

namespace App\Application\Exports;

use App\Domain\Imports\ImportBatch;
use App\Domain\Imports\Ports\ImportBatchRepository;
use Illuminate\Support\Str;

/**
 * Caso de uso: iniciar exportación de productos.
 */
final class StartProductsExport
{
    public function __construct(private readonly ImportBatchRepository $batches) {}

    public function execute(string $format): string
    {
        $now = new \DateTimeImmutable('now');
        $id = (string) Str::uuid();

        // Guardamos el formato dentro del result_path (placeholder); el Job lo completará.
        $resultPath = "exports/products_{$id}.{$format}";

        $batch = new ImportBatch(
            id: $id,
            type: 'products_export',
            status: 'queued',
            reason: null,
            filePath: null,
            resultPath: $resultPath,
            totalRows: null,
            processedRows: null,
            createdAt: $now,
            updatedAt: $now,
        );

        $this->batches->create($batch);

        return $id;
    }
}


