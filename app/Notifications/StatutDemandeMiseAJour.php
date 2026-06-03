<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class StatutDemandeMiseAJour extends Notification
{
    use Queueable;

    protected $item;
    protected $type;
    protected $statut;

    /**
     * Create a new notification instance.
     */
    public function __construct($item, $type, $statut)
    {
        $this->item = $item;
        $this->type = $type; // 'location' ou 'vente'
        $this->statut = $statut;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $vehicule = $this->item->vehicle->marque . ' ' . $this->item->vehicle->modele;
        $message = "Le statut de votre demande de " . $this->type . " pour le véhicule " . $vehicule . " a été mis à jour : **" . ucfirst($this->statut) . "**.";

        return [
            'type_item' => $this->type,
            'item_id' => $this->item->id,
            'statut' => $this->statut,
            'message' => $message,
            'url' => route('dashboard'),
            'icon' => $this->statut === 'confirmee' || $this->statut === 'payee' ? 'check-circle' : 'info-circle',
        ];
    }
}
