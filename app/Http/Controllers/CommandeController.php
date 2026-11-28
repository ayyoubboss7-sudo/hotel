<?php

namespace App\Http\Controllers;

use App\Models\Restaurant;
use App\Models\Cafe;
use App\Models\CommandeRestaurant;
use App\Models\CommandeCafe;
use App\Models\Reservation;
use Illuminate\Http\Request;

class CommandeController extends Controller
{
    // ── Page commande restaurant ─────────────────────────
    public function restaurant()
    {
        $user  = auth()->user();
        $client = $user->client;

        // Vérifier reservation active
        $reservation = $client?->reservations()
            ->whereIn('statut', ['en attente', 'confirmée'])
            ->with('chambre')
            ->latest()
            ->first();

        $menu = Restaurant::where('disponibilite', true)->orderBy('categorie')->get()
            ->groupBy('categorie');

        $commandes = $client ? CommandeRestaurant::with('repas')
            ->where('id_client', $client->id_client)
            ->latest()->take(5)->get() : collect();

        return view('commandes.restaurant', compact('menu', 'reservation', 'commandes'));
    }

    // ── Soumettre commande restaurant ────────────────────
    public function storeRestaurant(Request $request)
    {
        $request->validate([
            'id_repas'   => 'required|exists:restaurant,id_repas',
            'quantite'   => 'required|integer|min:1|max:10',
            'id_chambre' => 'required|exists:chambres,id_chambre',
        ]);

        $client = auth()->user()->client;
        $repas  = Restaurant::findOrFail($request->id_repas);

        CommandeRestaurant::create([
            'id_client'    => $client->id_client,
            'id_chambre'   => $request->id_chambre,
            'id_repas'     => $request->id_repas,
            'quantite'     => $request->quantite,
            'montant_total'=> $repas->prix * $request->quantite,
            'statut'       => 'en attente',
        ]);

        return back()->with('success', "Commande passée ! Livraison en chambre sous 30 min.");
    }

    // ── Page commande café ───────────────────────────────
    public function cafe()
    {
        $user   = auth()->user();
        $client = $user->client;

        $reservation = $client?->reservations()
            ->whereIn('statut', ['en attente', 'confirmée'])
            ->with('chambre')
            ->latest()
            ->first();

        $boissons = Cafe::where('disponibilite', true)->get()->groupBy('taille');

        $commandes = $client ? CommandeCafe::with('boisson')
            ->where('id_client', $client->id_client)
            ->latest()->take(5)->get() : collect();

        return view('commandes.cafe', compact('boissons', 'reservation', 'commandes'));
    }

    // ── Soumettre commande café ──────────────────────────
    public function storeCafe(Request $request)
    {
        $request->validate([
            'id_boisson' => 'required|exists:cafe,id_boisson',
            'quantite'   => 'required|integer|min:1|max:10',
            'id_chambre' => 'required|exists:chambres,id_chambre',
        ]);

        $client  = auth()->user()->client;
        $boisson = Cafe::findOrFail($request->id_boisson);

        CommandeCafe::create([
            'id_client'    => $client->id_client,
            'id_chambre'   => $request->id_chambre,
            'id_boisson'   => $request->id_boisson,
            'quantite'     => $request->quantite,
            'montant_total'=> $boisson->prix * $request->quantite,
            'statut'       => 'en attente',
        ]);

        return back()->with('success', "Votre boisson sera livrée sous 15 min. ☕");
    }
}
