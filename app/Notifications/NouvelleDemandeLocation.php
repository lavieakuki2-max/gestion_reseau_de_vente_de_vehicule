<?php

namespace App\Notifications;

use App\Models\Rental;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NouvelleDemandeLocation extends Notification
{
    use Queueable;

    public Rental $rental;

    public function __construct(Rental $rental)
    {
        $this->rental = $rental;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type'         => 'location',
            'rental_id'    => $this->rental->id,
            'reference'    => '#LOC-' . str_pad($this->rental->id, 4, '0', STR_PAD_LEFT),
            'client_nom'   => ($this->rental->customer->prenom ?? '') . ' ' . ($this->rental->customer->nom ?? ''),
            'client_tel'   => $this->rental->customer->telephone ?? '',
            'vehicule'     => ($this->rental->vehicle->marque ?? '') . ' ' . ($this->rental->vehicle->modele ?? ''),
            'date_debut'   => $this->rental->date_debut?->format('d/m/Y'),
            'date_fin'     => $this->rental->date_fin?->format('d/m/Y'),
            'prix_total'   => $this->rental->prix_total,
            'statut'       => $this->rental->statut,
            'message'      => 'Nouvelle demande de location reçue de ' . ($this->rental->customer->prenom ?? '') . ' ' . ($this->rental->customer->nom ?? ''),
            'url'          => '/rentals',
        ];
    }
}
