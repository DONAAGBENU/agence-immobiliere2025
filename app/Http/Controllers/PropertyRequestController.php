<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;

use App\Models\Property;
use App\Models\Client;
use App\Models\PropertyRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\PropertyRequestNotification;
use App\Mail\ClientConfirmation;

class PropertyRequestController extends Controller
{
    public function storeBuy(Request $request, Property $property)
    {
        return $this->storeRequest($request, $property, 'buy');
    }

    public function storeRent(Request $request, Property $property)
    {
        return $this->storeRequest($request, $property, 'rent');
    }

    private function storeRequest(Request $request, Property $property, $type)
{
    $validated = $request->validate([
        'full_name' => 'required|string|max:255',
        'phone' => 'required|string|max:20',
        'email' => 'required|email|max:255',
        'id_number' => 'required|string|max:50',
        'message' => 'nullable|string',
        'contract_type' => 'required_if:type,rent|string',
        'purchase_type' => 'required_if:type,buy|string',
        'payment_method' => 'required|in:yas,flooz,bancaire', // Modifiez ici
    ]);

    $requestData = [
        'property_id' => $property->id,
        'client_id' => Auth::id() ?? null, // ⚠️ vérifier si tu veux 'user_id' ou 'client_id'

        'nom_client' => $validated['full_name'],
        'telephone_client' => $validated['phone'],
        'email_client' => $validated['email'],
        'id_number' => $validated['id_number'],
        'message' => $validated['message'] ?? null,
        'type_demande' => $type === 'buy' ? 'achat' : 'location',

        'contract_type' => $type === 'rent' ? $validated['contract_type'] : null,
        'mode_paiement_prefere' => $validated['payment_method'],
        'statut' => 'nouveau',
        'date_demande' => now()
    ];

    $propertyRequest = PropertyRequest::create($requestData);

    $this->sendAdminNotification($propertyRequest, $property);
    $this->sendClientConfirmation($propertyRequest, $property);

    return redirect()->back()->with('success', 'Votre demande a été enregistrée avec succès !');
}


    private function sendAdminNotification($propertyRequest, $property)
    {
        $adminEmails = ['donaagbenu2000@gmail.com', 'herve0391@gmail.com'];

        foreach ($adminEmails as $email) {
            Mail::to($email)->send(new PropertyRequestNotification($propertyRequest, $property));
        }

        $this->sendWhatsAppNotification($propertyRequest, $property);
    }

    private function sendClientConfirmation($propertyRequest, $property)
    {
        Mail::to($propertyRequest->email)->send(new ClientConfirmation($propertyRequest, $property));
    }

    private function sendWhatsAppNotification($propertyRequest, $property)
    {
        $message = $this->formatWhatsAppMessage($propertyRequest, $property);
        $phone = "22893873463";
        // Implémenter l’envoi via WhatsApp ici (Twilio, ChatAPI...)
    }

    private function formatWhatsAppMessage($propertyRequest, $property)
    {
        $type = $propertyRequest->request_type === 'buy' ? "d'achat" : "de location";
        return "Nouvelle demande $type:\n" .
            "Bien: {$property->titre}\n" .
            "Client: {$propertyRequest->full_name}\n" .
            "Tél: {$propertyRequest->phone}\n" .
            "Consulter le dashboard pour plus de détails.";
    }

    public function index()
    {
        $requests = PropertyRequest::with(['property', 'client'])->latest()->paginate(15);

        $statistics = [
            'total' => PropertyRequest::count(),
            'nouveau' => PropertyRequest::where('statut', 'nouveau')->count(),
            'traite' => PropertyRequest::where('statut', 'traite')->count(),
            'en_cours' => PropertyRequest::where('statut', 'en_cours')->count()
        ];

        return view('property-requests.index', compact('requests', 'statistics'));
    }

    public function create()
    {
        $properties = Property::all();
        $clients = Client::all();

        return view('property-requests.create', compact('properties', 'clients'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'property_id' => 'required|exists:properties,id',
            'client_id' => 'nullable|exists:clients,id',
            'type_demande' => 'required|in:achat,location,visite',
            'mode_contact' => 'required|in:email,whatsapp',
            'mode_paiement_prefere' => 'required|in:yas,flooz,especes,bancaire',
            'message' => 'nullable|string',
            'telephone_client' => 'required|string|max:20',
            'email_client' => 'required|email|max:255',
            'nom_client' => 'required|string|max:255',
            'budget_client' => 'nullable|numeric|min:0',
            'urgence' => 'required|in:faible,moyenne,elevee'
        ]);

        PropertyRequest::create($request->all());

        return redirect()->route('property-requests.index')->with('success', 'Demande créée avec succès !');
    }

    public function show(PropertyRequest $propertyRequest)
    {
        $propertyRequest->load(['property.images', 'client']);

        return view('property-requests.show', compact('propertyRequest'));
    }

    public function edit(PropertyRequest $propertyRequest)
    {
        $properties = Property::all();
        $clients = Client::all();

        return view('property-requests.edit', compact('propertyRequest', 'properties', 'clients'));
    }

    public function update(Request $request, PropertyRequest $propertyRequest)
    {
        $request->validate([
            'property_id' => 'required|exists:properties,id',
            'client_id' => 'nullable|exists:clients,id',
            'type_demande' => 'required|in:achat,location,visite',
            'mode_contact' => 'required|in:email,whatsapp',
            'mode_paiement_prefere' => 'required|in:yas,flooz,especes,bancaire',
            'message' => 'nullable|string',
            'telephone_client' => 'required|string|max:20',
            'email_client' => 'required|email|max:255',
            'nom_client' => 'required|string|max:255',
            'budget_client' => 'nullable|numeric|min:0',
            'urgence' => 'required|in:faible,moyenne,elevee',
            'notes_admin' => 'nullable|string'
        ]);

        $propertyRequest->update($request->all());

        return redirect()->route('property-requests.show', $propertyRequest)->with('success', 'Demande mise à jour avec succès !');
    }

    public function destroy(PropertyRequest $propertyRequest)
    {
        $propertyRequest->delete();

        return redirect()->route('property-requests.index')->with('success', 'Demande supprimée avec succès !');
    }

    public function updateStatus(Request $request, PropertyRequest $propertyRequest)
    {
        $request->validate([
            'statut' => 'required|in:nouveau,traite,en_cours,termine,annule'
        ]);

        $propertyRequest->update([
            'statut' => $request->statut,
            'date_traitement' => $request->statut !== 'nouveau' ? now() : null
        ]);

        return redirect()->route('property-requests.show', $propertyRequest)->with('success', 'Statut mis à jour avec succès !');
    }

    public function resendNotification(PropertyRequest $propertyRequest)
    {
        $property = $propertyRequest->property;

        $propertyRequest->update([
            'email_envoye' => false,
            'whatsapp_envoye' => false
        ]);

        app(\App\Services\NotificationService::class)->sendPropertyRequestNotification($propertyRequest, $property);

        return redirect()->route('property-requests.show', $propertyRequest)->with('success', 'Notifications renvoyées avec succès !');
    }

    public function convertToContract(PropertyRequest $propertyRequest)
    {
        $propertyRequest->load(['property', 'client']);

        return redirect()->route('contracts.create', [
            'property_id' => $propertyRequest->property_id,
            'client_id' => $propertyRequest->client_id,
            'type_contrat' => $propertyRequest->type_demande === 'achat' ? 'vente' : 'location'
        ]);
    }
}
