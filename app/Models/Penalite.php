<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penalite extends Model
{
    protected $fillable = [
        'emprunt_id',
        'jours_retard',
        'montant',
        'statut_paiement', // en_attente / reglee
    ];

    protected $casts = [
        'montant' => 'decimal:2',
    ];

    public function emprunt()
    {
        return $this->belongsTo(Emprunt::class);
    }
}
