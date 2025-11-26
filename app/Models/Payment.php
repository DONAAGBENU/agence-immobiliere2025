<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'contract_id',
        'numero_paiement',
        'montant',
        'mode_paiement', // 'yas', 'flooz', 'especes', 'bancaire'
        'date_paiement',
        'date_echeance',
        'statut', // 'en_attente', 'valide', 'refuse', 'annule'
        'reference_transaction',
        'notes',
        'frais_transaction',
        'devise', // 'FCFA', 'EUR', 'USD'
        'taux_change',
        'preuve_paiement',
        'valide_par',
        'date_validation'
    ];

    protected $casts = [
        'date_paiement' => 'datetime',
        'date_echeance' => 'date',
        'date_validation' => 'datetime',
        'montant' => 'decimal:0',
        'frais_transaction' => 'decimal:0',
        'taux_change' => 'decimal:4'
    ];

    public function contract()
    {
        return $this->belongsTo(Contract::class);
    }

    public function validateur()
    {
        return $this->belongsTo(User::class, 'valide_par');
    }

    public function getFormattedMontantAttribute()
    {
        return number_format($this->montant, 0, ',', ' ') . ' ' . $this->devise;
    }

    public function getStatutColorAttribute()
    {
        return match($this->statut) {
            'en_attente' => 'yellow',
            'valide' => 'green',
            'refuse' => 'red',
            'annule' => 'gray',
            default => 'gray'
        };
    }

    public function getModePaiementIconAttribute()
    {
        return match($this->mode_paiement) {
            'yas' => '💰',
            'flooz' => '📱',
            'especes' => '💵',
            'bancaire' => '🏦',
            default => '💳'
        };
    }

    public function getMontantTotalAttribute()
    {
        return $this->montant + $this->frais_transaction;
    }
} 