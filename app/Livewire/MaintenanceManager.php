<?php

namespace App\Livewire;

use App\Models\Maintenance;
use App\Models\Vehicle;
use Livewire\Component;
use Livewire\WithPagination;
use Carbon\Carbon;

class MaintenanceManager extends Component
{
    use WithPagination;

    public $isModalOpen = false;

    // Form fields
    public $maintenance_id;
    public $vehicle_id;
    public $type;
    public $description;
    public $cout;
    public $date_entree;
    public $date_sortie_prevue;

    public function render()
    {
        $maintenances = Maintenance::with('vehicle')->latest()->paginate(10);
        $vehicles = Vehicle::all();

        return view('livewire.maintenance-manager', [
            'maintenances' => $maintenances,
            'vehicles' => $vehicles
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
        $this->maintenance_id = null;
        $this->vehicle_id = '';
        $this->type = '';
        $this->description = '';
        $this->cout = '';
        $this->date_entree = Carbon::today()->format('Y-m-d');
        $this->date_sortie_prevue = Carbon::tomorrow()->format('Y-m-d');
    }

    public function store()
    {
        $this->validate([
            'vehicle_id' => 'required',
            'type' => 'required|string|max:255',
            'date_entree' => 'required|date',
            'cout' => 'nullable|numeric',
        ]);

        $maintenance = Maintenance::updateOrCreate(['id' => $this->maintenance_id], [
            'vehicle_id' => $this->vehicle_id,
            'type' => $this->type,
            'description' => $this->description,
            'cout' => $this->cout,
            'date_entree' => $this->date_entree,
            'date_sortie_prevue' => $this->date_sortie_prevue,
        ]);

        // Mettre à jour le statut du véhicule en 'maintenance' si la maintenance est en cours
        $vehicle = Vehicle::find($this->vehicle_id);
        if ($vehicle && !$this->maintenance_id) {
             $vehicle->update(['statut' => 'maintenance']);
        }

        session()->flash('message', $this->maintenance_id ? 'Maintenance mise à jour.' : 'Maintenance enregistrée.');

        $this->closeModal();
        $this->resetInputFields();
    }

    public function edit($id)
    {
        $maintenance = Maintenance::findOrFail($id);
        $this->maintenance_id = $id;
        $this->vehicle_id = $maintenance->vehicle_id;
        $this->type = $maintenance->type;
        $this->description = $maintenance->description;
        $this->cout = $maintenance->cout;
        $this->date_entree = $maintenance->date_entree;
        $this->date_sortie_prevue = $maintenance->date_sortie_prevue;

        $this->openModal();
    }

    public function delete($id)
    {
        $maintenance = Maintenance::find($id);
        if ($maintenance) {
            $vehicle = $maintenance->vehicle;
            $maintenance->delete();
            
            // Remettre le véhicule en disponible s'il n'a plus de maintenance en cours
            if ($vehicle && $vehicle->maintenances()->count() == 0) {
                $vehicle->update(['statut' => 'disponible']);
            }
        }
        session()->flash('message', 'Maintenance supprimée.');
    }
}
