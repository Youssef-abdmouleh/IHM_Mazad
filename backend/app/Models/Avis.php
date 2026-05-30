<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Avis extends Model
{
    use HasFactory;

    protected $fillable = [
        'note',
        'commentaire',
        'date_avis',
        'acheteur_id',
        'enchere_id',
    ];

    protected $casts = [
        'date_avis' => 'datetime',
        'note' => 'integer',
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
