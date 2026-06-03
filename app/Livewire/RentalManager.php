<?php

namespace App\Livewire;

use App\Models\Rental;
use App\Models\Vehicle;
use App\Models\Customer;
use App\Services\RentalService;
use Livewire\Component;
use Livewire\WithPagination;
use Carbon\Carbon;

class RentalManager extends Component
{
    use WithPagination;

    public $isModalOpen = false;
    
    // Form fields
    public $rental_id;
    public $vehicle_id;
    public $customer_id;
    public $date_debut;
    public $date_fin;
    public $statut = 'en_attente';
    
    public $errorMessage = '';

    public function render()
    {
        $rentals = Rental::with(['vehicle', 'customer'])->latest()->paginate(10);
        $vehicles = Vehicle::where('statut', 'disponible')->get();
        $customers = Customer::all();

        return view('livewire.rental-manager', [
            'rentals' => $rentals,
            'vehicles' => $vehicles,
            'customers' => $customers
        ])->layout('layouts.app');
    }

    public function create()
    {
        $this->resetInputFields();
        $this->openModal();
    }

    public function openModal()
    {
        $this->isModalOpen = true;
    }

    public function closeModal()
    {
        $this->isModalOpen = false;
        $this->errorMessage = '';
    }

    private function resetInputFields()
    {
        $this->rental_id = null;
        $this->vehicle_id = '';
        $this->customer_id = '';
        $this->date_debut = Carbon::today()->format('Y-m-d');
        $this->date_fin = Carbon::tomorrow()->format('Y-m-d');
        $this->statut = 'en_attente';
        $this->errorMessage = '';
    }

    public function store(RentalService $rentalService)
    {
        $this->validate([
            'vehicle_id' => 'required',
            'customer_id' => 'required',
            'date_debut' => 'required|date|after_or_equal:today',
            'date_fin' => 'required|date|after:date_debut',
        ]);

        try {
            if ($this->rental_id) {
                $rental = Rental::find($this->rental_id);
                
                // Si on change les dates ou si on confirme, on doit vérifier la disponibilité
                if ($this->statut === 'confirmee' || $this->statut === 'en_cours') {
                    // Vérifier si le véhicule est disponible (en excluant la location actuelle)
                    $conflict = Rental::where('vehicle_id', $this->vehicle_id)
                        ->where('id', '!=', $this->rental_id)
                        ->whereIn('statut', ['confirmee', 'en_cours'])
                        ->where(function ($query) {
                            $start = Carbon::parse($this->date_debut)->startOfDay();
                            $end = Carbon::parse($this->date_fin)->endOfDay();
                            $query->whereBetween('date_debut', [$start, $end])
                                  ->orWhereBetween('date_fin', [$start, $end])
                                  ->orWhere(function ($subQuery) use ($start, $end) {
                                      $subQuery->where('date_debut', '<=', $start)
                                               ->where('date_fin', '>=', $end);
                                  });
                        })->exists();

                    if ($conflict) {
                        throw new \Exception('Ce véhicule est déjà réservé ou loué pour ces dates.');
                    }
                }

                $oldStatut = $rental->statut;
                
                $rental->update([
                    'date_debut' => $this->date_debut,
                    'date_fin' => $this->date_fin,
                    'statut' => $this->statut
                ]);

                // Sync Vehicle Status
                $vehicle = $rental->vehicle;
                if ($vehicle) {
                    if (in_array($this->statut, ['confirmee', 'en_cours'])) {
                        $vehicle->update(['statut' => 'loue']);
                    } elseif (in_array($this->statut, ['terminee', 'annulee'])) {
                        // Only make available if there's no other active/confirmed rental right now
                        // For simplicity in this ERP, we set it back to disponible
                        $vehicle->update(['statut' => 'disponible']);
                    }
                }

                if ($oldStatut !== $this->statut && $rental->customer->user) {
                    $rental->customer->user->notify(new \App\Notifications\StatutDemandeMiseAJour($rental, 'location', $this->statut));
                }

                if ($oldStatut !== 'confirmee' && $this->statut === 'confirmee' && $rental->customer->email) {
                    \Illuminate\Support\Facades\Mail::to($rental->customer->email)->send(new \App\Mail\RentalConfirmedByAdmin($rental));
                }

                session()->flash('message', 'Statut de la location mis à jour et véhicule synchronisé.');
            } else {
                // Calcul simple du prix total
                $vehicle = Vehicle::find($this->vehicle_id);
                $start = Carbon::parse($this->date_debut);
                $end = Carbon::parse($this->date_fin);
                $days = $start->diffInDays($end) ?: 1;
                $total_price = $days * ($vehicle ? $vehicle->prix_location : 0);

                // CREATE - Utilisation du Service métier avec Anti-Collision
                $rental = $rentalService->createRental([
                    'vehicle_id' => $this->vehicle_id,
                    'customer_id' => $this->customer_id,
                    'user_id' => auth()->id(),
                    'date_debut' => $this->date_debut,
                    'date_fin' => $this->date_fin,
                    'prix_total' => $total_price,
                    'total_ht' => $total_price / 1.2,
                    'tva' => 20.00,
                    'statut' => $this->statut, // Use the status from the form
                    'statut_paiement' => 'en_attente'
                ]);

                // Sync Vehicle Status
                if (in_array($this->statut, ['confirmee', 'en_cours'])) {
                    $vehicle->update(['statut' => 'loue']);
                }

                session()->flash('message', 'Location validée avec succès ! Prix total : ' . $rental->prix_total . '$');
            }

            $this->closeModal();
            $this->resetInputFields();
            
        } catch (\Exception $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function edit($id)
    {
        $rental = Rental::findOrFail($id);
        $this->rental_id = $id;
        $this->vehicle_id = $rental->vehicle_id;
        $this->customer_id = $rental->customer_id;
        $this->date_debut = Carbon::parse($rental->date_debut)->format('Y-m-d');
        $this->date_fin = Carbon::parse($rental->date_fin)->format('Y-m-d');
        $this->statut = $rental->statut;
        
        $this->openModal();
    }
}
