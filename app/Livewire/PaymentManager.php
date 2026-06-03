<?php

namespace App\Livewire;

use App\Models\Payment;
use App\Models\Rental;
use App\Models\Sale;
use Livewire\Component;
use Livewire\WithPagination;

class PaymentManager extends Component
{
    use WithPagination;

    public $isModalOpen = false;

    // Form fields
    public $payable_type = 'App\Models\Rental';
    public $payable_id;
    public $montant;
    public $reference_transaction;
    public $gateway = 'cash';

    public function render()
    {
        $payments = Payment::with('payable.customer', 'payable.vehicle')->latest()->paginate(10);
        
        $rentals = Rental::whereIn('statut_paiement', ['en_attente', 'partiel'])->with('customer', 'vehicle')->get();
        $sales = Sale::whereIn('statut', ['en_attente', 'confirmee'])->with('customer', 'vehicle')->get();

        return view('livewire.payment-manager', [
            'payments' => $payments,
            'rentals' => $rentals,
            'sales' => $sales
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
    }

    private function resetInputFields()
    {
        $this->payable_id = '';
        $this->montant = '';
        $this->reference_transaction = '';
        $this->gateway = 'cash';
    }

    public function store()
    {
        $this->validate([
            'payable_type' => 'required',
            'payable_id' => 'required',
            'montant' => 'required|numeric|min:0.01',
            'gateway' => 'required',
        ]);

        $payment = Payment::create([
            'payable_type' => $this->payable_type,
            'payable_id' => $this->payable_id,
            'montant' => $this->montant,
            'reference_transaction' => $this->reference_transaction,
            'gateway' => $this->gateway,
        ]);

        // Mettre à jour le statut du payable (Rental ou Sale)
        $payable = $this->payable_type::find($this->payable_id);
        if ($payable) {
            $totalPaid = $payable->payments()->sum('montant');
            
            if ($this->payable_type === 'App\Models\Rental') {
                if ($totalPaid >= $payable->prix_total) {
                    $payable->update(['statut_paiement' => 'paye']);
                } else {
                    $payable->update(['statut_paiement' => 'partiel']);
                }
            } else { // Sale
                if ($totalPaid >= $payable->prix_final) {
                    $payable->update(['statut' => 'payee']);
                }
            }
        }

        session()->flash('message', 'Paiement enregistré avec succès.');

        $this->closeModal();
        $this->resetInputFields();
    }

    public function delete($id)
    {
        $payment = Payment::find($id);
        if ($payment) {
            $payable = $payment->payable;
            $payment->delete();
            
            // Recalculer le statut
            if ($payable) {
                $totalPaid = $payable->payments()->sum('montant');
                if ($this->payable_type === 'App\Models\Rental') {
                    if ($totalPaid == 0) {
                        $payable->update(['statut_paiement' => 'en_attente']);
                    } elseif ($totalPaid < $payable->prix_total) {
                        $payable->update(['statut_paiement' => 'partiel']);
                    }
                }
            }
        }
        session()->flash('message', 'Paiement supprimé.');
    }
}
