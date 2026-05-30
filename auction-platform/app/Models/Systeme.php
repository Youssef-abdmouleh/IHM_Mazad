<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Systeme extends Model
{
    use HasFactory;

    protected $table = 'systeme';

    protected $fillable = [
        'commission_pourcentage',
    ];

    protected $casts = [
        'commission_pourcentage' => 'double',
    ];

    private static ?Systeme $instance = null;

    public static function getInstance(): Systeme
    {
        if (self::$instance === null) {
            self::$instance = self::first();
            if (self::$instance === null) {
                self::$instance = self::create([
                    'commission_pourcentage' => 0,
                ]);
            }
        }

        return self::$instance;
    }
}
