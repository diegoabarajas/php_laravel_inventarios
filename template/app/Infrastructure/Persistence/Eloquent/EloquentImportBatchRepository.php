<?php

namespace App\Infrastructure\Persistence\Eloquent;

use App\Domain\Imports\ImportBatch;
use App\Domain\Imports\Ports\ImportBatchRepository;
use App\Infrastructure\Persistence\Eloquent\Models\DataBatchModel;

/**
 * Adaptador de salida: batches (import/export) con Eloquent.
 */
final class EloquentImportBatchRepository implements ImportBatchRepository
{
    public function create(ImportBatch $batch): ImportBatch
    {
        DataBatchModel::query()->create([
            'id' => $batch->id,
            'type' => $batch->type,
            'status' => $batch->status,
            'reason' => $batch->reason,
            'file_path' => $batch->filePath,
            'result_path' => $batch->resultPath,
            'total_rows' => $batch->totalRows,
            'processed_rows' => $batch->processedRows,
        ]);

        return $batch;
    }

    public function markProcessing(string $batchId): void
    {
        DataBatchModel::query()->whereKey($batchId)->update([
            'status' => 'processing',
            'reason' => null,
        ]);
    }

    public function markCompleted(string $batchId): void
    {
        DataBatchModel::query()->whereKey($batchId)->update([
            'status' => 'completed',
            'reason' => null,
        ]);
    }

    public function markFailed(string $batchId, string $reason): void
    {
        DataBatchModel::query()->whereKey($batchId)->update([
            'status' => 'failed',
            'reason' => $reason,
        ]);
    }

    public function attachFile(string $batchId, string $filePath): void
    {
        DataBatchModel::query()->whereKey($batchId)->update([
            'file_path' => $filePath,
        ]);
    }

    public function attachResult(string $batchId, string $resultPath): void
    {
        DataBatchModel::query()->whereKey($batchId)->update([
            'result_path' => $resultPath,
        ]);
    }

    public function updateProgress(string $batchId, int $processedRows, ?int $totalRows = null): void
    {
        $update = ['processed_rows' => $processedRows];
        if ($totalRows !== null) {
            $update['total_rows'] = $totalRows;
        }

        DataBatchModel::query()->whereKey($batchId)->update($update);
    }

    public function find(string $batchId): ?ImportBatch
    {
        $model = DataBatchModel::query()->find($batchId);
        if (!$model) {
            return null;
        }

        return new ImportBatch(
            id: (string) $model->id,
            type: (string) $model->type,
            status: (string) $model->status,
            reason: $model->reason ? (string) $model->reason : null,
            filePath: $model->file_path ? (string) $model->file_path : null,
            resultPath: $model->result_path ? (string) $model->result_path : null,
            totalRows: $model->total_rows !== null ? (int) $model->total_rows : null,
            processedRows: $model->processed_rows !== null ? (int) $model->processed_rows : null,
            createdAt: new \DateTimeImmutable($model->created_at),
            updatedAt: new \DateTimeImmutable($model->updated_at),
        );
    }
}


