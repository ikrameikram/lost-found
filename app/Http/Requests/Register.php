<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class Register extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'regex:/^[\pL\s\-]+$/u'],
            'email' => 'required|string|unique:users,email',
            'password' => 'required|string|confirmed'
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Le nom est obligatoire.',
            'name.regex'    => 'Le nom ne doit pas contenir de chiffres ou de caractères spéciaux.',
            'email.required' => 'L\'adresse email est obligatoire.',
            'email.unique'   => 'Cet email est déjà pris. Veuillez en choisir un autre.', 
            'password.required'  => 'Le mot de passe est obligatoire.',
            'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.'
        ];
    }
}