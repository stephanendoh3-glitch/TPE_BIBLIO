<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens; // indispensable pour createToken() côté API V2

    protected $fillable = [
        'nom',
        'email',
        'password',
        'role',      // admin / bibliothecaire / etudiant
        'matricule', // numéro étudiant ou identifiant du personnel
    ];

    // jamais exposées en JSON
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // hache le mot de passe automatiquement
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function emprunts()
    {
        return $this->hasMany(Emprunt::class, 'user_id');
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'user_id');
    }

    public function estAdmin(): bool
    {
        return $this->role === 'admin';
    }

    // le personnel de la bibliothèque
    public function estPersonnel(): bool
    {
        return in_array($this->role, ['admin', 'bibliothecaire']);
    }
}
