<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouvelle demande de propriété</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f8f9fa; color: #222; }
        .container { background: #fff; border-radius: 10px; max-width: 600px; margin: 30px auto; box-shadow: 0 2px 10px rgba(0,0,0,0.07); padding: 30px; }
        .header { background: #4f46e5; color: #fff; padding: 20px; border-radius: 10px 10px 0 0; text-align: center; }
        .property { margin: 20px 0; }
        .property-title { font-size: 1.3em; font-weight: bold; }
        .details { margin: 10px 0; }
        .footer { margin-top: 30px; color: #888; font-size: 0.95em; text-align: center; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h2>Nouvelle demande de propriété reçue</h2>
    </div>
    <div class="property">
        <div class="property-title">{{ $property->titre }}</div>
        <div class="details">
            <p><strong>Type de demande :</strong> {{ ucfirst($request->type_demande) }}</p>
            <p><strong>Client :</strong> {{ $request->nom_client }}</p>
            <p><strong>Téléphone :</strong> {{ $request->telephone_client }}</p>
            <p><strong>Email :</strong> {{ $request->email_client }}</p>
            <p><strong>Mode de contact :</strong> {{ $request->mode_contact }}</p>
            <p><strong>Mode de paiement :</strong> {{ $request->mode_paiement_prefere }}</p>
            <p><strong>Urgence :</strong> {{ ucfirst($request->urgence) }}</p>
            @if($request->budget_client)
                <p><strong>Budget :</strong> {{ number_format($request->budget_client, 0, ',', ' ') }} FCFA</p>
            @endif
            @if($request->message)
                <p><strong>Message du client :</strong></p>
                <p><em>"{{ $request->message }}"</em></p>
            @endif
        </div>
    </div>
    <div class="footer">
        <p>Agence Immobilière - Notification automatique</p>
        <p>📧 herve0391@gmail.com | 📱 +228 93873463</p>
    </div>
</div>
</body>
</html> 