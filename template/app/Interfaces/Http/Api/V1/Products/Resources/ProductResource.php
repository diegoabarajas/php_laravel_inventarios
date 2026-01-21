<?php

namespace App\Interfaces\Http\Api\V1\Products\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Domain\Products\Product;

/**
 * Resource para exponer un Product (dominio) como JSON.
 *
 * @mixin Product
 */
final class ProductResource extends JsonResource
{
    public function toArray($request): array
    {
        /** @var Product $p */
        $p = $this->resource;

        return [
            'id' => $p->id,
            'name' => $p->name->value,
            'description' => $p->description->value,
            'price' => $p->price->value,
            'stock' => $p->stock->value,
            'category' => $p->category->value,
        ];
    }
}


