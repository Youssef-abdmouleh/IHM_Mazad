<?php

namespace Database\Seeders;

use App\Models\Systeme;
use Illuminate\Database\Seeder;

class SystemeSeeder extends Seeder
{
    public function run(): void
    {
        Systeme::firstOrCreate(
            ['id' => 1],
            ['commission_pourcentage' => 5.0]
        );
    }
}
