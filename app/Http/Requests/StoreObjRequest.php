<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreObjRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'titre'       => 'required|string|max:255',
            'description' => 'required|string',
            'location'    => 'required|string',
            'date'        => 'required|date',
            'type'        => 'required|in:trouve,perdu', 
        ];
    }

    public function messages(): array
    {
        return [
            'titre.required' => 'Le titre est obligatoire.',
            'date.date'      => 'La date fournie n\'est pas valide.',
            'type.in'        => 'Le type doit être soit "trouve" soit "perdu".',
        ];
    }
}