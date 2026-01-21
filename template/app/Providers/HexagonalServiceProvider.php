<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

// Puertos (Domain)
use App\Domain\Products\Ports\ProductRepository;
use App\Domain\Imports\Ports\ImportBatchRepository;
use App\Domain\Imports\Ports\ImportFailureRepository;

// Adaptadores (Infrastructure)
use App\Infrastructure\Persistence\Eloquent\EloquentProductRepository;
use App\Infrastructure\Persistence\Eloquent\EloquentImportBatchRepository;
use App\Infrastructure\Persistence\Eloquent\EloquentImportFailureRepository;

/**
 * Service Provider para registrar bindings (puertos -> adaptadores).
 *
 * Esto es clave en arquitectura hexagonal:
 * - Application/Domain dependen de interfaces (puertos)
 * - Infrastructure provee implementaciones (adaptadores)
 * - Laravel (IoC) conecta ambos en este "composition root"
 */
final class HexagonalServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Productos
        $this->app->bind(ProductRepository::class, EloquentProductRepository::class);

        // Import/Export batches + auditoría de errores
        $this->app->bind(ImportBatchRepository::class, EloquentImportBatchRepository::class);
        $this->app->bind(ImportFailureRepository::class, EloquentImportFailureRepository::class);
    }
}


