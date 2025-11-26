<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\PropertyRequest;
use App\Models\Contract;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ClientController extends Controller
{
    public function index()
    {
        $clients = Client::withCount(['propertyRequests', 'contracts'])
            ->latest()
            ->paginate(15);

        return view('clients.index', compact('clients'));
    }

    public function create()
    {
        return view('clients.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:clients,email',
            'telephone' => 'required|string|max:20',
            'adresse' => 'nullable|string',
            'ville' => 'nullable|string|max:255',
            'pays' => 'nullable|string|max:255',
            'type_demande' => 'required|in:achat,location',
            'budget_min' => 'nullable|numeric|min:0',
            'budget_max' => 'nullable|numeric|min:0',
            'profession' => 'nullable|string|max:255',
            'revenu_mensuel' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string'
        ]);

        Client::create($request->all());

        return redirect()->route('clients.index')
            ->with('success', 'Client créé avec succès !');
    }

    public function show(Client $client)
    {
        $client->load(['propertyRequests.property', 'contracts.property']);
        
        $statistics = [
            'total_requests' => $client->propertyRequests->count(),
            'pending_requests' => $client->propertyRequests->where('statut', 'nouveau')->count(),
            'active_contracts' => $client->contracts->where('statut', 'actif')->count(),
            'total_contracts' => $client->contracts->count()
        ];

        return view('clients.show', compact('client', 'statistics'));
    }

    public function edit(Client $client)
    {
        return view('clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:clients,email,' . $client->id,
            'telephone' => 'required|string|max:20',
            'adresse' => 'nullable|string',
            'ville' => 'nullable|string|max:255',
            'pays' => 'nullable|string|max:255',
            'type_demande' => 'required|in:achat,location',
            'budget_min' => 'nullable|numeric|min:0',
            'budget_max' => 'nullable|numeric|min:0',
            'profession' => 'nullable|string|max:255',
            'revenu_mensuel' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string'
        ]);

        $client->update($request->all());

        return redirect()->route('clients.show', $client)
            ->with('success', 'Client mis à jour avec succès !');
    }

    public function destroy(Client $client)
    {
        $client->delete();
        
        return redirect()->route('clients.index')
            ->with('success', 'Client supprimé avec succès !');
    }

    public function requests(Client $client)
    {
        $requests = $client->propertyRequests()
            ->with('property')
            ->latest()
            ->paginate(10);

        return view('clients.requests', compact('client', 'requests'));
    }

    public function contracts(Client $client)
    {
        $contracts = $client->contracts()
            ->with('property')
            ->latest()
            ->paginate(10);

        return view('clients.contracts', compact('client', 'contracts'));
    }
}
