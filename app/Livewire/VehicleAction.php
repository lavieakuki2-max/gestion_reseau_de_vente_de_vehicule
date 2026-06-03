<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Vehicle;
use App\Models\Customer;
use App\Models\Rental;
use App\Models\Sale;
use Illuminate\Support\Facades\Mail;
use App\Mail\ReservationConfirmed;
use App\Models\User;
use App\Notifications\NouvelleDemandeLocation;
use App\Notifications\NouvelleDemandeVente;
use Carbon\Carbon;
use Illuminate\Support\Facades\Notification;

class VehicleAction extends Component
{
    public Vehicle $vehicle;
    
    public $mode = 'louer'; // 'louer' ou 'acheter'
    
    // Form fields
    public $nom;
    public $prenom;
    public $email;
    public $telephone;
    public $date_debut;
    public $date_fin;
    
    public $successMessage = '';
    public $errorMessage = '';

    public function mount(Vehicle $vehicle)
    {
        $this->vehicle = $vehicle;
        $this->date_debut = Carbon::tomorrow()->format('Y-m-d');
        $this->date_fin = Carbon::tomorrow()->addDays(2)->format('Y-m-d');
    }

    public function setMode($mode)
    {
        $this->mode = $mode;
        $this->successMessage = '';
        $this->errorMessage = '';
    }

    public function submit()
    {
        // Validation commune
        $rules = [
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'telephone' => 'required|string|max:20',
            'email' => 'nullable|email',
        ];

        if ($this->mode === 'louer') {
            $rules['date_debut'] = 'required|date|after_or_equal:today';
            $rules['date_fin'] = 'required|date|after:date_debut';
        }

        $this->validate($rules);

        try {
            // Rechercher ou Créer le Client
            $customer = Customer::firstOrCreate(
                ['telephone' => $this->telephone],
                [
                    'nom' => $this->nom,
                    'prenom' => $this->prenom,
                    'email' => $this->email,
                ]
            );

            if ($this->mode === 'louer') {
                // Créer une réservation "En attente"
                
                // Calcul simple du prix total
                $start = Carbon::parse($this->date_debut);
                $end = Carbon::parse($this->date_fin);
                $days = $start->diffInDays($end) ?: 1;
                $total_price = $days * $this->vehicle->prix_location;

                $rental = Rental::create([
                    'vehicle_id' => $this->vehicle->id,
                    'customer_id' => $customer->id,
                    'user_id' => null, // null signifie fait en ligne par le client
                    'date_debut' => $this->date_debut,
                    'date_fin' => $this->date_fin,
                    'prix_total' => $total_price,
                    'total_ht' => $total_price / 1.2, // Assuming 20% TVA
                    'tva' => 20.00,
                    'statut' => 'en_attente',
                    'statut_paiement' => 'en_attente'
                ]);

                $this->successMessage = "Votre demande de réservation a été enregistrée avec succès ! Notre équipe vous contactera sous peu.";
                
                // Envoi de l'email
                if ($customer->email) {
                    Mail::to($customer->email)->send(new ReservationConfirmed($rental, 'louer'));
                }

                // Notification Admin
                $admins = User::where('role', 'admin')->get();
                Notification::send($admins, new NouvelleDemandeLocation($rental));

            } else {
                // Créer une demande d'achat "En attente"
                $sale = Sale::create([
                    'vehicle_id' => $this->vehicle->id,
                    'customer_id' => $customer->id,
                    'date_transaction' => Carbon::now(),
                    'prix_final' => $this->vehicle->prix_vente,
                    'statut' => 'en_attente', 
                ]);

                $this->successMessage = "Votre demande d'achat a été envoyée ! Nous vous contactons très vite.";

                // Envoi de l'email
                if ($customer->email) {
                    Mail::to($customer->email)->send(new ReservationConfirmed($sale, 'acheter'));
                }

                // Notification Admin
                $admins = User::where('role', 'admin')->get();
                Notification::send($admins, new NouvelleDemandeVente($sale));
            }

            // Reset le formulaire sauf les champs de base
            $this->reset(['date_debut', 'date_fin']);
            $this->date_debut = Carbon::tomorrow()->format('Y-m-d');
            $this->date_fin = Carbon::tomorrow()->addDays(2)->format('Y-m-d');

        } catch (\Exception $e) {
            $this->errorMessage = "Une erreur est survenue : " . $e->getMessage();
        }
    }

    public function render()
    {
        return view('livewire.vehicle-action');
    }
}
