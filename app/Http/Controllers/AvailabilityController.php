<?php

namespace App\Http\Controllers;

use App\Models\Chambre;
use App\Models\Reservation;
use Illuminate\Http\Request;

class AvailabilityController extends Controller
{
    public function chambresDisponibles(Request $request)
    {
        $request->validate([
            'date_debut' => 'required|date|after_or_equal:today',
            'date_fin'   => 'required|date|after:date_debut',
        ]);

        $dateDebut = $request->date_debut;
        $dateFin   = $request->date_fin;

        // Trouver les chambres qui ont une réservation active
        // qui chevauche la période demandée
        $chambresOccupees = Reservation::whereNotIn('statut', ['annulée'])
            ->where(function($q) use ($dateDebut, $dateFin) {
                // Réservation commence pendant la période
                $q->where(function($q1) use ($dateDebut, $dateFin) {
                    $q1->where('date_debut', '<', $dateFin)
                       ->where('date_fin', '>', $dateDebut);
                });
            })
            ->pluck('id_chambre')
            ->toArray();

        // Chambres disponibles = pas dans la liste + pas en maintenance
        $chambres = Chambre::with('type')
            ->whereNotIn('id_chambre', $chambresOccupees)
            ->whereNotIn('statut', ['maintenance', 'en nettoyage'])
            ->orderBy('etage')
            ->get()
            ->map(fn($c) => [
                'id_chambre' => $c->id_chambre,
                'numero'     => $c->numero,
                'type'       => $c->type->libelle,
                'etage'      => $c->etage,
                'prix'       => $c->prix ?? $c->type->prix_base,
                'capacite'   => $c->type->capacite,
            ]);

        return response()->json(['chambres' => $chambres]);
    }
}