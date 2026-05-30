<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nom' => ['sometimes', 'string', 'max:255'],
            'email' => ['sometimes', 'string', 'email', 'max:255', 'unique:users,email,' . $this->user()->id],
            'mot_de_passe' => ['sometimes', 'string', 'min:8', 'confirmed'],
            'adresse_livraison' => ['nullable', 'string', 'max:500'],
            'rib' => ['nullable', 'string', 'max:50'],
        ];
    }
}
