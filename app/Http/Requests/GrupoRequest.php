<?php

namespace App\Http\Requests;

use App\Models\Grupo;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GrupoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:60', Rule::unique('grupos')->ignore($this->route('grupo'))],
            'color' => ['required', Rule::in(array_keys(Grupo::COLORES))],
        ];
    }

    public function messages(): array
    {
        return ['nombre.unique' => 'Ya hay un grupo con ese nombre.'];
    }
}
