
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Contrat #{{ $contract->id }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            line-height: 1.6;
            margin: 40px;
        }

        header {
            border-bottom: 1px solid #333;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        header h1 {
            margin: 0;
        }

        .logo {
            float: right;
            width: 100px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table th, table td {
            border: 1px solid #ccc;
            padding: 8px;
        }

        .section-title {
            margin-top: 30px;
            font-size: 16px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .footer {
            position: fixed;
            bottom: 30px;
            text-align: center;
            font-size: 10px;
            color: #999;
        }
    </style>
</head>
<body>

<header>
    <img src="{{ public_path('images/logo.png') }}" class="logo" alt="Logo">
    <h1>Contrat de location</h1>
    <p>Contrat N° <strong>{{ $contract->id }}</strong></p>
</header>

<p><strong>Date de signature :</strong> {{ $contract->signed_at ? $contract->signed_at->format('d/m/Y') : 'Non défini' }}</p>

<div class="section-title">Informations du client</div>
<table>
    <tr>
        <th>Nom</th>
        <td>{{ $contract->client->name ?? 'Nom du client' }}</td>
    </tr>
    <tr>
        <th>Email</th>
        <td>{{ $contract->client->email ?? '-' }}</td>
    </tr>
    <tr>
        <th>Téléphone</th>
        <td>{{ $contract->client->phone ?? '-' }}</td>
    </tr>
</table>

<div class="section-title">Détails du contrat</div>
<table>
    <tr>
        <th>Durée</th>
        <td>{{ $contract->duration ?? '-' }} mois</td>
    </tr>
    <tr>
        <th>Description</th>
        <td>{{ $contract->description ?? '-' }}</td>
    </tr>
    <tr>
        <th>Montant</th>
        <td>{{ $contract->amount ? number_format($contract->amount, 0, ',', ' ') . ' FCFA' : '-' }}</td>
    </tr>
</table>

<div class="footer">
    © {{ date('Y') }} Agence Immobilière. Tous droits réservés.
</div>

</body>
</html>
