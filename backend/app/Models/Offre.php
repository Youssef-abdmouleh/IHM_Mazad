<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Offre extends Model
{
    use HasFactory;

    protected $fillable = [
        'montant',
        'date_offre',
        'acheteur_id',
        'enchere_id',
    ];

    protected $casts = [
        'date_offre' => 'datetime',
        'montant' => 'double',
    ];

    public function acheteur()
    {
        return $this->belongsTo(User::class, 'acheteur_id');
    }

    public function enchere()
    {
        return $this->belongsTo(Enchere::class);
    }
}
