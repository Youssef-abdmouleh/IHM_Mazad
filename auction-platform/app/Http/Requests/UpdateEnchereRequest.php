<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEnchereRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'titre' => ['sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'date_debut' => ['sometimes', 'date', 'after:now'],
            'date_fin' => ['sometimes', 'date', 'after:date_debut'],
            'prix_depart' => ['sometimes', 'numeric', 'min:0.01'],
            'categorie_id' => ['sometimes', 'exists:categories,id'],
        ];
    }
}
