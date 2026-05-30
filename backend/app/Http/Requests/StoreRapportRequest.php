<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRapportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'typeRapport' => ['required', 'string', 'max:255'],
            'contenu' => ['required', 'string'],
        ];
    }
}
