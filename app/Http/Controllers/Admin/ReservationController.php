<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Facture;
use App\Models\Chambre;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index(Request $request)
    {
        $query = Reservation::with(['client', 'chambre.type', 'facture']);

        if ($request->search) {
            $query->whereHas('client', fn($q) =>
                $q->where('nom', 'like', "%{$request->search}%")
                  ->orWhere('prenom', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%")
            );
        }
        if ($request->statut) {
            $query->where('statut', $request->statut);
        }
        if ($request->date_from) {
            $query->where('date_debut', '>=', $request->date_from);
        }

        $reservations = $query->latest()->paginate(20);

        return view('admin.reservations.index', compact('reservations'));
    }

    public function show($id)
    {
        $reservation = Reservation::with([
            'client', 'chambre.type', 'chambre.equipements',
            'facture', 'extras.service'
        ])->findOrFail($id);

        return view('admin.reservations.show', compact('reservation'));
    }

    public function update(Request $request, $id)
    {
        $reservation = Reservation::findOrFail($id);
        $request->validate(['statut' => 'required|in:confirmée,en attente,annulée']);

        $oldStatut = $reservation->statut;
        $reservation->update(['statut' => $request->statut]);

        // Free room if cancelled
        if ($request->statut === 'annulée' && $oldStatut !== 'annulée') {
            Chambre::find($reservation->id_chambre)->update(['statut' => 'libre']);
        }
        // Mark room occupied if confirmed
        if ($request->statut === 'confirmée') {
            Chambre::find($reservation->id_chambre)->update(['statut' => 'occupée']);

            // Auto-create facture if not exists
            if (!$reservation->facture) {
                $chambre = $reservation->chambre;
                $nuits = $reservation->date_debut->diffInDays($reservation->date_fin);
                $prix = $chambre->prix ?? $chambre->type->prix_base;

                Facture::create([
                    'id_reservation'  => $reservation->id_reservation,
                    'montant_total'   => $nuits * $prix,
                    'date_facture'    => now(),
                    'mode_paiement'   => $reservation->mode_paiement,
                    'statut_paiement' => 'en attente',
                ]);
            }
        }

        return back()->with('success', 'Statut de réservation mis à jour.');
    }

    public function destroy($id)
    {
        $reservation = Reservation::findOrFail($id);
        Chambre::find($reservation->id_chambre)?->update(['statut' => 'libre']);
        $reservation->extras()->delete();
        $reservation->facture?->delete();
        $reservation->delete();
        return redirect()->route('admin.reservations.index')->with('success', 'Réservation supprimée.');
    }
}
