<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmation de votre demande</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
            border-radius: 10px 10px 0 0;
        }
        .content {
            background: #f8f9fa;
            padding: 30px;
            border-radius: 0 0 10px 10px;
        }
        .property-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin: 20px 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .property-image {
            width: 100%;
            max-width: 300px;
            height: 200px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 15px;
        }
        .property-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin: 15px 0;
        }
        .detail-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .price {
            font-size: 24px;
            font-weight: bold;
            color: #28a745;
            text-align: center;
            margin: 15px 0;
        }
        .contact-info {
            background: #e3f2fd;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            color: #666;
        }
        .btn {
            display: inline-block;
            padding: 12px 24px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin: 10px 5px;
        }
        .btn:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🏠 Confirmation de votre demande</h1>
        <p>Merci de votre intérêt pour notre propriété !</p>
    </div>

    <div class="content">
        <p>Bonjour <strong>{{ $request->nom_client }}</strong>,</p>
        
        <p>Nous avons bien reçu votre demande pour la propriété suivante :</p>

        <div class="property-card">
            @if($property->images->count() > 0)
                <img src="{{ asset('storage/' . $property->images->first()->path) }}" 
                     alt="{{ $property->titre }}" class="property-image">
            @endif
            
            <h2>{{ $property->titre }}</h2>
            
            <div class="price">{{ $property->formatted_price }}</div>
            
            <div class="property-details">
                <div class="detail-item">
                    <span>📍</span>
                    <span>{{ $property->location }}</span>
                </div>
                <div class="detail-item">
                    <span>🏘️</span>
                    <span>{{ $property->type }}</span>
                </div>
                <div class="detail-item">
                    <span>📏</span>
                    <span>{{ $property->surface }}m²</span>
                </div>
                <div class="detail-item">
                    <span>🛏️</span>
                    <span>{{ $property->rooms }} chambres</span>
                </div>
            </div>

            <p><strong>Description :</strong></p>
            <p>{{ $property->description }}</p>
        </div>

        <div class="contact-info">
            <h3>📋 Détails de votre demande</h3>
            <p><strong>Type de demande :</strong> {{ ucfirst($request->type_demande) }}</p>
            <p><strong>Mode de paiement préféré :</strong> {{ ucfirst($request->mode_paiement_prefere) }}</p>
            <p><strong>Niveau d'urgence :</strong> {{ ucfirst($request->urgence) }}</p>
            @if($request->budget_client)
                <p><strong>Budget :</strong> {{ number_format($request->budget_client, 0, ',', ' ') }} FCFA</p>
            @endif
            @if($request->message)
                <p><strong>Votre message :</strong></p>
                <p><em>"{{ $request->message }}"</em></p>
            @endif
        </div>

        <h3>📞 Prochaines étapes</h3>
        <p>Notre équipe va examiner votre demande et vous contacter dans les plus brefs délais via :</p>
        <ul>
            @if($request->mode_contact === 'email')
                <li>📧 <strong>Email</strong> à l'adresse : {{ $request->email_client }}</li>
            @else
                <li>💬 <strong>WhatsApp</strong> au numéro : {{ $request->telephone_client }}</li>
            @endif
        </ul>

        <p>Nous vous proposerons alors :</p>
        <ul>
            <li>✅ Une visite de la propriété</li>
            <li>✅ Les conditions détaillées</li>
            <li>✅ Les modalités de paiement</li>
            <li>✅ La signature du contrat</li>
        </ul>

        <div style="text-align: center; margin: 30px 0;">
            <a href="https://wa.me/22893873463" class="btn">💬 Nous contacter sur WhatsApp</a>
            <a href="mailto:herve0391@gmail.com" class="btn">📧 Nous envoyer un email</a>
        </div>

        <div class="footer">
            <p><strong>Agence Immobilière</strong></p>
            <p>📧 herve0391@gmail.com</p>
            <p>📱 +228 93873463</p>
            <p>📍 Togo</p>
            <p><small>Cet email a été envoyé automatiquement suite à votre demande sur notre site web.</small></p>
        </div>
    </div>
</body>
</html> 