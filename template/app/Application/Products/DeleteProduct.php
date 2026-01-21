<?php

namespace App\Application\Products;

use App\Domain\Products\Ports\ProductRepository;

/**
 * Caso de uso: eliminar producto.
 */
final class DeleteProduct
{
    public function __construct(private readonly ProductRepository $products) {}

    public function execute(int $id): void
    {
        $existing = $this->products->findById($id);
        if (!$existing) {
            throw new \RuntimeException('Producto no encontrado.');
        }

        $this->products->delete($id);
    }
}


