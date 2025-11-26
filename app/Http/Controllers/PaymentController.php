<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Contract;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with(['contract.client', 'contract.property', 'validateur'])
            ->latest()
            ->paginate(15);

        return view('payments.index', compact('payments'));
    }

    public function create()
    {
        $contracts = Contract::where('statut', 'actif')->get();
        return view('payments.create', compact('contracts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'contract_id' => 'required|exists:contracts,id',
            'montant' => 'required|numeric|min:0',
            'mode_paiement' => 'required|in:yas,flooz,especes,bancaire',
            'date_echeance' => 'required|date',
            'reference_transaction' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'frais_transaction' => 'nullable|numeric|min:0',
            'devise' => 'required|string|max:10'
        ]);

        try {
            DB::beginTransaction();

            $payment = Payment::create([
                'contract_id' => $request->contract_id,
                'numero_paiement' => 'PAY-' . date('Y') . '-' . Str::random(8),
                'montant' => $request->montant,
                'mode_paiement' => $request->mode_paiement,
                'date_echeance' => $request->date_echeance,
                'reference_transaction' => $request->reference_transaction,
                'notes' => $request->notes,
                'frais_transaction' => $request->frais_transaction ?? 0,
                'devise' => $request->devise,
                'statut' => 'en_attente'
            ]);

            // Mettre à jour le montant restant du contrat
            $contract = Contract::find($request->contract_id);
            $contract->update([
                'montant_restant' => $contract->montant_restant + $request->montant
            ]);

            DB::commit();

            return redirect()->route('payments.show', $payment)
                ->with('success', 'Paiement créé avec succès !');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erreur lors de la création du paiement.');
        }
    }

    public function show(Payment $payment)
    {
        $payment->load(['contract.client', 'contract.property', 'validateur']);
        
        return view('payments.show', compact('payment'));
    }

    public function edit(Payment $payment)
    {
        $contracts = Contract::all();
        return view('payments.edit', compact('payment', 'contracts'));
    }

    public function update(Request $request, Payment $payment)
    {
        $request->validate([
            'montant' => 'required|numeric|min:0',
            'mode_paiement' => 'required|in:yas,flooz,especes,bancaire',
            'date_echeance' => 'required|date',
            'reference_transaction' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'frais_transaction' => 'nullable|numeric|min:0',
            'devise' => 'required|string|max:10'
        ]);

        $payment->update($request->all());

        return redirect()->route('payments.show', $payment)
            ->with('success', 'Paiement mis à jour avec succès !');
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();
        
        return redirect()->route('payments.index')
            ->with('success', 'Paiement supprimé avec succès !');
    }

    public function validate(Payment $payment)
    {
        try {
            DB::beginTransaction();

            $payment->update([
                'statut' => 'valide',
                'date_paiement' => now(),
                'valide_par' => auth()->id(),
                'date_validation' => now()
            ]);

            // Mettre à jour le montant restant du contrat
            $contract = $payment->contract;
            $contract->update([
                'montant_restant' => max(0, $contract->montant_restant - $payment->montant)
            ]);

            DB::commit();

            return redirect()->route('payments.show', $payment)
                ->with('success', 'Paiement validé avec succès !');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erreur lors de la validation du paiement.');
        }
    }

    public function reject(Payment $payment)
    {
        $payment->update([
            'statut' => 'refuse',
            'valide_par' => auth()->id(),
            'date_validation' => now()
        ]);

        return redirect()->route('payments.show', $payment)
            ->with('success', 'Paiement refusé !');
    }

    public function generateReceipt(Payment $payment)
    {
        $payment->load(['contract.client', 'contract.property']);
        
        // Ici vous pouvez utiliser une bibliothèque comme DomPDF
        // pour générer le reçu de paiement
        
        return view('payments.receipt', compact('payment'));
    }

    public function contractPayments(Contract $contract)
    {
        $payments = $contract->payments()
            ->with('validateur')
            ->latest()
            ->paginate(10);

        return view('payments.contract', compact('contract', 'payments'));
    }
}
