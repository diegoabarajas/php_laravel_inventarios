<?php

namespace App\Domain\Imports\Ports;

use App\Domain\Imports\ImportBatch;

interface ImportBatchRepository
{
    public function create(ImportBatch $batch): ImportBatch;

    public function markProcessing(string $batchId): void;

    public function markCompleted(string $batchId): void;

    public function markFailed(string $batchId, string $reason): void;

    public function attachFile(string $batchId, string $filePath): void;

    public function attachResult(string $batchId, string $resultPath): void;

    public function updateProgress(string $batchId, int $processedRows, ?int $totalRows = null): void;

    public function find(string $batchId): ?ImportBatch;
}


