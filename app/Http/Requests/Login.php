<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class Login extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => 'required|email',
            'password' => 'required|string',
        ];
    }

    public function messages(): array
    {
        return [
            
            'email.required' => 'L\'adresse email est obligatoire pour se connecter.',
            'email.email'    => 'Le format de l\'email est invalide (ex: nom@domaine.com).',
            
            'password.required' => 'Le mot de passe est obligatoire.',
            'password.string'   => 'Le mot de passe est invalide.',
        ];
    }
}