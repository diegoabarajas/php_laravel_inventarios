<?php

namespace App\Infrastructure\Persistence\Eloquent;

use App\Domain\Products\Product;
use App\Domain\Products\Ports\ProductRepository;
use App\Domain\Products\ValueObjects\ProductCategory;
use App\Domain\Products\ValueObjects\ProductDescription;
use App\Domain\Products\ValueObjects\ProductName;
use App\Domain\Products\ValueObjects\ProductPrice;
use App\Domain\Products\ValueObjects\ProductStock;
use App\Infrastructure\Persistence\Eloquent\Models\ProductModel;
use Illuminate\Support\Facades\DB;

/**
 * Adaptador de salida: implementación del puerto ProductRepository usando Eloquent.
 */
final class EloquentProductRepository implements ProductRepository
{
    public function create(Product $product): Product
    {
        return DB::transaction(function () use ($product) {
            $model = ProductModel::query()->create([
                'name' => $product->name->value,
                'description' => $product->description->value,
                'price' => $product->price->value,
                'stock' => $product->stock->value,
                'category' => $product->category->value,
            ]);

            return $this->toDomain($model);
        });
    }

    public function update(Product $product): Product
    {
        return DB::transaction(function () use ($product) {
            $model = ProductModel::query()->findOrFail($product->id);
            $model->fill([
                'name' => $product->name->value,
                'description' => $product->description->value,
                'price' => $product->price->value,
                'stock' => $product->stock->value,
                'category' => $product->category->value,
            ]);
            $model->save();

            return $this->toDomain($model);
        });
    }

    public function delete(int $id): void
    {
        ProductModel::query()->whereKey($id)->delete();
    }

    public function findById(int $id): ?Product
    {
        $model = ProductModel::query()->find($id);
        return $model ? $this->toDomain($model) : null;
    }

    public function paginate(int $page, int $perPage): array
    {
        $paginator = ProductModel::query()
            ->orderByDesc('id')
            ->paginate(perPage: $perPage, page: $page);

        $items = [];
        foreach ($paginator->items() as $model) {
            $items[] = $this->toDomain($model);
        }

        return [
            'items' => $items,
            'total' => $paginator->total(),
            'per_page' => $paginator->perPage(),
            'current_page' => $paginator->currentPage(),
        ];
    }

    private function toDomain(ProductModel $model): Product
    {
        return new Product(
            id: (int) $model->id,
            name: new ProductName((string) $model->name),
            description: new ProductDescription((string) $model->description),
            price: new ProductPrice((string) $model->price),
            stock: new ProductStock((int) $model->stock),
            category: new ProductCategory((string) $model->category),
        );
    }
}


