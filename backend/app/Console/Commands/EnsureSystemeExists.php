<?php

namespace App\Console\Commands;

use App\Models\Systeme;
use Illuminate\Console\Command;

class EnsureSystemeExists extends Command
{
    protected $signature = 'systeme:ensure';

    protected $description = 'Ensure the Systeme singleton record exists';

    public function handle(): int
    {
        Systeme::firstOrCreate(
            ['id' => 1],
            ['commission_pourcentage' => 5.0]
        );

        $this->info('Systeme record ensured.');

        return Command::SUCCESS;
    }
}
