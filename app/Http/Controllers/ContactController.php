<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\PropertyRequest;
use App\Models\Client;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ContactController extends Controller
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    public function showContactForm($propertyId)
    {
        $property = Property::with('images')->findOrFail($propertyId);
        return view('contact.form', compact('property'));
    }

    public function submitRequest(Request $request, $propertyId)
    {
        $property = Property::findOrFail($propertyId);

        $validator = Validator::make($request->all(), [
            'nom_client' => 'required|string|max:255',
            'telephone_client' => 'required|string|max:20',
            'email_client' => 'required|email|max:255',
            'type_demande' => 'required|in:achat,location,visite',
            'mode_contact' => 'required|in:email,whatsapp',
            'mode_paiement_prefere' => 'required|in:yas,flooz,especes,bancaire',
            'message' => 'nullable|string|max:1000',
            'budget_client' => 'nullable|numeric|min:0',
            'urgence' => 'required|in:faible,moyenne,elevee'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            // Créer ou récupérer le client
            $client = Client::firstOrCreate(
                ['email' => $request->email_client],
                [
                    'nom' => $request->nom_client,
                    'prenom' => explode(' ', $request->nom_client)[0] ?? '',
                    'telephone' => $request->telephone_client,
                    'type_demande' => $request->type_demande,
                    'source_contact' => 'site_web',
                    'statut' => 'nouveau'
                ]
            );

            // Créer la demande
            $propertyRequest = PropertyRequest::create([
                'client_id' => $client->id,
                'property_id' => $property->id,
                'type_demande' => $request->type_demande,
                'mode_contact' => $request->mode_contact,
                'mode_paiement_prefere' => $request->mode_paiement_prefere,
                'message' => $request->message,
                'telephone_client' => $request->telephone_client,
                'email_client' => $request->email_client,
                'nom_client' => $request->nom_client,
                'budget_client' => $request->budget_client,
                'urgence' => $request->urgence,
                'source_trafic' => 'site_web',
                'statut' => 'nouveau'
            ]);

            // Envoyer les notifications
            $this->notificationService->sendPropertyRequestNotification($propertyRequest, $property);

            DB::commit();

            return redirect()->back()->with('success', 
                'Votre demande a été envoyée avec succès ! Nous vous contacterons bientôt via ' . 
                ($request->mode_contact === 'email' ? 'email' : 'WhatsApp') . '.'
            );

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Une erreur est survenue. Veuillez réessayer.');
        }
    }

    public function showSuccess()
    {
        return view('contact.success');
    }

    public function showWhatsAppLink($propertyId)
    {
        $property = Property::findOrFail($propertyId);
        
        $message = "Bonjour ! Je suis intéressé(e) par votre propriété : {$property->titre}\n\n" .
                   "📍 Localisation : {$property->location}\n" .
                   "💰 Prix : {$property->formatted_price}\n" .
                   "🏘️ Type : {$property->type}\n" .
                   "📏 Surface : {$property->surface}m²\n" .
                   "🛏️ Chambres : {$property->rooms}\n\n" .
                   "Pouvez-vous me donner plus d'informations ?";

        $whatsappUrl = "https://wa.me/22893873463?text=" . urlencode($message);
        
        return redirect($whatsappUrl);
    }

    public function showEmailForm($propertyId)
    {
        $property = Property::findOrFail($propertyId);
        return view('contact.email-form', compact('property'));
    }
}
