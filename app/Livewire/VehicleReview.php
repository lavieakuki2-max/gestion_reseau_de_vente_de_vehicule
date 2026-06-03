<?php

namespace App\Livewire;

use App\Models\Vehicle;
use App\Models\Review;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class VehicleReview extends Component
{
    public Vehicle $vehicle;
    public $note = 5;
    public $commentaire = '';
    public $successMessage = '';

    public function mount(Vehicle $vehicle)
    {
        $this->vehicle = $vehicle;
    }

    public function submitReview()
    {
        if (!Auth::check()) {
            session()->flash('error', 'Vous devez être connecté pour laisser un avis.');
            return;
        }

        $this->validate([
            'note' => 'required|integer|min:1|max:5',
            'commentaire' => 'required|string|min:5',
        ]);

        Review::create([
            'vehicle_id' => $this->vehicle->id,
            'user_id' => Auth::id(),
            'note' => $this->note,
            'commentaire' => $this->commentaire,
        ]);

        $this->reset(['note', 'commentaire']);
        $this->successMessage = 'Merci pour votre avis !';
        $this->vehicle->refresh();
    }

    public function render()
    {
        $reviews = $this->vehicle->reviews()->with('user')->latest()->get();
        $averageRating = $this->vehicle->reviews()->avg('note') ?: 0;

        return view('livewire.vehicle-review', [
            'reviews' => $reviews,
            'averageRating' => $averageRating
        ]);
    }
}
