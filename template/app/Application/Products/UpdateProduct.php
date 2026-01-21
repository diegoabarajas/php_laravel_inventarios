<?php

namespace App\Application\Products;

use App\Application\Products\DTO\ProductData;
use App\Domain\Products\Product;
use App\Domain\Products\Ports\ProductRepository;
use App\Domain\Products\ValueObjects\ProductCategory;
use App\Domain\Products\ValueObjects\ProductDescription;
use App\Domain\Products\ValueObjects\ProductName;
use App\Domain\Products\ValueObjects\ProductPrice;
use App\Domain\Products\ValueObjects\ProductStock;

/**
 * Caso de uso: actualizar producto.
 */
final class UpdateProduct
{
    public function __construct(private readonly ProductRepository $products) {}

    public function execute(int $id, ProductData $data): Product
    {
        $existing = $this->products->findById($id);
        if (!$existing) {
            throw new \RuntimeException('Producto no encontrado.');
        }

        try {
            $existing->name = new ProductName($data->name);
            $existing->description = new ProductDescription($data->description);
            $existing->price = new ProductPrice($data->price);
            $existing->stock = new ProductStock($data->stock);
            $existing->category = new ProductCategory($data->category);

            return $this->products->update($existing);
        } catch (\InvalidArgumentException $e) {
            throw new \App\Infrastructure\Exceptions\DomainValidationException($e->getMessage(), previous: $e);
        }
    }
}


