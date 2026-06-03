<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PaymentReceiptController extends Controller
{
    public function download(Payment $payment)
    {
        $data = [
            'payment' => $payment->load(['vehicle', 'customer']),
            'date' => now()->format('d/m/Y'),
        ];

        $pdf = Pdf::loadView('pdf.payment-receipt', $data);
        
        return $pdf->download('recu-paiement-'. $payment->id . '.pdf');
    }
}
