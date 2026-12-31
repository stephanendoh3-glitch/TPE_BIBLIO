<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index()
    {
        $this->annulerExpirees(); // RG-04 : d'abord on nettoie

        return view('reservations.index', [
            'reservations' => Reservation::with(['livre', 'utilisateur'])
                ->orderByDesc('date')
                ->get(),
        ]);
    }

    public function satisfaire(Reservation $reservation)
    {
        // l'exemplaire doit être mis de côté (RF-16)
        if ($reservation->statut !== 'disponible') {
            return back()->with(
                'erreur',
                'Cette réservation n\'est pas « disponible » : le livre doit d\'abord être rendu par un autre emprunteur.'
            );
        }

        $reservation->update(['statut' => 'satisfaite']);

        // le stock est déjà géré côté emprunts
        return back()->with('succes', 'Réservation satisfaite : livre remis à '
            .$reservation->utilisateur->nom.'. Enregistrez l\'emprunt dans « Emprunts ».');
    }

    public function annuler(Reservation $reservation)
    {
        if ($reservation->statut === 'satisfaite') {
            return back()->with('erreur', 'Réservation déjà satisfaite : rien à annuler.');
        }

        $reservation->update(['statut' => 'annulee']);

        // rien à corriger côté stock
        return back()->with('succes', 'Réservation annulée.');
    }

    private function annulerExpirees(): void
    {
        Reservation::where('statut', 'disponible')
            ->where('date', '<', now()->subHours(48))
            ->update(['statut' => 'annulee']);
    }
}
