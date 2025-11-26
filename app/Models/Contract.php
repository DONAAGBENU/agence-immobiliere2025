<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contract extends Model
{
    use HasFactory;

    protected $fillable = [
        'numero_contrat',
        'type_contrat', // 'vente', 'location'
        'client_id',
        'property_id',
        'user_id', // agent immobilier
        'date_debut',
        'date_fin',
        'montant',
        'frequence_paiement', // 'mensuel', 'trimestriel', 'annuel', 'unique'
        'mode_paiement', // 'yas', 'flooz', 'especes', 'bancaire'
        'statut', // 'brouillon', 'signe', 'actif', 'termine', 'annule'
        'conditions_speciales',
        'frais_agence',
        'caution',
        'signature_client',
        'signature_agent',
        'date_signature',
        'fichier_pdf',
        'notes',
        'prochaine_echeance',
        'montant_restant'
    ];

    protected $casts = [
        'date_debut' => 'date',
        'date_fin' => 'date',
        'date_signature' => 'datetime',
        'prochaine_echeance' => 'date',
        'montant' => 'decimal:0',
        'frais_agence' => 'decimal:0',
        'caution' => 'decimal:0',
        'montant_restant' => 'decimal:0',
        'conditions_speciales' => 'array'
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function agent()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function getFormattedMontantAttribute()
    {
        return number_format($this->montant, 0, ',', ' ') . ' FCFA';
    }

    public function getDureeContratAttribute()
    {
        if ($this->date_debut && $this->date_fin) {
            return $this->date_debut->diffInMonths($this->date_fin) . ' mois';
        }
        return 'Non définie';
    }

    public function getStatutColorAttribute()
    {
        return match($this->statut) {
            'brouillon' => 'gray',
            'signe' => 'blue',
            'actif' => 'green',
            'termine' => 'purple',
            'annule' => 'red',
            default => 'gray'
        };
    }

    public function getProgressionPaiementAttribute()
    {
        if ($this->montant <= 0) return 0;
        
        $paye = $this->payments()->where('statut', 'valide')->sum('montant');
        return round(($paye / $this->montant) * 100, 2);
    }
}
