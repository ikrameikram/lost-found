<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateObjRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; 
    }

    public function rules(): array
    {
        return [
            'titre'       => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'location'    => 'sometimes|string',
            'status'      => 'sometimes|in:actif,resolu,supprime', 
        ];
    }

    public function messages(): array
    {
        return [
            'status.in' => 'Le statut est invalide (choix possibles : actif, resolu, supprime).',
        ];
    }
}