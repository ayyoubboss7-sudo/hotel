<?php

namespace App\Http\Controllers;

use App\Models\Facture;
use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class FactureController extends Controller
{
    public function index(Request $request)
    {
        $query = Facture::with('reservation.client');

        if ($request->filled('statut_paiement'))
            $query->where('statut_paiement', $request->statut_paiement);

        $factures = $query->latest()->paginate(10);
        return view('factures.index', compact('factures'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_reservation' => 'required|exists:reservations,id_reservation|unique:factures,id_reservation',
            'montant_total'  => 'required|numeric|min:0',
            'mode_paiement'  => 'nullable|string|max:30',
        ]);

        $facture = Facture::create([
            'id_reservation'  => $request->id_reservation,
            'montant_total'   => $request->montant_total,
            'date_facture'    => now()->toDateString(),
            'mode_paiement'   => $request->mode_paiement,
            'statut_paiement' => 'en attente',
        ]);

        return redirect()->route('factures.show', $facture->id_facture)
                         ->with('success', 'Facture créée.');
    }

    public function show($id)
    {
        $facture = Facture::with([
            'reservation.client',
            'reservation.chambre.type',
            'reservation.extras.service',
        ])->findOrFail($id);

        return view('factures.show', compact('facture'));
    }

    // ── Télécharger PDF ───────────────────────────────────────
    public function telechargerPdf($id)
    {
        $facture = Facture::with([
            'reservation.client',
            'reservation.chambre.type',
            'reservation.extras.service',
        ])->findOrFail($id);

        $pdf = Pdf::loadView('factures.pdf', compact('facture'))
                  ->setPaper('a4', 'portrait')
                  ->setOptions([
                      'defaultFont'  => 'DejaVu Sans',
                      'isHtml5ParserEnabled' => true,
                      'isRemoteEnabled'      => false,
                      'dpi'          => 150,
                  ]);

        $filename = 'Facture_' . str_pad($facture->id_facture, 6, '0', STR_PAD_LEFT) . '.pdf';

        return $pdf->download($filename);
    }

    // ── Aperçu PDF dans le navigateur ────────────────────────
    public function aperçuPdf($id)
    {
        $facture = Facture::with([
            'reservation.client',
            'reservation.chambre.type',
            'reservation.extras.service',
        ])->findOrFail($id);

        $pdf = Pdf::loadView('factures.pdf', compact('facture'))
                  ->setPaper('a4', 'portrait')
                  ->setOptions([
                      'defaultFont'  => 'DejaVu Sans',
                      'isHtml5ParserEnabled' => true,
                      'isRemoteEnabled'      => false,
                  ]);

        $filename = 'Facture_' . str_pad($facture->id_facture, 6, '0', STR_PAD_LEFT) . '.pdf';

        return $pdf->stream($filename);
    }

    // ── Marquer comme payée ───────────────────────────────────
    public function marquerPaye($id)
    {
        Facture::findOrFail($id)->update([
            'statut_paiement' => 'payé',
            'date_facture'    => now()->toDateString(),
        ]);

        return redirect()->back()->with('success', 'Facture marquée comme payée.');
    }

    public function destroy($id)
    {
        Facture::findOrFail($id)->delete();
        return redirect()->route('factures.index')->with('success', 'Facture supprimée.');
    }

    // ── Générer automatiquement depuis une réservation ────────
    public static function genererDepuisReservation(Reservation $reservation): Facture
    {
        $jours   = Carbon::parse($reservation->date_debut)->diffInDays($reservation->date_fin);
        $montant = ($reservation->chambre->prix ?? $reservation->chambre->type->prix_base) * $jours;

        // Ajouter les extras si présents
        $montantExtras = $reservation->extras->sum(fn($e) => $e->service->prix * $e->quantite);

        return Facture::create([
            'id_reservation'  => $reservation->id_reservation,
            'montant_total'   => $montant + $montantExtras,
            'date_facture'    => now()->toDateString(),
            'mode_paiement'   => $reservation->mode_paiement,
            'statut_paiement' => 'en attente',
        ]);
    }
}
