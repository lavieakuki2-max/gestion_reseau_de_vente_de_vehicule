<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 5px; }
        .header { background: #4caf50; color: white; padding: 15px; text-align: center; font-size: 20px; font-weight: bold; border-radius: 5px 5px 0 0; }
        .content { padding: 20px; }
        .footer { font-size: 12px; color: #777; text-align: center; margin-top: 20px; border-top: 1px solid #ddd; padding-top: 10px; }
        .details-box { background: #f9f9f9; padding: 15px; border-radius: 4px; margin-top: 15px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            AutoDrive - Location Confirmée !
        </div>
        
        <div class="content">
            <p>Bonjour {{ $rental->customer->prenom }} {{ $rental->customer->nom }},</p>
            
            <p>Excellente nouvelle ! Votre demande de location pour le véhicule <strong>{{ $rental->vehicle->marque }} {{ $rental->vehicle->modele }}</strong> a été <strong>validée</strong> par notre agence.</p>
            
            <div class="details-box">
                <p><strong>Du :</strong> {{ \Carbon\Carbon::parse($rental->date_debut)->format('d/m/Y') }}</p>
                <p><strong>Au :</strong> {{ \Carbon\Carbon::parse($rental->date_fin)->format('d/m/Y') }}</p>
                <p><strong>Prix total (TTC) :</strong> {{ number_format($rental->prix_total, 0) }}$</p>
                <p><strong>Statut :</strong> Confirmée</p>
            </div>
            
            <p>Nous vous attendons à notre agence aux dates convenues pour la remise des clés et la signature du contrat physique.</p>
            <p>En cas de question, vous pouvez nous contacter à tout moment.</p>
            
            <p>À très bientôt,<br>L'équipe AutoDrive Bunia.</p>
        </div>
        
        <div class="footer">
            Cet email est généré automatiquement, merci de ne pas y répondre directement.
        </div>
    </div>
</body>
</html>
