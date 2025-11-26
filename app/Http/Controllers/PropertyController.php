<?php

namespace App\Http\Controllers;

use App\Mail\PropertyBuyMail;
use App\Mail\PropertyRentRequest;
use App\Mail\PropertyBuyRequest;
use App\Models\Property;
use App\Models\PropertyImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class PropertyController extends Controller
{
    /**
     * Vérifier si l'utilisateur est admin
     */
    private function isAdmin($user)
    {
        $adminEmails = ['admin@agence.com'];
        return in_array(strtolower($user->email), $adminEmails) || 
               (isset($user->role) && $user->role === 'admin');
    }
    public function index()
    {
        $properties = Property::with(['images' => function($query) {
            $query->orderBy('order', 'asc');
        }])->orderBy('updated_at', 'desc')->get();
        
        return view('dashboard', compact('properties'));
    }

    public function create(Request $request)
    {
        // Vérification admin STRICTE
        $user = $request->user();
        if (!$user || $user->email !== 'admin@agence.com') {
            abort(403, 'Accès réservé aux administrateurs.');
        }
        
        return view('properties.create');
    }

    public function store(Request $request)
    {
        // Vérification admin STRICTE
        $user = $request->user();
        if (!$user || $user->email !== 'admin@agence.com') {
            abort(403, 'Accès réservé aux administrateurs.');
        }

        $validated = $request->validate([
            'type' => 'required|string|max:255',
            'titre' => 'required|string|max:255',
            'description' => 'required|string',
            'prix' => 'required|numeric',
            'surface' => 'required|numeric',
            'rooms' => 'required|integer',
            'location' => 'required|string',
            'transaction' => 'required|string|in:vente,location',
            'images' => 'required|array|max:20',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $property = Property::create([
            'type' => $request->type,
            'titre' => $request->titre,
            'description' => $request->description,
            'prix' => $request->prix,
            'surface' => $request->surface,
            'rooms' => $request->rooms,
            'location' => $request->location,
            'transaction' => $request->transaction,
            'user_id' => $request->user()->id
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $filename = time() . '_' . $image->getClientOriginalName();
                $path = $image->storeAs('properties', $filename, 'public');
                
                PropertyImage::create([
                    'property_id' => $property->id,
                    'image_path' => $path,
                    'order' => $index + 1
                ]);
            }
        }

        return redirect()->route('dashboard')
            ->with([
                'success' => 'Bien ajouté avec succès!',
                'highlight' => $property->id
            ]);
    }

    public function show(Property $property)
    {
        $property->load(['images' => function($query) {
            $query->orderBy('order', 'asc');
        }]);
        
        return view('properties.show', compact('property'));
    }

    public function edit(Request $request, Property $property)
    {
      //  if (!$request->user()->isAdmin()) {
         //   abort(403, 'Action non autorisée');
       // }

        $property->load(['images' => function($query) {
            $query->orderBy('order', 'asc');
        }]);
        
        return view('properties.edit', compact('property'));
    }

  public function update(Request $request, Property $property)
{
    // if (!$request->user()->isAdmin()) {
    //    abort(403, 'Action non autorisée');
    // }

    $validated = $request->validate([
        'type' => 'required|string|max:255',
        'titre' => 'required|string|max:255',
        'description' => 'required|string',
        'prix' => 'required|numeric',
        'surface' => 'required|numeric',
        'rooms' => 'required|integer',
        'location' => 'required|string',
        'transaction' => 'required|in:vente,location',
        'new_images' => 'nullable|array|max:' . (20 - $property->images->count()),
        'new_images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048'
    ]);

    $property->update($request->except('new_images'));

    if ($request->hasFile('new_images')) {
        $currentCount = $property->images()->count();
        foreach ($request->file('new_images') as $index => $image) {
            $filename = time() . '_' . $image->getClientOriginalName();
            $path = $image->storeAs('properties', $filename, 'public');
            
            PropertyImage::create([
                'property_id' => $property->id,
                'image_path' => $path,
                'order' => $currentCount + $index + 1
            ]);
        }
    }

    return redirect()->route('dashboard')
        ->with([
            'success' => 'Bien #' . $property->id . ' modifié avec succès!',
            'highlight' => $property->id
        ]);
}

    public function destroy(Request $request, Property $property)
    {
       // if (!$request->user()->isAdmin()) {
        //    abort(403, 'Action non autorisée');
       // }

        foreach ($property->images as $image) {
            Storage::disk('public')->delete($image->image_path);
            $image->delete();
        }

        $property->delete();

        return redirect()->route('dashboard')
            ->with('success', 'Bien supprimé avec succès');
    }

    public function destroyImage(Request $request, PropertyImage $image)
    {
        //if (!$request->user()->isAdmin()) {
          //  abort(403, 'Action non autorisée');
       // }

        Storage::disk('public')->delete($image->image_path);
        $image->delete();
        
        return back()->with('success', 'Image supprimée avec succès');
    }

    public function updateImageOrder(Request $request, Property $property)
    {
       // if (!$request->user()->isAdmin()) {
         //   abort(403, 'Action non autorisée');
       // }

        foreach ($request->order as $order => $id) {
            PropertyImage::where('id', $id)
                ->update(['order' => $order + 1]);
        }
        
        return response()->json(['success' => true]);
    }

    public function showRentForm(Property $property)
    {
       // if ($property->transaction !== 'location') {
            abort(404, 'Ce bien n\'est pas disponible à la location');
       // }

        return view('properties.rent', compact('property'));
    }

    public function processRent(Request $request, Property $property)
    {
       // if ($property->transaction !== 'location') {
        //    abort(404, 'Ce bien n\'est pas disponible à la location');
        //}

        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'id_number' => 'required|string|max:50',
            'message' => 'nullable|string',
            'contract_type' => 'required|in:standard,long_term,short_term',
            'payment_method' => 'required|in:credit_card,mobile_money,international,cash'
        ]);

        // Envoi par email
        Mail::to('herve0391@gmail.com')->send(new PropertyRentRequest($property, $validated));

        // Message WhatsApp
        $whatsappMessage = "Nouvelle demande de location\n\n";
        $whatsappMessage .= "Propriété: {$property->titre}\n";
        $whatsappMessage .= "Prix: {$property->formatted_price}/mois\n";
        $whatsappMessage .= "Localisation: {$property->location}\n\n";
        $whatsappMessage .= "Client:\n";
        $whatsappMessage .= "- Nom: {$validated['full_name']}\n";
        $whatsappMessage .= "- Téléphone: {$validated['phone']}\n";
        $whatsappMessage .= "- Email: {$validated['email']}\n";
        $whatsappMessage .= "- CNI/Passport: {$validated['id_number']}\n\n";
        $whatsappMessage .= "Détails:\n";
        $whatsappMessage .= "- Type de contrat: " . ucfirst(str_replace('_', ' ', $validated['contract_type'])) . "\n";
        $whatsappMessage .= "- Méthode de paiement: " . ucfirst(str_replace('_', ' ', $validated['payment_method']));

        $encodedMessage = urlencode($whatsappMessage);
        $whatsappUrl = "https://wa.me/22893873463?text=" . $encodedMessage;

        return redirect()->route('properties.show', $property)
            ->with([
                'success' => 'Votre demande de location a été envoyée avec succès!',
                'whatsapp_url' => $whatsappUrl
            ]);
    }

    public function showBuyForm(Property $property)
    {
       // if ($property->transaction !== 'vente') {
          //  abort(404, 'Ce bien n\'est pas disponible à la vente');
       // }

        return view('properties.buy', compact('property'));
    }

    public function processBuy(Request $request, Property $property)
    {
       // if ($property->transaction !== 'vente') {
         //   abort(404, 'Ce bien n\'est pas disponible à la vente');
       // }

        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'id_number' => 'required|string|max:50',
            'message' => 'nullable|string',
            'purchase_type' => 'required|in:full,installment,partial',
            'payment_method' => 'required|in:bank_transfer,mobile_money,international,cash'
        ]);

        // Création d'un tableau avec toutes les données nécessaires
        $data = [
            'property' => $property,
            'client' => $validated,
            'details' => [
                'purchase_type' => $validated['purchase_type'],
                'payment_method' => $validated['payment_method']
            ]
        ];

        // Envoi par email
        Mail::to('herve0391@gmail.com')->send(new PropertyBuyRequest($data));

        // Message WhatsApp
        $whatsappMessage = "Nouvelle demande d'achat\n\n";
        $whatsappMessage .= "Propriété: {$property->titre}\n";
        $whatsappMessage .= "Prix: {$property->formatted_price}\n";
        $whatsappMessage .= "Localisation: {$property->location}\n\n";
        $whatsappMessage .= "Client:\n";
        $whatsappMessage .= "- Nom: {$validated['full_name']}\n";
        $whatsappMessage .= "- Téléphone: {$validated['phone']}\n";
        $whatsappMessage .= "- Email: {$validated['email']}\n";
        $whatsappMessage .= "- CNI/Passport: {$validated['id_number']}\n\n";
        $whatsappMessage .= "Modalités:\n";
        $whatsappMessage .= "- Type: " . ucfirst($validated['purchase_type']) . "\n";
        $whatsappMessage .= "- Paiement: " . ucfirst(str_replace('_', ' ', $validated['payment_method']));

        $encodedMessage = urlencode($whatsappMessage);
        $whatsappUrl = "https://wa.me/22893873463?text=" . $encodedMessage;

        return redirect()->route('properties.show', $property)
            ->with([
                'success' => 'Votre demande d\'achat a été envoyée avec succès!',
                'whatsapp_url' => $whatsappUrl
            ]);
    }
}