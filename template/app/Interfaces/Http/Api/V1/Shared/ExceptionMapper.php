<?php

namespace App\Interfaces\Http\Api\V1\Shared;

use App\Infrastructure\Exceptions\DomainValidationException;
use Illuminate\Validation\ValidationException;

/**
 * Mapper simple para convertir excepciones en respuestas JSON de API.
 *
 * Nota: Laravel también tiene Handler global, pero aquí lo mantenemos explícito
 * para que sea fácil de entender en la prueba.
 */
final class ExceptionMapper
{
    public static function toResponse(\Throwable $e)
    {
        if ($e instanceof ValidationException) {
            return response()->json([
                'message' => 'Validation error.',
                'errors' => $e->errors(),
            ], 422);
        }

        if ($e instanceof DomainValidationException) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        }

        if ($e instanceof \RuntimeException) {
            // En casos de negocio como "no encontrado"
            return response()->json(['message' => $e->getMessage()], 400);
        }

        return response()->json([
            'message' => 'Unexpected error.',
        ], 500);
    }
}


