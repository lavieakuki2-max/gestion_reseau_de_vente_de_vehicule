<?php

namespace App\Livewire;

use App\Models\Sale;
use App\Models\Vehicle;
use App\Models\Customer;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Mail;
use App\Mail\SaleConfirmedByAdmin;
use Carbon\Carbon;

class SaleManager extends Component
{
    use WithPagination;

    public $isModalOpen = false;
    
    // Form fields
    public $sale_id;
    public $vehicle_id;
    public $customer_id;
    public $prix_final;
    public $date_transaction;
    public $mode_paiement;
    public $statut = 'en_attente';
    
    public $errorMessage = '';

    public function render()
    {
        $sales = Sale::with(['vehicle', 'customer'])->latest()->paginate(10);
        $vehicles = Vehicle::where('statut', 'disponible')->get();
        $customers = Customer::all();

        return view('livewire.sale-manager', [
            'sales' => $sales,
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
        $this->sale_id = null;
        $this->vehicle_id = '';
        $this->customer_id = '';
        $this->prix_final = '';
        $this->date_transaction = Carbon::today()->format('Y-m-d');
        $this->mode_paiement = '';
        $this->statut = 'en_attente';
        $this->errorMessage = '';
    }

    public function store()
    {
        $this->validate([
            'vehicle_id' => 'required',
            'customer_id' => 'required',
            'prix_final' => 'required|numeric',
            'date_transaction' => 'required|date',
            'statut' => 'required',
        ]);

        try {
            if ($this->sale_id) {
                $sale = Sale::find($this->sale_id);
                $oldStatut = $sale->statut;
                
                $sale->update([
                    'prix_final' => $this->prix_final,
                    'date_transaction' => $this->date_transaction,
                    'mode_paiement' => $this->mode_paiement,
                    'statut' => $this->statut
                ]);

                // Update vehicle status based on sale status
                $vehicle = Vehicle::find($this->vehicle_id);
                if ($vehicle) {
                    if (in_array($this->statut, ['confirmee', 'payee'])) {
                        $vehicle->update(['statut' => 'vendu']);
                    } elseif ($this->statut === 'annulee') {
                        $vehicle->update(['statut' => 'disponible']);
                    }
                }

                if ($oldStatut !== $this->statut && $sale->customer->user) {
                    $sale->customer->user->notify(new \App\Notifications\StatutDemandeMiseAJour($sale, 'vente', $this->statut));
                }

                if ($oldStatut !== 'confirmee' && $this->statut === 'confirmee' && $sale->customer->email) {
                    Mail::to($sale->customer->email)->send(new SaleConfirmedByAdmin($sale));
                }

                session()->flash('message', 'Statut de la vente mis à jour.');
            } else {
                $sale = Sale::create([
                    'vehicle_id' => $this->vehicle_id,
                    'customer_id' => $this->customer_id,
                    'prix_final' => $this->prix_final,
                    'date_transaction' => $this->date_transaction,
                    'mode_paiement' => $this->mode_paiement,
                    'statut' => $this->statut
                ]);

                // Update vehicle status if sale is confirmed or paid
                if (in_array($this->statut, ['confirmee', 'payee'])) {
                    $vehicle = Vehicle::find($this->vehicle_id);
                    if ($vehicle) {
                        $vehicle->update(['statut' => 'vendu']);
                    }
                }

                session()->flash('message', 'Vente créée avec succès.');
            }

            $this->closeModal();
            $this->resetInputFields();
            
        } catch (\Exception $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function edit($id)
    {
        $sale = Sale::findOrFail($id);
        $this->sale_id = $id;
        $this->vehicle_id = $sale->vehicle_id;
        $this->customer_id = $sale->customer_id;
        $this->prix_final = $sale->prix_final;
        $this->date_transaction = Carbon::parse($sale->date_transaction)->format('Y-m-d');
        $this->mode_paiement = $sale->mode_paiement;
        $this->statut = $sale->statut;
        
        $this->openModal();
    }
}
