<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\Client;
use App\Models\Property;
use App\Models\Payment;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ContractController extends Controller
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    public function index()
    {
        $contracts = Contract::with(['client', 'property', 'agent'])
            ->latest()
            ->paginate(15);

        return view('contracts.index', compact('contracts'));
    }

    public function create()
    {
        $clients = Client::all();
        $properties = Property::where('transaction', '!=', 'vendue')->get();
        
        return view('contracts.create', compact('clients', 'properties'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'property_id' => 'required|exists:properties,id',
            'type_contrat' => 'required|in:vente,location',
            'date_debut' => 'required|date',
            'date_fin' => 'nullable|date|after:date_debut',
            'montant' => 'required|numeric|min:0',
            'frequence_paiement' => 'required|in:mensuel,trimestriel,annuel,unique',
            'mode_paiement' => 'required|in:yas,flooz,especes,bancaire',
            'frais_agence' => 'nullable|numeric|min:0',
            'caution' => 'nullable|numeric|min:0',
            'conditions_speciales' => 'nullable|array',
            'notes' => 'nullable|string'
        ]);

        try {
            DB::beginTransaction();

            $contract = Contract::create([
                'numero_contrat' => 'CON-' . date('Y') . '-' . Str::random(8),
                'client_id' => $request->client_id,
                'property_id' => $request->property_id,
                'user_id' => auth()->id(),
                'type_contrat' => $request->type_contrat,
                'date_debut' => $request->date_debut,
                'date_fin' => $request->date_fin,
                'montant' => $request->montant,
                'frequence_paiement' => $request->frequence_paiement,
                'mode_paiement' => $request->mode_paiement,
                'frais_agence' => $request->frais_agence ?? 0,
                'caution' => $request->caution ?? 0,
                'conditions_speciales' => $request->conditions_speciales,
                'notes' => $request->notes,
                'montant_restant' => $request->montant,
                'statut' => 'brouillon'
            ]);

            // Créer le premier paiement si c'est une vente
            if ($request->type_contrat === 'vente') {
                Payment::create([
                    'contract_id' => $contract->id,
                    'numero_paiement' => 'PAY-' . date('Y') . '-' . Str::random(8),
                    'montant' => $request->montant,
                    'mode_paiement' => $request->mode_paiement,
                    'date_echeance' => $request->date_debut,
                    'statut' => 'en_attente',
                    'devise' => 'FCFA'
                ]);
            }

            // Envoyer notification
            $this->notificationService->sendContractNotification($contract);

            DB::commit();

            return redirect()->route('contracts.show', $contract)
                ->with('success', 'Contrat créé avec succès !');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erreur lors de la création du contrat.');
        }
    }

    public function show(Contract $contract)
    {
        $contract->load(['client', 'property', 'agent', 'payments']);
        
        return view('contracts.show', compact('contract'));
    }

    public function edit(Contract $contract)
    {
        $clients = Client::all();
        $properties = Property::all();
        
        return view('contracts.edit', compact('contract', 'clients', 'properties'));
    }

    public function update(Request $request, Contract $contract)
    {
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'property_id' => 'required|exists:properties,id',
            'type_contrat' => 'required|in:vente,location',
            'date_debut' => 'required|date',
            'date_fin' => 'nullable|date|after:date_debut',
            'montant' => 'required|numeric|min:0',
            'frequence_paiement' => 'required|in:mensuel,trimestriel,annuel,unique',
            'mode_paiement' => 'required|in:yas,flooz,especes,bancaire',
            'frais_agence' => 'nullable|numeric|min:0',
            'caution' => 'nullable|numeric|min:0',
            'conditions_speciales' => 'nullable|array',
            'notes' => 'nullable|string'
        ]);

        $contract->update($request->all());

        return redirect()->route('contracts.show', $contract)
            ->with('success', 'Contrat mis à jour avec succès !');
    }

    public function destroy(Contract $contract)
    {
        $contract->delete();
        
        return redirect()->route('contracts.index')
            ->with('success', 'Contrat supprimé avec succès !');
    }

    public function sign(Contract $contract)
    {
        $contract->update([
            'statut' => 'signe',
            'date_signature' => now()
        ]);

        return redirect()->route('contracts.show', $contract)
            ->with('success', 'Contrat signé avec succès !');
    }

    public function activate(Contract $contract)
    {
        $contract->update(['statut' => 'actif']);

        return redirect()->route('contracts.show', $contract)
            ->with('success', 'Contrat activé avec succès !');
    }

    public function generatePDF(Contract $contract)
    {
        $contract->load(['client', 'property', 'agent']);
        
        // Ici vous pouvez utiliser une bibliothèque comme DomPDF
        // pour générer le PDF du contrat
        
        return view('contracts.pdf', compact('contract'));
    }
}
