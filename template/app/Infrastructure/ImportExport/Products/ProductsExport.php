<?php

namespace App\Infrastructure\ImportExport\Products;

use App\Infrastructure\Persistence\Eloquent\Models\ProductModel;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldQueue;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

/**
 * Export masivo de productos.
 *
 * - FromQuery permite que la librería haga streaming/chunks.
 * - ShouldQueue permite que se ejecute en background.
 */
final class ProductsExport implements FromQuery, WithHeadings, WithMapping, ShouldQueue
{
    public function query()
    {
        return ProductModel::query()
            ->select(['id', 'name', 'description', 'price', 'stock', 'category'])
            ->orderBy('id');
    }

    public function headings(): array
    {
        return ['id', 'name', 'description', 'price', 'stock', 'category'];
    }

    public function map($row): array
    {
        return [
            $row->id,
            $row->name,
            $row->description,
            $row->price,
            $row->stock,
            $row->category,
        ];
    }
}


