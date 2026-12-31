<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Emprunt;
use Illuminate\Http\Request;

class EmpruntController extends Controller
{
    public function mesEmprunts(Request $request)
    {
        // chacun ne voit que ses emprunts
        $emprunts = Emprunt::with(['livre', 'penalite'])
            ->where('user_id', $request->user()->id)
            ->orderByDesc('date_emprunt') // les plus récents en premier
            ->get();

        return response()->json($emprunts);
    }
}
