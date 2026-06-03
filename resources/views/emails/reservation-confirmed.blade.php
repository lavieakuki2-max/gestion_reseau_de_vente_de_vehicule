<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 5px; }
        .header { background: #1976d2; color: white; padding: 15px; text-align: center; font-size: 20px; font-weight: bold; border-radius: 5px 5px 0 0; }
        .content { padding: 20px; }
        .footer { font-size: 12px; color: #777; text-align: center; margin-top: 20px; border-top: 1px solid #ddd; padding-top: 10px; }
        .details-box { background: #f9f9f9; padding: 15px; border-radius: 4px; margin-top: 15px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            AutoDrive - Confirmation de demande
        </div>
        
        <div class="content">
            <p>Bonjour {{ $record->customer->prenom }} {{ $record->customer->nom }},</p>
            
            <p>Nous avons bien reçu votre demande concernant le véhicule <strong>{{ $record->vehicle->marque }} {{ $record->vehicle->modele }}</strong>.</p>
            
            <div class="details-box">
                @if($mode === 'louer')
                    <p><strong>Type :</strong> Demande de location</p>
                    <p><strong>Du :</strong> {{ \Carbon\Carbon::parse($record->date_debut)->format('d/m/Y') }}</p>
                    <p><strong>Au :</strong> {{ \Carbon\Carbon::parse($record->date_fin)->format('d/m/Y') }}</p>
                    <p><strong>Prix total estimé :</strong> {{ number_format($record->prix_total, 0) }}$</p>
                @else
                    <p><strong>Type :</strong> Demande d'achat</p>
                    <p><strong>Prix demandé :</strong> {{ number_format($record->prix_final, 0, ',', ' ') }}$</p>
                @endif
                <p><strong>Statut :</strong> En attente de validation</p>
            </div>
            
            <p>Un de nos agents va vérifier la disponibilité et vous contactera très prochainement au <strong>{{ $record->customer->telephone }}</strong> pour finaliser la procédure.</p>
            
            <p>Merci pour votre confiance,<br>L'équipe AutoDrive.</p>
        </div>
        
        <div class="footer">
            Cet email est généré automatiquement, merci de ne pas y répondre directement.
        </div>
    </div>
</body>
</html>
