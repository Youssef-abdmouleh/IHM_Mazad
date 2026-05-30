<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nom' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'mot_de_passe' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', 'string', 'in:acheteur,vendeur'],
            'adresse_livraison' => ['nullable', 'string', 'max:500'],
            'rib' => ['nullable', 'string', 'max:50'],
        ];
    }
}
