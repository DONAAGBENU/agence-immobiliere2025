<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouveau contrat signé</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f8f9fa; color: #222; }
        .container { background: #fff; border-radius: 10px; max-width: 600px; margin: 30px auto; box-shadow: 0 2px 10px rgba(0,0,0,0.07); padding: 30px; }
        .header { background: #059669; color: #fff; padding: 20px; border-radius: 10px 10px 0 0; text-align: center; }
        .details { margin: 20px 0; }
        .footer { margin-top: 30px; color: #888; font-size: 0.95em; text-align: center; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h2>Nouveau contrat signé</h2>
    </div>
    <div class="details">
        <p><strong>Numéro du contrat :</strong> {{ $contract->numero_contrat }}</p>
        <p><strong>Type :</strong> {{ ucfirst($contract->type_contrat) }}</p>
        <p><strong>Client :</strong> {{ $contract->client->full_name ?? '' }}</p>
        <p><strong>Propriété :</strong> {{ $contract->property->titre ?? '' }}</p>
        <p><strong>Date de début :</strong> {{ $contract->date_debut->format('d/m/Y') }}</p>
        <p><strong>Date de fin :</strong> {{ $contract->date_fin ? $contract->date_fin->format('d/m/Y') : 'Non définie' }}</p>
        <p><strong>Montant :</strong> {{ $contract->formatted_montant }}</p>
        <p><strong>Mode de paiement :</strong> {{ ucfirst($contract->mode_paiement) }}</p>
        <p><strong>Statut :</strong> {{ ucfirst($contract->statut) }}</p>
    </div>
    <div class="footer">
        <p>Agence Immobilière - Notification automatique</p>
        <p>📧 herve0391@gmail.com | 📱 +228 93873463</p>
    </div>
</div>
</body>
</html> 