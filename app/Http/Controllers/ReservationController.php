<?php

namespace App\Http\Controllers;

use App\Models\Chambre;
use App\Models\Reservation;
use App\Models\ReservationExtras;
use App\Models\ServicesExtras;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Helpers\SaisonHelper;

class ReservationController extends Controller
{
    public function create(Request $request)
    {
        $chambers = Chambre::with('type')
            ->where('statut', 'libre')
            ->get();
        $services = ServicesExtras::where('disponibilite', true)->get();
        return view('reservations.create', compact('chambers', 'services'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom'           => 'required|string|max:50',
            'prenom'        => 'required|string|max:50',
            'email'         => 'required|email|max:100',
            'telephone'     => 'nullable|string|max:20',
            'date_debut'    => 'required|date|after_or_equal:today',
            'date_fin'      => 'required|date|after:date_debut',
            'id_chambre'    => 'required|exists:chambres,id_chambre',
            'mode_paiement' => 'required|string|max:30',
        ]);

        $reservation = DB::transaction(function () use ($request) {

            $idUser = auth()->check() ? auth()->id() : null;

            $client = Client::where('email', $request->email)->first();

            if ($client) {
                if ($idUser && !$client->id_user) {
                    $client->update(['id_user' => $idUser]);
                }
            } else {
                $client = Client::create([
                    'id_user'   => $idUser,
                    'nom'       => $request->nom,
                    'prenom'    => $request->prenom,
                    'email'     => $request->email,
                    'telephone' => $request->telephone,
                ]);
            }

            $reservation = Reservation::create([
                'id_client'     => $client->id_client,
                'id_chambre'    => $request->id_chambre,
                'date_debut'    => $request->date_debut,
                'date_fin'      => $request->date_fin,
                'mode_paiement' => $request->mode_paiement,
                'statut'        => 'en attente',
            ]);
        $chambre = Chambre::with('type')->find($request->id_chambre);
        $jours   = \Carbon\Carbon::parse($request->date_debut)->diffInDays($request->date_fin);
        $montant = SaisonHelper::calculerMontant(
            $chambre->prix ?? $chambre->type->prix_base,
            $request->date_debut,
            $request->date_fin
);
        \App\Models\Facture::create([
            'id_reservation'  => $reservation->id_reservation,
            'montant_total'   => $montant,
            'date_facture'    => now()->toDateString(),
            'mode_paiement'   => $request->mode_paiement,
            'statut_paiement' => 'en attente',
        ]); 
            if ($request->services) {
                foreach ($request->services as $serviceId) {
                    ReservationExtras::create([
                        'id_reservation' => $reservation->id_reservation,
                        'id_service'     => $serviceId,
                        'quantite'       => 1,
                    ]);
                }
            }

            Chambre::where('id_chambre', $request->id_chambre)
                   ->update(['statut' => 'occupée']);

            return $reservation;
        });

        return redirect()->route('reservations.confirmation', $reservation->id_reservation);
    }

    public function confirmation($id)
    {
        $reservation = Reservation::with([
            'chambre.type',
            'client',
            'extras.service',
            'facture', 
        ])->findOrFail($id);

        return view('reservations.confirmation', compact('reservation'));
    }

    public function index()
    {
        $reservations = auth()->user()?->client
            ?->reservations()
            ->with(['chambre.type', 'facture', 'extras.service'])
            ->latest()
            ->get() ?? collect();
        return view('reservations.index', compact('reservations'));
    }

    public function destroy($id)
    {
        $reservation = Reservation::findOrFail($id);
        if ($reservation->id_client === auth()->user()?->client?->id_client) {
            $reservation->update(['statut' => 'annulée']);
            Chambre::where('id_chambre', $reservation->id_chambre)
                   ->update(['statut' => 'libre']);
        }
        return back()->with('success', 'Réservation annulée.');
    }
}