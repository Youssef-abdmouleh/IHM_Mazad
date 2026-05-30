<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Litige extends Model
{
    use HasFactory;

    protected $fillable = [
        'motif',
        'date_litige',
        'statut',
        'acheteur_id',
        'enchere_id',
    ];

    protected $casts = [
        'date_litige' => 'datetime',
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
