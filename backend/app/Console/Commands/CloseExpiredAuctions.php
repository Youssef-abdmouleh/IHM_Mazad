<?php

namespace App\Console\Commands;

use App\Models\Enchere;
use App\Models\Notification;
use App\Events\AuctionEnded;
use App\Events\NotificationSent;
use Illuminate\Console\Command;

class CloseExpiredAuctions extends Command
{
    protected $signature = 'auctions:close-expired';

    protected $description = 'Close expired auctions and notify winners';

    public function handle(): int
    {
        $encheres = Enchere::where('statut', 'active')
            ->where('date_fin', '<=', now())
            ->get();

        $count = 0;

        foreach ($encheres as $enchere) {
            $enchere->update(['statut' => 'ended']);

            broadcast(new AuctionEnded($enchere));

            $winner = $enchere->winner;

            if ($winner) {
                $notification = Notification::create([
                    'message' => 'Félicitations ! Vous avez remporté l\'enchère "' . $enchere->titre . '" pour ' . $winner->montant . '€.',
                    'date_envoi' => now(),
                    'type' => 'auction_won',
                    'user_id' => $winner->acheteur_id,
                ]);

                broadcast(new NotificationSent($notification));
            }

            $notification = Notification::create([
                'message' => 'Votre enchère "' . $enchere->titre . '" est terminée.' . ($winner ? ' Montant final : ' . $winner->montant . '€' : ' Aucune offre reçue.'),
                'date_envoi' => now(),
                'type' => 'auction_ended',
                'user_id' => $enchere->vendeur_id,
            ]);

            broadcast(new NotificationSent($notification));

            $count++;
        }

        $this->info("{$count} enchère(s) clôturée(s).");

        return Command::SUCCESS;
    }
}
