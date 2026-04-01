<?php

namespace App\Http\Requests\Auth;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class RegisterUserRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return ([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8',
        ]);
    }

    public function messages(): array
    {
        return [
            'name.required' => 'O campo NOME é obrigatório.',
            'email.required' => 'O campo EMAIL é obrigatório.',
            'email.email' => 'O campo EMAIL deve ser um email válido.',
            'email.unique' => 'O email já está em uso.',
            'password.required' => 'O campo SENHA é obrigatório.',
            'password.min' => 'O campo SENHA deve ter pelo menos 8 caracteres.',
        ];
    }
}


