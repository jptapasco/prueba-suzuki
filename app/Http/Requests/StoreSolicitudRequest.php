<?php

namespace App\Http\Requests;

use App\Enums\Categoria;
use App\Enums\Prioridad;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSolicitudRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'asunto' => ['required', 'string', 'min:5', 'max:100'],
            'descripcion' => ['required', 'string', 'min:10', 'max:1000'],
            'categoria' => ['required', Rule::enum(Categoria::class)],
            'prioridad' => ['required', Rule::enum(Prioridad::class)],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'El campo :attribute es obligatorio.',
            'string' => 'El campo :attribute debe ser texto.',
            'min' => 'El campo :attribute debe tener al menos :min caracteres.',
            'max' => 'El campo :attribute no puede superar los :max caracteres.',
            'categoria.enum' => 'La categoría debe ser Soporte, Acceso u Otro.',
            'prioridad.enum' => 'La prioridad debe ser Baja, Media o Alta.',
        ];
    }

    public function attributes(): array
    {
        return [
            'descripcion' => 'descripción',
            'categoria' => 'categoría',
        ];
    }
}