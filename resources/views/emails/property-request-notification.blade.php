// resources/views/emails/property-request-notification.blade.php
@component('mail::message')
# Nouvelle demande {{ $propertyRequest->request_type === 'buy' ? "d'achat" : "de location" }}

**Bien:** {{ $property->titre }}  
**Type:** {{ $property->type }}  
**Localisation:** {{ $property->location }}  
**Prix:** {{ $property->formatted_price }}  

**Client:**  
- Nom: {{ $propertyRequest->full_name }}  
- Téléphone: {{ $propertyRequest->phone }}  
- Email: {{ $propertyRequest->email }}  
- CNI/Passport: {{ $propertyRequest->id_number }}  

**Message:**  
{{ $propertyRequest->message ?? 'Aucun message' }}

**Modalités:**  
@if($propertyRequest->request_type === 'buy')
Type d'achat: {{ $propertyRequest->purchase_type }}  
@else
Type de contrat: {{ $propertyRequest->contract_type }}  
@endif
Méthode de paiement: {{ $propertyRequest->payment_method }}  

@component('mail::button', ['url' => route('admin.requests.show', $propertyRequest)])
Voir la demande
@endcomponent

Merci,  
{{ config('app.name') }}
@endcomponent