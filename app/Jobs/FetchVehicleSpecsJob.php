<?php

namespace App\Jobs;

use App\Models\Vehicle;
use App\Models\VehicleSpec;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FetchVehicleSpecsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $vehicle;

    /**
     * Create a new job instance.
     */
    public function __construct(Vehicle $vehicle)
    {
        $this->vehicle = $vehicle;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            // Mock d'un appel à l'API Ninja Cars
            // Normalement: Http::withHeaders(['X-Api-Key' => '...'])->get("https://api.api-ninjas.com/v1/cars?make={$this->vehicle->marque}&model={$this->vehicle->modele}");
            
            // Pour le projet, nous simulons une réponse
            $mockResponse = [
                'puissance' => rand(100, 300) . ' ch',
                'consommation' => rand(4, 12) . '.' . rand(0, 9) . ' L/100km',
                'transmission' => rand(0, 1) ? 'Automatique' : 'Manuelle',
                'volume_coffre' => rand(300, 600) . ' L',
                'motorisation' => ['Essence', 'Diesel', 'Hybride', 'Electrique'][rand(0, 3)],
            ];

            // Mise à jour silencieuse
            VehicleSpec::updateOrCreate(
                ['vehicle_id' => $this->vehicle->id],
                $mockResponse
            );

            Log::info("Specs fetched and updated for vehicle ID: {$this->vehicle->id}");
        } catch (\Exception $e) {
            Log::error("Failed to fetch specs for vehicle ID: {$this->vehicle->id}. Error: " . $e->getMessage());
        }
    }
}
