<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FilterObjRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'type'     => 'sometimes|in:trouve,perdu', 
            'location' => 'sometimes|string|max:100',
        ];
    }

    public function messages(): array
    {
        return [
            'type.in' => 'Le type de recherche doit être "trouve" ou "perdu".',
        ];
    }
}