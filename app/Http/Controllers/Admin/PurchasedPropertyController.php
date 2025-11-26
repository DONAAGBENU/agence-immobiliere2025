<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class PurchasedPropertyController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('admin');
    }

    /**
     * Afficher la liste des propriétés achetées/louées
     */
    public function index()
    {
        // Récupérer toutes les propriétés avec le statut "sold" (achetées/louées)
        $purchasedProperties = Property::where('status', 'sold')
                                      ->with(['user', 'images'])
                                      ->orderBy('created_at', 'desc')
                                      ->get();

        return view('admin.purchased-properties', compact('purchasedProperties'));
    }

    /**
     * Marquer une propriété comme achetée/louée
     */
    public function markAsPurchased(Property $property)
    {
        $property->update([
            'status' => 'sold',
        ]);

        // Ici vous pourriez ajouter une notification par email
        // ou d'autres actions nécessaires

        return redirect()->back()->with('success', 'Propriété marquée comme achetée/louée avec succès !');
    }

    /**
     * Marquer une propriété comme disponible
     */
    public function markAsAvailable(Property $property)
    {
        $property->update([
            'status' => 'available',
        ]);

        return redirect()->back()->with('success', 'Propriété marquée comme disponible avec succès !');
    }

    /**
     * Exporter les données des propriétés achetées
     */
    public function export()
    {
        $purchasedProperties = Property::where('status', 'sold')
                                      ->with(['user', 'images'])
                                      ->orderBy('created_at', 'desc')
                                      ->get();

        // Ici vous pourriez implémenter l'export en CSV ou Excel
        // Pour l'instant, on retourne juste la vue avec les données

        return view('admin.purchased-properties-export', compact('purchasedProperties'));
    }
}
