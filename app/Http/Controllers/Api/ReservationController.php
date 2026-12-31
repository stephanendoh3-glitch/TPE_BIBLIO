<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Livre;
use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function mesReservations(Request $request)
    {
        $reservations = Reservation::with('livre')
            ->where('user_id', $request->user()->id)
            ->orderByDesc('date')
            ->get();

        return response()->json($reservations);
    }

    public function reserver(Request $request, $id)
    {
        $livre = Livre::findOrFail($id);

        // pas de réservation déjà active
        $dejaReserve = Reservation::where('user_id', $request->user()->id)
            ->where('livre_id', $livre->id)
            ->whereIn('statut', ['en_attente', 'disponible'])
            ->exists();

        if ($dejaReserve) {
            return response()->json([
                'message' => 'Vous avez déjà une réservation active pour ce livre.',
            ], 422);
        }

        // l'id vient du jeton, pas du client
        $reservation = Reservation::create([
            'user_id'  => $request->user()->id,
            'livre_id' => $livre->id,
            'date'     => now(),
            'statut'   => 'en_attente',
        ]);

        return response()->json([
            'message'     => 'Réservation enregistrée.',
            'reservation' => $reservation,
        ], 201);
    }
}
