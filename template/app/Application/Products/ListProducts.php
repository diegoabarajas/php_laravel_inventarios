<?php

namespace App\Application\Products;

use App\Domain\Products\Ports\ProductRepository;

/**
 * Caso de uso: listar productos paginados.
 */
final class ListProducts
{
    public function __construct(private readonly ProductRepository $products) {}

    /**
     * @return array{items: \App\Domain\Products\Product[], total:int, per_page:int, current_page:int}
     */
    public function execute(int $page, int $perPage): array
    {
        return $this->products->paginate($page, $perPage);
    }
}


