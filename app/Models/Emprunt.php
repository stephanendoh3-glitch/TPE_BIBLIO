<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Emprunt extends Model
{
    protected $fillable = [
        'user_id',
        'livre_id',
        'date_emprunt',
        'date_retour_prevue',
        'date_retour_reelle',
        'statut', // en_cours / retourne / en_retard (RG-08)
    ];

    // pour manipuler les dates comme des objets Carbon
    protected $casts = [
        'date_emprunt'       => 'date',
        'date_retour_prevue' => 'date',
        'date_retour_reelle' => 'date',
    ];

    public function utilisateur()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function livre()
    {
        return $this->belongsTo(Livre::class, 'livre_id');
    }

    public function penalite()
    {
        return $this->hasOne(Penalite::class);
    }
}
