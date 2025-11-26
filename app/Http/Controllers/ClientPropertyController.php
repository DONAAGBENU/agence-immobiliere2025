<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClientPropertyController extends Controller
{
    

    public function index()
    {
        // Les admins voient toutes les propriétés, les users normaux voient seulement les leurs
        if (Auth::user()->isAdmin()) {
            $properties = Property::with('images')->latest()->get();
        } else {
            $properties = Auth::user()->properties()->with('images')->get();
        }

        return view('properties-client.index', compact('properties'));
    }

    public function create()
    {
        // Les admins sont redirigés vers l'interface admin complète
        if (Auth::user()->isAdmin()) {
            return redirect()->route('properties.create');
        }
        
        return view('properties-client.create');
    }

    public function store(Request $request)
    {
        // Validation des données
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'required|string',
            'adresse' => 'required|string|max:255',
            'prix' => 'required|numeric|min:0',
            'type' => 'required|string',
            'chambres' => 'nullable|integer|min:0',
            'salles_de_bain' => 'nullable|integer|min:0',
            'surface' => 'required|numeric|min:0',
            'statut' => 'required|string',
            'transaction' => 'required|string',
            'localisation' => 'required|string',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        // Création de la propriété avec l'ID de l'utilisateur connecté
        $property = Auth::user()->properties()->create([
            'titre' => $validated['titre'],
            'description' => $validated['description'],
            'adresse' => $validated['adresse'],
            'prix' => $validated['prix'],
            'type' => $validated['type'],
            'chambres' => $validated['chambres'] ?? 0,
            'surface' => $validated['surface'],
            'status' => $validated['statut'],
            'transaction' => $validated['transaction'],
            'ville' => $validated['localisation'],
        ]);

        // Gestion des images
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('properties', 'public');
                $property->images()->create(['image_path' => $path]);
            }
        }

        return redirect()->route('client.properties.index')
                         ->with('success', 'Bien ajouté avec succès!');
    }

    public function show(Property $property)
    {
        return view('properties-client.show', compact('property'));
    }

    public function edit(Property $property)
    {
        $adminEmails = ['donaagbenu2000@gmail.com', 'herve0391@gmail.com'];
        $isAdmin = in_array(strtolower(Auth::user()->email), $adminEmails);
        if (!$isAdmin && $property->user_id !== Auth::id()) {
            abort(403, 'Accès non autorisé');
        }
        return view('properties-client.edit', compact('property'));
    }

    public function update(Request $request, Property $property)
    {
        $adminEmails = ['donaagbenu2000@gmail.com', 'herve0391@gmail.com'];
        $isAdmin = in_array(strtolower(Auth::user()->email), $adminEmails);
        if (!$isAdmin && $property->user_id !== Auth::id()) {
            abort(403, 'Accès non autorisé');
        }

        // Validation et mise à jour
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'required|string',
            'adresse' => 'required|string|max:255',
            'prix' => 'required|numeric|min:0',
            'type' => 'required|string',
            'chambres' => 'nullable|integer|min:0',
            'salles_de_bain' => 'nullable|integer|min:0',
            'surface' => 'required|numeric|min:0',
            'statut' => 'required|string',
            'transaction' => 'required|string',
            'localisation' => 'required|string',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $property->update([
            'titre' => $validated['titre'],
            'description' => $validated['description'],
            'adresse' => $validated['adresse'],
            'prix' => $validated['prix'],
            'type' => $validated['type'],
            'chambres' => $validated['chambres'] ?? 0,
            'surface' => $validated['surface'],
            'status' => $validated['statut'],
            'transaction' => $validated['transaction'],
            'ville' => $validated['localisation'],
        ]);

        // Gestion des nouvelles images
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('properties', 'public');
                $property->images()->create(['image_path' => $path]);
            }
        }

        return redirect()->route('client.properties.index')
                         ->with('success', 'Bien modifié avec succès!');
    }

    public function destroy(Property $property)
    {
        $adminEmails = ['donaagbenu2000@gmail.com', 'herve0391@gmail.com'];
        $isAdmin = in_array(strtolower(Auth::user()->email), $adminEmails);
        if (!$isAdmin && $property->user_id !== Auth::id()) {
            abort(403, 'Accès non autorisé');
        }

        $property->delete();

        return redirect()->route('client.properties.index')
                         ->with('success', 'Bien supprimé avec succès!');
    }
}