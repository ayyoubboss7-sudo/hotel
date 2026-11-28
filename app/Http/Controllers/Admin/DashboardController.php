<?php
// ─────────────────────────────────────────────────────────
// Admin/DashboardController.php
// ─────────────────────────────────────────────────────────
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Chambre;
use App\Models\Reservation;
use App\Models\Client;
use App\Models\CommandeRestaurant;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'chambres_libres'     => Chambre::where('statut', 'libre')->count(),
            'total_chambres'      => Chambre::count(),
            'reservations_mois'   => Reservation::whereMonth('created_at', now()->month)->count(),
            'reservations_attente'=> Reservation::where('statut', 'en attente')->count(),
            'total_clients'       => Client::count(),
            'nouveaux_clients'    => Client::whereMonth('created_at', now()->month)->count(),
            'revenus_mois'        => DB::table('factures')
                ->whereMonth('date_facture', now()->month)
                ->where('statut_paiement', 'payé')
                ->sum('montant_total'),
        ];

        $recentReservations = Reservation::with(['client', 'chambre.type'])
            ->latest()->take(8)->get();

        $chambresStatus = Chambre::with('type')->orderBy('statut')->take(10)->get();

        $pendingOrders = CommandeRestaurant::with(['client', 'chambre', 'repas'])
            ->where('statut', 'en attente')->get();

        return view('admin.dashboard', compact('stats', 'recentReservations', 'chambresStatus', 'pendingOrders'));
    }
}
