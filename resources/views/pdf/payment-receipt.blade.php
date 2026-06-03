<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reçu de Paiement - AutoDrive</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; color: #333; line-height: 1.5; }
        .header { text-align: center; border-bottom: 2px solid #d32f2f; padding-bottom: 20px; margin-bottom: 30px; }
        .logo { color: #d32f2f; font-size: 28px; font-weight: bold; text-transform: uppercase; }
        .receipt-title { font-size: 20px; margin-top: 10px; color: #555; }
        .info-grid { width: 100%; margin-bottom: 40px; }
        .info-box { width: 48%; display: inline-block; vertical-align: top; }
        .label { font-weight: bold; color: #777; font-size: 12px; text-transform: uppercase; }
        .value { font-size: 14px; margin-bottom: 10px; }
        .details-table { width: 100%; border-collapse: collapse; margin-bottom: 40px; }
        .details-table th { background-color: #f8f9fa; border: 1px solid #dee2e6; padding: 12px; text-align: left; }
        .details-table td { border: 1px solid #dee2e6; padding: 12px; }
        .total-box { float: right; width: 250px; background-color: #f1f3f5; padding: 20px; border-radius: 4px; }
        .total-row { display: flex; justify-content: space-between; margin-bottom: 5px; }
        .total-amount { font-size: 20px; font-weight: bold; color: #d32f2f; }
        .footer { position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 10px; color: #aaa; border-top: 1px solid #eee; padding-top: 10px; }
        .stamp { margin-top: 50px; text-align: right; font-style: italic; color: #bbb; }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">{{ \App\Models\Setting::get('site_name', 'AutoDrive Manager') }}</div>
        <div class="receipt-title">REÇU DE PAIEMENT N° #PAY-{{ $payment->id }}</div>
    </div>

    <table class="info-grid">
        <tr>
            <td class="info-box">
                <div class="label">Émis pour :</div>
                <div class="value">
                    <strong>{{ $payment->customer->nom ?? 'Client' }} {{ $payment->customer->prenom ?? '' }}</strong><br>
                    {{ $payment->customer->telephone ?? '' }}<br>
                    {{ $payment->customer->email ?? '' }}
                </div>
            </td>
            <td class="info-box" style="text-align: right;">
                <div class="label">Détails du paiement :</div>
                <div class="value">
                    Date : {{ $payment->date_paiement->format('d/m/Y') }}<br>
                    Mode : {{ ucfirst($payment->mode_paiement) }}<br>
                    Référence : {{ $payment->reference_transaction ?: 'N/A' }}
                </div>
            </td>
        </tr>
    </table>

    <table class="details-table">
        <thead>
            <tr>
                <th>Description</th>
                <th>Véhicule</th>
                <th style="text-align: right;">Montant</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    Paiement pour {{ $payment->type_transaction === 'location' ? 'Location' : 'Vente' }}
                </td>
                <td>
                    {{ $payment->vehicle->marque ?? '' }} {{ $payment->vehicle->modele ?? 'Véhicule' }}<br>
                    <small>Immatriculation : {{ $payment->vehicle->immatriculation ?? 'N/A' }}</small>
                </td>
                <td style="text-align: right; font-weight: bold;">
                    {{ number_format($payment->montant, 0, ',', ' ') }} $
                </td>
            </tr>
        </tbody>
    </table>

    <div class="total-box">
        <div class="label" style="margin-bottom: 10px;">Total Reçu :</div>
        <div class="total-amount">{{ number_format($payment->montant, 0, ',', ' ') }} $</div>
        <div style="font-size: 12px; color: #28a745; margin-top: 5px;">✔ Paiement Confirmé</div>
    </div>

    <div style="clear: both;"></div>

    <div class="stamp">
        Document généré par AutoDrive Manager<br>
        Le {{ $date }}
    </div>

    <div class="footer">
        {{ \App\Models\Setting::get('site_name', 'AutoDrive') }} • {{ \App\Models\Setting::get('agency_address', 'Bunia, RDC') }}<br>
        Contact: {{ \App\Models\Setting::get('whatsapp_number', '+243') }} • Email: {{ \App\Models\Setting::get('contact_email', '') }}
    </div>
</body>
</html>
