<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class RentalContractController extends Controller
{
    /**
     * Generate and download the rental contract PDF.
     */
    public function download(Rental $rental)
    {
        // On charge les relations pour être sûr d'avoir toutes les infos
        $rental->load(['vehicle', 'customer']);

        // On génère le PDF à partir d'une vue Blade
        $pdf = Pdf::loadView('pdf.rental-contract', compact('rental'));

        // Nom du fichier personnalisé
        $fileName = 'Contrat_Location_AD-' . str_pad($rental->id, 4, '0', STR_PAD_LEFT) . '.pdf';

        // Retourne le PDF en téléchargement (ou en affichage direct dans le navigateur)
        return $pdf->stream($fileName);
    }
}
