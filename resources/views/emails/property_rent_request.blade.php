<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Demande de location de bien immobilier</title>
</head>
<body>
    <h2>Nouvelle demande de location</h2>

    <p><strong>Nom du client :</strong> {{ $data['full_name'] }}</p>

    <p><strong>Téléphone :</strong> {{ $data['phone'] }}</p>
    <p><strong>Email :</strong> {{ $data['email'] ?? 'Non renseigné' }}</p>

    <p><strong>Type de contrat :</strong> {{ $data['contract_type'] }}</p>
    <p><strong>Méthode de paiement :</strong> {{ $data['payment_method'] }}</p>

    @if (!empty($data['message']))
        <p><strong>Message du client :</strong><br>{{ $data['message'] }}</p>
    @endif

    <hr>
    <p><strong>Bien concerné :</strong> {{ $data['property_title'] ?? 'Non précisé' }}</p>
</body>
</html>
