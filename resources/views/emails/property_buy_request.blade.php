<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Demande d'achat de bien immobilier</title>
</head>
<body>
    <h2>Nouvelle demande d'achat</h2>

   <p><strong>Nom du client :</strong> {{ $data['client']['full_name'] ?? 'Non renseigné' }}</p>
<p><strong>Téléphone :</strong> {{ $data['client']['phone'] ?? 'Non renseigné' }}</p>
<p><strong>Email :</strong> {{ $data['client']['email'] ?? 'Non renseigné' }}</p>

<p><strong>Type de contrat :</strong> {{ $data['details']['purchase_type'] ?? 'Non précisé' }}</p>
<p><strong>Méthode de paiement :</strong> {{ $data['details']['payment_method'] ?? 'Non précisée' }}</p>

@if (!empty($data['client']['message']))
    <p><strong>Message du client :</strong><br>{{ $data['client']['message'] }}</p>
@endif


    <hr>
    <p><strong>Bien concerné :</strong> {{ $data['property_title'] ?? 'Non précisé' }}</p>
</body>
</html>
