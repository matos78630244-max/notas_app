<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NotaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'titulo'    => 'required|max:120',
            'contenido' => 'required',
            'categoria' => 'required|in:Personal,Trabajo,Estudio,Ideas',
            'fijada'    => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'titulo.required'    => 'El título es obligatorio.',
            'titulo.max'         => 'El título no puede superar 120 caracteres.',
            'contenido.required' => 'El contenido no puede estar vacío.',
            'categoria.required' => 'Debes elegir una categoría.',
            'categoria.in'       => 'La categoría seleccionada no es válida.',
        ];
    }
}