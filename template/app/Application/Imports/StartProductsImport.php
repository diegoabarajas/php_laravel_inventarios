<?php

namespace App\Application\Imports;

use App\Domain\Imports\ImportBatch;
use App\Domain\Imports\Ports\ImportBatchRepository;
use Illuminate\Support\Str;

/**
 * Caso de uso: iniciar importación de productos.
 *
 * Nota: el procesamiento se hace async (Job). Aquí solo registramos el batch.
 */
final class StartProductsImport
{
    public function __construct(private readonly ImportBatchRepository $batches) {}

    public function execute(string $filePath): string
    {
        $now = new \DateTimeImmutable('now');
        $id = (string) Str::uuid();

        $batch = new ImportBatch(
            id: $id,
            type: 'products_import',
            status: 'queued',
            reason: null,
            filePath: $filePath,
            resultPath: null,
            totalRows: null,
            processedRows: null,
            createdAt: $now,
            updatedAt: $now,
        );

        $this->batches->create($batch);

        return $id;
    }
}


