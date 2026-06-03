<?php

namespace App\Services;

use App\Models\Rental;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;

class RentalService
{
    /**
     * Check if a vehicle is available for the given dates.
     *
     * @param int $vehicleId
     * @param string|Carbon $startDate
     * @param string|Carbon $endDate
     * @return bool
     */
    public function isVehicleAvailable(int $vehicleId, $startDate, $endDate): bool
    {
        $start = Carbon::parse($startDate)->startOfDay();
        $end = Carbon::parse($endDate)->endOfDay();

        $conflict = Rental::where('vehicle_id', $vehicleId)
            ->where(function ($query) use ($start, $end) {
                // Check if the requested period overlaps with any existing rental
                $query->whereBetween('date_debut', [$start, $end])
                      ->orWhereBetween('date_fin', [$start, $end])
                      ->orWhere(function ($subQuery) use ($start, $end) {
                          $subQuery->where('date_debut', '<=', $start)
                                   ->where('date_fin', '>=', $end);
                      });
            })->exists();

        return !$conflict;
    }

    /**
     * Create a rental if the vehicle is available.
     *
     * @param array $data
     * @return Rental
     * @throws ValidationException
     */
    public function createRental(array $data): Rental
    {
        if (!$this->isVehicleAvailable($data['vehicle_id'], $data['date_debut'], $data['date_fin'])) {
            throw ValidationException::withMessages([
                'vehicle_id' => 'Le véhicule n\'est pas disponible pour les dates sélectionnées.',
            ]);
        }

        return Rental::create($data);
    }
}
