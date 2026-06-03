<?php

namespace App\Notifications;

use App\Models\Sale;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NouvelleDemandeVente extends Notification
{
    use Queueable;

    public Sale $sale;

    public function __construct(Sale $sale)
    {
        $this->sale = $sale;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type'       => 'vente',
            'sale_id'    => $this->sale->id,
            'reference'  => '#VTE-' . str_pad($this->sale->id, 4, '0', STR_PAD_LEFT),
            'client_nom' => ($this->sale->customer->prenom ?? '') . ' ' . ($this->sale->customer->nom ?? ''),
            'client_tel' => $this->sale->customer->telephone ?? '',
            'vehicule'   => ($this->sale->vehicle->marque ?? '') . ' ' . ($this->sale->vehicle->modele ?? ''),
            'prix_final' => $this->sale->prix_final,
            'statut'     => $this->sale->statut,
            'message'    => 'Nouvelle demande d\'achat reçue de ' . ($this->sale->customer->prenom ?? '') . ' ' . ($this->sale->customer->nom ?? ''),
            'url'        => '/sales',
        ];
    }
}
