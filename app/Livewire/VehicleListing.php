<?php

namespace App\Livewire;

use App\Models\Vehicle;
use App\Models\Category;
use Livewire\Component;
use Livewire\WithPagination;

class VehicleListing extends Component
{
    use WithPagination;

    public $search = '';
    public $category = '';
    public $condition = ''; // 'neuf', 'occasion'
    public $location = '';
    public $orderBy = 'latest';

    protected $queryString = [
        'search' => ['except' => ''],
        'category' => ['except' => ''],
        'condition' => ['except' => ''],
        'orderBy' => ['except' => 'latest'],
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function setCondition($value)
    {
        $this->condition = $value;
        $this->resetPage();
    }

    public function setCategory($value)
    {
        $this->category = $value;
        $this->resetPage();
    }

    public function resetFilters()
    {
        $this->reset(['search', 'category', 'condition', 'location']);
        $this->resetPage();
    }

    public function render()
    {
        $query = Vehicle::query()->with('category')->where('statut', 'disponible');

        if ($this->search) {
            $query->where(function($q) {
                $q->where('marque', 'like', '%' . $this->search . '%')
                  ->orWhere('modele', 'like', '%' . $this->search . '%')
                  ->orWhere('description', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->category) {
            $query->where('category_id', $this->category);
        }

        if ($this->condition === 'neuf') {
            $query->where('est_neuf', true);
        } elseif ($this->condition === 'occasion') {
            $query->where('est_neuf', false);
        }

        switch ($this->orderBy) {
            case 'price_asc':
                $query->orderBy('prix_location', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('prix_location', 'desc');
                break;
            default:
                $query->latest();
                break;
        }

        $vehicles = $query->paginate(12);
        $categories = Category::all();

        return view('livewire.vehicle-listing', [
            'vehicles' => $vehicles,
            'categories' => $categories
        ]);
    }
}
