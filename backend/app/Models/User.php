<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'nom',
        'email',
        'mot_de_passe',
        'estActif',
        'role',
        'adresse_livraison',
        'rib',
    ];

    protected $hidden = [
        'mot_de_passe',
        'remember_token',
    ];

    protected $casts = [
        'estActif' => 'boolean',
        'mot_de_passe' => 'hashed',
    ];

    public function encheres()
    {
        return $this->hasMany(Enchere::class, 'vendeur_id');
    }

    public function offres()
    {
        return $this->hasMany(Offre::class, 'acheteur_id');
    }

    public function avis()
    {
        return $this->hasMany(Avis::class, 'acheteur_id');
    }

    public function litiges()
    {
        return $this->hasMany(Litige::class, 'acheteur_id');
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function rapports()
    {
        return $this->hasMany(Rapport::class, 'admin_id');
    }

    public function isAcheteur(): bool
    {
        return $this->role === 'acheteur';
    }

    public function isVendeur(): bool
    {
        return $this->role === 'vendeur';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
