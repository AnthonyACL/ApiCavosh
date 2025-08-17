<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegistrarUsuarioRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'Nombres'   => 'required|string|max:30',
            'Correo'    => 'required|email|max:30|unique:Usuario,Correo',
            'Passwordd' => 'required|string|max:30|min:6',
        ];
    }

    public function messages(): array
    {
        return [
            'Correo.unique' => 'El correo ya está registrado.',
        ];
    }
}
