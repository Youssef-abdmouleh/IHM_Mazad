<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enchere extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'description',
        'date_debut',
        'date_fin',
        'prix_depart',
        'statut',
        'vendeur_id',
        'categorie_id',
    ];

    protected $casts = [
        'date_debut' => 'datetime',
        'date_fin' => 'datetime',
        'prix_depart' => 'double',
        'statut' => 'string',
    ];

    public function vendeur()
    {
        return $this->belongsTo(User::class, 'vendeur_id');
    }

    public function categorie()
    {
        return $this->belongsTo(Categorie::class);
    }

    public function offres()
    {
        return $this->hasMany(Offre::class);
    }

    public function avis()
    {
        return $this->hasMany(Avis::class);
    }

    public function winner()
    {
        return $this->hasOne(Offre::class)->ofMany('montant', 'max');
    }

    public function highestOffer()
    {
        return $this->hasOne(Offre::class)->ofMany('montant', 'max');
    }
}
