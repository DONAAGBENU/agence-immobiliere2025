<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Scout\Searchable;

class Property extends Model
{
    use HasFactory, Searchable;

    protected $fillable = [
        'type', 'titre', 'description', 'prix', 
        'surface', 'rooms', 'location', 'transaction', 'user_id'
    ];

    protected $appends = ['formatted_price'];

    public function toSearchableArray()
    {
        return [
            'titre' => $this->titre,
            'description' => $this->description,
            'location' => $this->location,
            'type' => $this->type
        ];
    }

    public function images()
    {
        return $this->hasMany(PropertyImage::class)->orderBy('order');
    }

    public function getFormattedPriceAttribute()
    {
        return number_format($this->prix, 0, ',', ' ') . ' FCFA' . 
               ($this->transaction === 'location' ? '/mois' : '');
    }


public function user()
{
    return $this->belongsTo(User::class);
}


}