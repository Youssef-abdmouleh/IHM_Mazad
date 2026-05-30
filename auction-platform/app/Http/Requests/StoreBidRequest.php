<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Enchere;

class StoreBidRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'montant' => ['required', 'numeric', 'min:0.01'],
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $enchere = $this->route('enchere');
            $montant = (float) $this->input('montant');

            if ($enchere->statut !== 'active') {
                $validator->errors()->add('montant', 'Cette enchère n\'est pas active.');
                return;
            }

            $highestOffer = $enchere->highestOffer;
            $minBid = $highestOffer ? (float) $highestOffer->montant : (float) $enchere->prixDepart;

            if ($montant <= $minBid) {
                $validator->errors()->add('montant', 'Le montant doit être supérieur à ' . $minBid);
            }

            if ($this->user()->id === $enchere->vendeur_id) {
                $validator->errors()->add('montant', 'Vous ne pouvez pas enchérir sur votre propre vente.');
            }
        });
    }
}
