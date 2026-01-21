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
 * Caso de uso: crear producto.
 */
final class CreateProduct
{
    public function __construct(private readonly ProductRepository $products) {}

    public function execute(ProductData $data): Product
    {
        try {
            // Convertimos primitivas a Value Objects (reglas del dominio).
            $product = new Product(
                id: null,
                name: new ProductName($data->name),
                description: new ProductDescription($data->description),
                price: new ProductPrice($data->price),
                stock: new ProductStock($data->stock),
                category: new ProductCategory($data->category),
            );

            return $this->products->create($product);
        } catch (\InvalidArgumentException $e) {
            // Mapeamos validaciones del dominio a excepción de aplicación/infra.
            throw new \App\Infrastructure\Exceptions\DomainValidationException($e->getMessage(), previous: $e);
        }
    }
}


