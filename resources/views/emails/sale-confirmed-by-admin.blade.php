<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 5px; }
        .header { background: #ff9800; color: white; padding: 15px; text-align: center; font-size: 20px; font-weight: bold; border-radius: 5px 5px 0 0; }
        .content { padding: 20px; }
        .footer { font-size: 12px; color: #777; text-align: center; margin-top: 20px; border-top: 1px solid #ddd; padding-top: 10px; }
        .details-box { background: #f9f9f9; padding: 15px; border-radius: 4px; margin-top: 15px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            AutoDrive - Demande d'achat Confirmée !
        </div>
        
        <div class="content">
            <p>Bonjour {{ $sale->customer->prenom }} {{ $sale->customer->nom }},</p>
            
            <p>Félicitations ! Votre demande d'achat pour le véhicule <strong>{{ $sale->vehicle->marque }} {{ $sale->vehicle->modele }}</strong> a été <strong>validée</strong> par notre équipe.</p>
            
            <div class="details-box">
                <p><strong>Date de la demande :</strong> {{ \Carbon\Carbon::parse($sale->date_transaction)->format('d/m/Y') }}</p>
                <p><strong>Prix convenu :</strong> {{ number_format($sale->prix_final, 0, ',', ' ') }}$</p>
                <p><strong>Statut :</strong> Confirmée (En attente de paiement final)</p>
            </div>
            
            <p>Nous vous invitons à passer à l'agence AutoDrive Bunia pour finaliser les démarches administratives, le paiement et la remise des clés.</p>
            <p>Nous vous remercions pour votre confiance et restons à votre entière disposition.</p>
            
            <p>À très bientôt,<br>L'équipe AutoDrive.</p>
        </div>
        
        <div class="footer">
            Cet email est généré automatiquement, merci de ne pas y répondre directement.
        </div>
    </div>
</body>
</html>
