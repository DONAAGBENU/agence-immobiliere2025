<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PropertyRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        // Liens avec utilisateur et bien immobilier
        'property_id',
        'user_id',
        'client_id',

        // Informations du client
        'full_name',
        'nom_client',
        'phone',
        'telephone_client',
        'email',
        'email_client',
        'id_number',
        'budget_client',
        'urgence', // 'faible', 'moyenne', 'elevee'

        // Détails de la demande
        'type_demande',       // 'achat', 'location', 'visite'
             
        'contract_type',
        'mode_contact',       // 'email', 'whatsapp'
        'mode_paiement_prefere', // 'yas', 'flooz', etc.
        

        // Suivi et contenu
        'message',
        'statut',             // 'nouveau', 'traite', 'en_cours', etc.
       
        'notes_admin',
        'email_envoye',
        'whatsapp_envoye',

        // Dates
        'date_demande',
        'date_traitement',

        // Analyse
        'source_trafic'       // 'site_web', 'google', etc.
    ];

    protected $casts = [
        'date_demande' => 'datetime',
        'date_traitement' => 'datetime',
        'email_envoye' => 'boolean',
        'whatsapp_envoye' => 'boolean',
        'budget_client' => 'decimal:0'
    ];

    // Relations
    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    // Attribut formaté pour la date de demande
    public function getFormattedDateDemandeAttribute()
    {
        return $this->date_demande
            ? $this->date_demande->format('d/m/Y H:i')
            : null;
    }

    // Couleur selon l'urgence
    public function getUrgenceColorAttribute()
    {
        return match ($this->urgence) {
            'faible' => 'green',
            'moyenne' => 'yellow',
            'elevee' => 'red',
            default => 'gray',
        };
    }

    // Couleur selon le statut
    public function getStatutColorAttribute()
    {
        return match ($this->statut ?? $this->status) {
            'nouveau', 'new' => 'blue',
            'traite', 'processed' => 'green',
            'en_cours' => 'yellow',
            'termine' => 'purple',
            'annule' => 'red',
            'contacted' => 'orange',
            default => 'gray',
        };
    }
}
