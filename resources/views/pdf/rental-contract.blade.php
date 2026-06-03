<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Contrat de Location</title>
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; font-size: 14px; color: #333; }
        .header { width: 100%; border-bottom: 2px solid #1976d2; padding-bottom: 10px; margin-bottom: 20px; }
        .logo { font-size: 28px; font-weight: bold; color: #d32f2f; }
        .company-info { float: right; text-align: right; font-size: 12px; color: #555; }
        .clear { clear: both; }
        .title { text-align: center; font-size: 20px; font-weight: bold; margin-bottom: 20px; text-transform: uppercase; background-color: #f1f3f5; padding: 10px; border: 1px solid #ddd;}
        .section { margin-bottom: 20px; }
        .section-title { font-size: 16px; font-weight: bold; color: #1976d2; border-bottom: 1px solid #1976d2; padding-bottom: 5px; margin-bottom: 10px; }
        .table { width: 100%; border-collapse: collapse; }
        .table th, .table td { padding: 8px; text-align: left; border: 1px solid #ddd; }
        .table th { background-color: #f9f9f9; width: 40%; }
        .totals { float: right; width: 50%; margin-top: 20px; }
        .signatures { margin-top: 50px; width: 100%; }
        .sig-box { width: 45%; float: left; border: 1px dashed #999; height: 100px; padding: 10px; box-sizing: border-box;}
        .sig-box.right { float: right; }
        .small-print { font-size: 10px; color: #777; margin-top: 40px; text-align: justify; }
    </style>
</head>
<body>

    <div class="header">
        <div style="float: left;" class="logo">AUTODRIVE</div>
        <div class="company-info">
            <strong>AutoDrive Manager</strong><br>
            Avenue de la Paix, Bunia<br>
            Rép. Dém. du Congo<br>
            Tél: +243 80 00 00 000<br>
            contact@autodrive.cd
        </div>
        <div class="clear"></div>
    </div>

    <div class="title">
        Contrat de Location n° LOC-{{ str_pad($rental->id, 4, '0', STR_PAD_LEFT) }}
    </div>

    <div class="section">
        <div class="section-title">1. Informations du Client (Le Locataire)</div>
        <table class="table">
            <tr>
                <th>Nom complet</th>
                <td>{{ $rental->customer->nom }} {{ $rental->customer->prenom }}</td>
            </tr>
            <tr>
                <th>Téléphone</th>
                <td>{{ $rental->customer->telephone }}</td>
            </tr>
            <tr>
                <th>Email</th>
                <td>{{ $rental->customer->email ?? 'Non renseigné' }}</td>
            </tr>
            <tr>
                <th>N° Permis de Conduire</th>
                <td>{{ $rental->customer->num_permis ?? 'Non renseigné (À compléter)' }}</td>
            </tr>
            <tr>
                <th>Adresse</th>
                <td>{{ $rental->customer->adresse ?? 'Non renseignée' }}</td>
            </tr>
        </table>
    </div>

    <div class="section">
        <div class="section-title">2. Informations du Véhicule</div>
        <table class="table">
            <tr>
                <th>Marque & Modèle</th>
                <td>{{ $rental->vehicle->marque }} {{ $rental->vehicle->modele }} ({{ $rental->vehicle->annee }})</td>
            </tr>
            <tr>
                <th>Immatriculation</th>
                <td>{{ $rental->vehicle->immatriculation }}</td>
            </tr>
            <tr>
                <th>Kilométrage de départ</th>
                <td>{{ $rental->kilometrage_depart ?? '________ km' }}</td>
            </tr>
            <tr>
                <th>Kilométrage de retour (prévu)</th>
                <td>{{ $rental->kilometrage_retour ?? '________ km' }}</td>
            </tr>
        </table>
    </div>

    <div class="section">
        <div class="section-title">3. Période & Tarification</div>
        @php
            $start = \Carbon\Carbon::parse($rental->date_debut);
            $end = \Carbon\Carbon::parse($rental->date_fin);
            $days = $start->diffInDays($end) ?: 1;
        @endphp
        <table class="table">
            <tr>
                <th>Date de début</th>
                <td>{{ $start->format('d/m/Y') }}</td>
            </tr>
            <tr>
                <th>Date de fin</th>
                <td>{{ $end->format('d/m/Y') }}</td>
            </tr>
            <tr>
                <th>Durée totale</th>
                <td>{{ $days }} jour(s)</td>
            </tr>
            <tr>
                <th>Tarif journalier</th>
                <td>{{ number_format($rental->vehicle->prix_location, 0) }}$ / jour</td>
            </tr>
        </table>

        <table class="table totals" style="margin-top: 10px;">
            <tr>
                <th>Total HT</th>
                <td>{{ number_format($rental->total_ht, 2, ',', ' ') }}$</td>
            </tr>
            <tr>
                <th>TVA ({{ $rental->tva }}%)</th>
                <td>{{ number_format($rental->prix_total - $rental->total_ht, 2, ',', ' ') }}$</td>
            </tr>
            <tr>
                <th>Total TTC</th>
                <td style="font-weight: bold; font-size: 16px;">{{ number_format($rental->prix_total, 2, ',', ' ') }}$</td>
            </tr>
            <tr>
                <th>Statut du paiement</th>
                <td>{{ ucfirst($rental->statut_paiement) }}</td>
            </tr>
        </table>
        <div class="clear"></div>
    </div>

    <div class="small-print">
        <p><strong>Conditions générales de location :</strong> Le locataire s'engage à restituer le véhicule dans l'état où il l'a reçu. Tout dommage causé au véhicule pendant la période de location sera à la charge exclusive du locataire. Le véhicule est livré avec le plein de carburant et doit être restitué avec le plein. En cas de retard, une pénalité de 50$ par jour supplémentaire sera appliquée.</p>
    </div>

    <div class="signatures">
        <div class="sig-box">
            <strong>L'Agence (AutoDrive)</strong><br>
            <span style="font-size:10px; color:#999;">Fait à Bunia, le {{ date('d/m/Y') }}</span>
            <br><br><br>
            Signature & Cachet
        </div>
        <div class="sig-box right">
            <strong>Le Locataire</strong><br>
            <span style="font-size:10px; color:#999;">"Lu et approuvé"</span>
            <br><br><br>
            Signature
        </div>
        <div class="clear"></div>
    </div>

</body>
</html>
