<?php

namespace App\Interfaces\Http\Api\V1\Products\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Request de entrada (adaptador HTTP).
 *
 * Valida en la frontera del sistema.
 * El dominio vuelve a validar invariantes vía Value Objects.
 */
final class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'category' => ['required', 'string', 'max:100'],
        ];
    }
}


