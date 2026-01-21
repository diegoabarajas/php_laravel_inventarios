<?php

namespace App\Application\Products;

use App\Domain\Products\Ports\ProductRepository;
use App\Domain\Products\Product;

/**
 * Caso de uso: obtener 1 producto por id.
 */
final class GetProduct
{
    public function __construct(private readonly ProductRepository $products) {}

    public function execute(int $id): Product
    {
        $product = $this->products->findById($id);
        if (!$product) {
            throw new \RuntimeException('Producto no encontrado.');
        }

        return $product;
    }
}


