<?php

namespace App\Livewire;

use App\Models\Vehicle;
use App\Models\Rental;
use App\Models\Sale;
use App\Models\Customer;
use Livewire\Component;

class GlobalSearch extends Component
{
    public $query = '';
    public $results = [];

    public function updatedQuery()
    {
        if (strlen($this->query) < 2) {
            $this->results = [];
            return;
        }

        $this->results = [
            'vehicles' => Vehicle::where('marque', 'like', '%' . $this->query . '%')
                ->orWhere('modele', 'like', '%' . $this->query . '%')
                ->orWhere('immatriculation', 'like', '%' . $this->query . '%')
                ->take(3)->get(),
            
            'rentals' => Rental::whereHas('customer', function($q) {
                    $q->where('nom', 'like', '%' . $this->query . '%')
                      ->orWhere('prenom', 'like', '%' . $this->query . '%');
                })
                ->orWhereHas('vehicle', function($q) {
                    $q->where('marque', 'like', '%' . $this->query . '%')
                      ->orWhere('modele', 'like', '%' . $this->query . '%');
                })
                ->take(3)->get(),

            'customers' => Customer::where('nom', 'like', '%' . $this->query . '%')
                ->orWhere('prenom', 'like', '%' . $this->query . '%')
                ->orWhere('telephone', 'like', '%' . $this->query . '%')
                ->take(3)->get(),
        ];
    }

    public function render()
    {
        return view('livewire.global-search');
    }
}
