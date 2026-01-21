<?php

namespace App\Domain\Products;

use App\Domain\Products\ValueObjects\ProductCategory;
use App\Domain\Products\ValueObjects\ProductDescription;
use App\Domain\Products\ValueObjects\ProductName;
use App\Domain\Products\ValueObjects\ProductPrice;
use App\Domain\Products\ValueObjects\ProductStock;

/**
 * Entidad de dominio.
 *
 * - No conoce Eloquent, Requests, ni Controllers.
 * - Se limita a representar el "Producto" y sus invariantes.
 */
final class Product
{
    public function __construct(
        public readonly ?int $id,
        public ProductName $name,
        public ProductDescription $description,
        public ProductPrice $price,
        public ProductStock $stock,
        public ProductCategory $category,
    ) {}
}


