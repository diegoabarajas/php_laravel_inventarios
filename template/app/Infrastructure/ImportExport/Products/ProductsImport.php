<?php

namespace App\Infrastructure\ImportExport\Products;

use App\Application\Products\CreateProduct;
use App\Application\Products\DTO\ProductData;
use App\Domain\Imports\Ports\ImportBatchRepository;
use App\Domain\Imports\Ports\ImportFailureRepository;
use App\Domain\Imports\ImportFailure;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Validators\Failure;
use Illuminate\Support\Collection;

/**
 * Importador de productos con chunking.
 *
 * Columnas esperadas (heading row):
 * - name
 * - description
 * - price
 * - stock
 * - category
 */
final class ProductsImport implements ToCollection, WithHeadingRow, WithChunkReading, WithValidation, SkipsOnFailure
{
    use SkipsFailures;

    public function __construct(private readonly string $batchId) {}

    public function chunkSize(): int
    {
        // Ajustable: 1000 suele ser un buen balance.
        return 1000;
    }

    public function rules(): array
    {
        return [
            '*.name' => ['required', 'string', 'max:255'],
            '*.description' => ['nullable', 'string', 'max:2000'],
            '*.price' => ['required', 'numeric', 'min:0'],
            '*.stock' => ['required', 'integer', 'min:0'],
            '*.category' => ['required', 'string', 'max:100'],
        ];
    }

    public function collection(Collection $rows): void
    {
        /** @var CreateProduct $create */
        $create = app(CreateProduct::class);
        /** @var ImportBatchRepository $batches */
        $batches = app(ImportBatchRepository::class);

        // Progreso best-effort
        $batch = $batches->find($this->batchId);
        $processed = ($batch?->processedRows ?? 0) + $rows->count();
        $batches->updateProgress($this->batchId, $processed);

        foreach ($rows as $row) {
            // Normalizamos claves (por si vienen con espacios)
            $name = (string) ($row['name'] ?? '');
            $description = (string) ($row['description'] ?? '');
            $price = (string) ($row['price'] ?? '0');
            $stock = (int) ($row['stock'] ?? 0);
            $category = (string) ($row['category'] ?? '');

            // Si una fila ya falló validación, SkipsFailures la omitirá automáticamente
            // antes de llegar aquí.
            $create->execute(new ProductData(
                name: $name,
                description: $description,
                price: $price,
                stock: $stock,
                category: $category,
            ));
        }
    }

    /**
     * Hook de Laravel Excel: captura fallos de validación y los persistimos.
     */
    public function onFailure(Failure ...$failures): void
    {
        /** @var ImportFailureRepository $failureRepo */
        $failureRepo = app(ImportFailureRepository::class);

        foreach ($failures as $failure) {
            $failureRepo->log(new ImportFailure(
                batchId: $this->batchId,
                rowNumber: (int) $failure->row(),
                errors: (array) $failure->errors(),
                rawRow: (array) $failure->values(),
                createdAt: Carbon::now()->toDateTimeImmutable(),
            ));
        }
    }
}


