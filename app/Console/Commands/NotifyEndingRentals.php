<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Rental;
use App\Models\User;
use App\Notifications\LocationTermineeAujourdhui;
use Carbon\Carbon;
use Illuminate\Support\Facades\Notification;

class NotifyEndingRentals extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:notify-ending-rentals';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Vérifie les locations qui se terminent aujourd\'hui et notifie les administrateurs';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $today = Carbon::today()->format('Y-m-d');
        
        $endingRentals = Rental::where('date_fin', $today)
            ->whereIn('statut', ['confirmee', 'en_cours'])
            ->with(['customer', 'vehicle'])
            ->get();

        if ($endingRentals->isEmpty()) {
            $this->info('Aucune location ne se termine aujourd\'hui.');
            return;
        }

        $admins = User::where('role', 'admin')->get();

        foreach ($endingRentals as $rental) {
            Notification::send($admins, new LocationTermineeAujourdhui($rental));
            $this->info("Notification envoyée pour la location de {$rental->customer->nom}");
        }

        $this->info($endingRentals->count() . ' notifications envoyées aux administrateurs.');
    }
}
