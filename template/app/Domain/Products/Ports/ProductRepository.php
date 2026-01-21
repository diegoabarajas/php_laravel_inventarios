<?php

namespace App\Domain\Products\Ports;

use App\Domain\Products\Product;

/**
 * Puerto de salida (output port).
 *
 * La aplicación depende de esta interfaz. La infraestructura la implementa.
 */
interface ProductRepository
{
    public function create(Product $product): Product;

    public function update(Product $product): Product;

    public function delete(int $id): void;

    public function findById(int $id): ?Product;

    /**
     * @return array{items: Product[], total:int, per_page:int, current_page:int}
     */
    public function paginate(int $page, int $perPage): array;
}


