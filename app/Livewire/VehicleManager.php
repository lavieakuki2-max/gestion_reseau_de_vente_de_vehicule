<?php

namespace App\Livewire;

use App\Models\Vehicle;
use App\Models\Category;
use App\Jobs\FetchVehicleSpecsJob;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;

class VehicleManager extends Component
{
    use WithPagination, WithFileUploads;

    public $isModalOpen = false;
    
    // Form fields
    public $vehicle_id;
    public $category_id;
    public $marque;
    public $modele;
    public $annee;
    public $immatriculation;
    public $prix_vente;
    public $prix_location;
    public $statut;
    public $est_neuf;
    public $image_principale; // Stores the URL or existing path
    public $existing_images = []; // Stores existing gallery images
    public $new_images = []; // Stores the newly uploaded files array

    public function mount()
    {
        if (request()->query('action') === 'create') {
            $this->isModalOpen = true;
        }
    }

    public function render()
    {
        $vehicles = Vehicle::with('category')->latest()->paginate(10);
        $categories = Category::all();

        return view('livewire.vehicle-manager', [
            'vehicles' => $vehicles,
            'categories' => $categories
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
        $this->vehicle_id = null;
        $this->category_id = '';
        $this->marque = '';
        $this->modele = '';
        $this->annee = date('Y');
        $this->immatriculation = '';
        $this->prix_vente = '';
        $this->prix_location = '';
        $this->statut = 'disponible';
        $this->est_neuf = false;
        $this->image_principale = '';
        $this->existing_images = [];
        $this->new_images = [];
    }

    public function store()
    {
        $this->validate([
            'category_id' => 'required',
            'marque' => 'required|string|max:255',
            'modele' => 'required|string|max:255',
            'annee' => 'required|integer',
            'immatriculation' => 'required|string|max:255|unique:vehicles,immatriculation,' . $this->vehicle_id,
            'prix_location' => 'required|numeric',
            'new_images' => 'max:5', // Max 5 files
            'new_images.*' => 'image|max:5120', // Max 5MB per file
        ]);

        $imagePath = $this->image_principale;
        $imagesPaths = $this->existing_images ?? [];

        // Handle multiple uploads
        if (!empty($this->new_images)) {
            foreach ($this->new_images as $index => $image) {
                $path = $image->store('vehicles', 'public');
                $fullPath = '/storage/' . $path;
                
                // First image becomes primary if none exists
                if ($index === 0 && empty($this->image_principale)) {
                    $imagePath = $fullPath;
                }
                
                $imagesPaths[] = $fullPath;
            }
            
            // Limit to 5 images total (if appending)
            $imagesPaths = array_slice($imagesPaths, 0, 5);
        }

        $vehicle = Vehicle::updateOrCreate(['id' => $this->vehicle_id], [
            'category_id' => $this->category_id,
            'marque' => $this->marque,
            'modele' => $this->modele,
            'annee' => $this->annee,
            'immatriculation' => $this->immatriculation,
            'prix_vente' => $this->prix_vente ?: null,
            'prix_location' => $this->prix_location,
            'statut' => $this->statut,
            'est_neuf' => $this->est_neuf,
            'image_principale' => $imagePath,
            'images' => $imagesPaths,
        ]);

        // Déclencher le Job asynchrone pour chercher les specs (uniquement en création)
        if (!$this->vehicle_id) {
            FetchVehicleSpecsJob::dispatch($vehicle);
        }

        session()->flash('message', $this->vehicle_id ? 'Véhicule mis à jour avec succès.' : 'Véhicule créé avec succès.');

        $this->closeModal();
        $this->resetInputFields();
    }

    public function edit($id)
    {
        $vehicle = Vehicle::findOrFail($id);
        $this->vehicle_id = $id;
        $this->category_id = $vehicle->category_id;
        $this->marque = $vehicle->marque;
        $this->modele = $vehicle->modele;
        $this->annee = $vehicle->annee;
        $this->immatriculation = $vehicle->immatriculation;
        $this->prix_vente = $vehicle->prix_vente;
        $this->prix_location = $vehicle->prix_location;
        $this->statut = $vehicle->statut;
        $this->est_neuf = $vehicle->est_neuf;
        $this->image_principale = $vehicle->image_principale;
        $this->existing_images = $vehicle->images ?? [];
        $this->new_images = [];
        
        $this->openModal();
    }

    public function delete($id)
    {
        Vehicle::find($id)->delete();
        session()->flash('message', 'Véhicule supprimé avec succès.');
    }
}
