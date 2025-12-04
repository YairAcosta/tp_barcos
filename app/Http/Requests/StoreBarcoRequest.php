<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBarcoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => 'required|string|max:100',
            'tipo' => 'required|string|max:50',
            'capacidad' => 'required|integer|min:1',
            'año_fabricacion' => 'required|integer|min:1900|max:' . date('Y'),
        ];
    }
}

