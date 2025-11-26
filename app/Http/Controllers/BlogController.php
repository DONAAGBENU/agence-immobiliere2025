<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

use App\Models\Property;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index()
    {
        $biens = Property::with(['images' => function($query) {
            $query->orderBy('order', 'asc');
        }])->latest()->paginate(10);
        return view('blog.index', compact('biens'));
    }

    public function show($id)
    {
        $bien = Property::with(['images' => function($query) {
            $query->orderBy('order', 'asc');
        }])->findOrFail($id);
        return view('blog.show', compact('bien'));
    }

    public function create()
    {
        return view('blog.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'required|string',
            'type' => 'required|string', // maison, appartement...
            'transaction' => 'required|string', // vente, location
            'prix' => 'required|numeric',
            'ville' => 'required|string',
            'adresse' => 'nullable|string',
            'surface' => 'nullable|numeric',
            'chambres' => 'nullable|integer',
            'etages' => 'nullable|integer',
            'paiement' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        // Upload image
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('properties', 'public');
        }

        // Ajout de l'utilisateur connecté
        $validated['user_id'] = Auth::id();

        Property::create($validated);

        return redirect()->route('blog.index')->with('success', 'Bien ajouté avec succès!');
    }
}
