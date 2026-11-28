<?php

namespace App\Http\Controllers;

use App\Models\Chambre;
use App\Models\TypeChambre;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        // Toutes les chambres — on affiche statut visuellement
        $chambers = Chambre::with(['type', 'equipements'])
            ->when($request->type, fn($q, $t) => $q->whereHas('type', fn($q2) => $q2->where('libelle', 'like', "%$t%")))
            ->orderBy('statut') // libre en premier
            ->orderBy('etage')
            ->get();

        return view('rooms.index', compact('chambers'));
    }

    public function show($id)
    {
        $chambre = Chambre::with(['type', 'equipements'])->findOrFail($id);
        $similar = Chambre::with(['type'])
            ->where('id_type', $chambre->id_type)
            ->where('id_chambre', '!=', $id)
            ->take(3)->get();

        return view('rooms.show', compact('chambre', 'similar'));
    }
}