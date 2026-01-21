<?php

namespace App\Application\Imports;

use App\Domain\Imports\Ports\ImportBatchRepository;
use App\Domain\Imports\Ports\ImportFailureRepository;

/**
 * Caso de uso: consultar estado de import/export.
 */
final class GetBatchStatus
{
    public function __construct(
        private readonly ImportBatchRepository $batches,
        private readonly ImportFailureRepository $failures,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function execute(string $batchId): array
    {
        $batch = $this->batches->find($batchId);
        if (!$batch) {
            throw new \RuntimeException('Batch no encontrado.');
        }

        $failureList = $this->failures->listByBatch($batchId, 50);
        $failures = [];
        foreach ($failureList as $f) {
            $failures[] = [
                'row_number' => $f->rowNumber,
                'errors' => $f->errors,
                'raw_row' => $f->rawRow,
                'created_at' => $f->createdAt->format(DATE_ATOM),
            ];
        }

        return [
            'id' => $batch->id,
            'type' => $batch->type,
            'status' => $batch->status,
            'reason' => $batch->reason,
            'file_path' => $batch->filePath,
            'result_path' => $batch->resultPath,
            'total_rows' => $batch->totalRows,
            'processed_rows' => $batch->processedRows,
            'created_at' => $batch->createdAt->format(DATE_ATOM),
            'updated_at' => $batch->updatedAt->format(DATE_ATOM),
            'failures_preview' => $failures,
        ];
    }
}


