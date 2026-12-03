<?php

namespace App\Http\Requests;

use App\Enums\EstadoSolicitud;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CambiarEstadoSolicitudRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'estado' => ['required', Rule::enum(EstadoSolicitud::class)],
        ];
    }

    public function messages(): array
    {
        return [
            'estado.required' => 'El campo estado es obligatorio.',
            'estado.enum' => 'El estado debe ser Abierta, En proceso o Cerrada.',
        ];
    }
}