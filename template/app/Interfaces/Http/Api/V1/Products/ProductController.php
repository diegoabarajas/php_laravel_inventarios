<?php

namespace App\Interfaces\Http\Api\V1\Products;

use App\Interfaces\Http\Api\V1\Shared\ApiController;
use App\Interfaces\Http\Api\V1\Products\Requests\StoreProductRequest;
use App\Interfaces\Http\Api\V1\Products\Requests\UpdateProductRequest;
use App\Interfaces\Http\Api\V1\Products\Resources\ProductResource;
use App\Application\Products\DTO\ProductData;
use App\Application\Products\CreateProduct;
use App\Application\Products\DeleteProduct;
use App\Application\Products\GetProduct;
use App\Application\Products\ListProducts;
use App\Application\Products\UpdateProduct;
use Illuminate\Http\Request;
use App\Interfaces\Http\Api\V1\Shared\ExceptionMapper;

/**
 * Adaptador de entrada HTTP: CRUD de productos.
 *
 * Nota: este controller SOLO orquesta:
 * - valida request
 * - llama casos de uso
 * - devuelve resources
 */
final class ProductController extends ApiController
{
    public function index(Request $request, ListProducts $list)
    {
        try {
            $page = (int) ($request->query('page', 1));
            $perPage = (int) ($request->query('per_page', 15));
            $perPage = max(1, min(100, $perPage)); // hard limit para evitar abusos

            $result = $list->execute($page, $perPage);

            return response()->json([
                'data' => ProductResource::collection($result['items']),
                'meta' => [
                    'total' => $result['total'],
                    'per_page' => $result['per_page'],
                    'current_page' => $result['current_page'],
                ],
            ]);
        } catch (\Throwable $e) {
            return ExceptionMapper::toResponse($e);
        }
    }

    public function store(StoreProductRequest $request, CreateProduct $create)
    {
        try {
            $data = $request->validated();

            $product = $create->execute(new ProductData(
                name: $data['name'],
                description: (string) ($data['description'] ?? ''),
                price: (string) $data['price'],
                stock: (int) $data['stock'],
                category: $data['category'],
            ));

            return (new ProductResource($product))
                ->response()
                ->setStatusCode(201);
        } catch (\Throwable $e) {
            return ExceptionMapper::toResponse($e);
        }
    }

    public function show(int $product, GetProduct $get)
    {
        try {
            $p = $get->execute($product);
            return new ProductResource($p);
        } catch (\Throwable $e) {
            // para show mapeamos "no encontrado" a 404 si coincide el mensaje
            if ($e instanceof \RuntimeException && $e->getMessage() === 'Producto no encontrado.') {
                return $this->error($e->getMessage(), 404);
            }
            return ExceptionMapper::toResponse($e);
        }
    }

    public function update(UpdateProductRequest $request, int $product, UpdateProduct $update)
    {
        try {
            $data = $request->validated();

            $p = $update->execute($product, new ProductData(
                name: $data['name'],
                description: (string) ($data['description'] ?? ''),
                price: (string) $data['price'],
                stock: (int) $data['stock'],
                category: $data['category'],
            ));
            return new ProductResource($p);
        } catch (\Throwable $e) {
            if ($e instanceof \RuntimeException && $e->getMessage() === 'Producto no encontrado.') {
                return $this->error($e->getMessage(), 404);
            }
            return ExceptionMapper::toResponse($e);
        }
    }

    public function destroy(int $product, DeleteProduct $delete)
    {
        try {
            $delete->execute($product);
            return response()->json([], 204);
        } catch (\Throwable $e) {
            if ($e instanceof \RuntimeException && $e->getMessage() === 'Producto no encontrado.') {
                return $this->error($e->getMessage(), 404);
            }
            return ExceptionMapper::toResponse($e);
        }
    }
}


