<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class LocationTermineeAujourdhui extends Notification
{
    use Queueable;

    public $rental;

    public function __construct($rental)
    {
        $this->rental = $rental;
    }

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toArray($notifiable): array
    {
        return [
            'rental_id' => $this->rental->id,
            'client_nom' => $this->rental->customer->nom . ' ' . $this->rental->customer->prenom,
            'vehicule' => $this->rental->vehicle->marque . ' ' . $this->rental->vehicle->modele,
            'message' => "La location de " . $this->rental->customer->nom . " se termine aujourd'hui !",
            'type' => 'alerte_fin',
            'url' => route('rentals'),
        ];
    }
}
