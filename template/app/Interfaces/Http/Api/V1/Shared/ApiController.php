<?php

namespace App\Interfaces\Http\Api\V1\Shared;

use Illuminate\Routing\Controller;

/**
 * Base controller para respuestas consistentes en API.
 */
abstract class ApiController extends Controller
{
    /**
     * Respuesta de error estándar.
     *
     * @param array<string, mixed> $extra
     */
    protected function error(string $message, int $status = 400, array $extra = [])
    {
        return response()->json(array_merge([
            'message' => $message,
        ], $extra), $status);
    }
}


