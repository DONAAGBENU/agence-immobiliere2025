<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'telephone',
        'adresse',
        'ville',
        'pays',
        'type_demande', // 'achat' ou 'location'
        'budget_min',
        'budget_max',
        'preferences',
        'statut', // 'nouveau', 'en_cours', 'traite', 'archive'
        'source_contact', // 'email', 'whatsapp', 'telephone', 'site_web'
        'notes',
        'date_naissance',
        'profession',
        'revenu_mensuel',
        'duree_contrat_souhaitee',
        'date_emmenagement_souhaitee'
    ];

    protected $casts = [
        'preferences' => 'array',
        'date_naissance' => 'date',
        'date_emmenagement_souhaitee' => 'date',
        'budget_min' => 'decimal:0',
        'budget_max' => 'decimal:0',
        'revenu_mensuel' => 'decimal:0'
    ];

    public function contracts()
    {
        return $this->hasMany(Contract::class);
    }

    public function propertyRequests()
    {
        return $this->hasMany(PropertyRequest::class);
    }

    public function getFullNameAttribute()
    {
        return $this->prenom . ' ' . $this->nom;
    }

    public function getFormattedPhoneAttribute()
    {
        return '+228 ' . $this->telephone;
    }

    public function getBudgetRangeAttribute()
    {
        if ($this->budget_min && $this->budget_max) {
            return number_format($this->budget_min, 0, ',', ' ') . ' - ' . 
                   number_format($this->budget_max, 0, ',', ' ') . ' FCFA';
        }
        return 'Non spécifié';
    }
}
