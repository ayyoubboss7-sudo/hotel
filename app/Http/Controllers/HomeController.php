<?php

namespace App\Http\Controllers;

use App\Models\TypeChambre;
use App\Models\ServicesExtras;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $roomTypes = TypeChambre::all()->take(4);
        return view('home.index', compact('roomTypes'));
    }

    public function about()   { return view('home.about'); }
    public function contact() { return view('home.contact'); }

    public function services()
    {
        $services = ServicesExtras::where('disponibilite', true)->get();
        return view('home.services', compact('services'));
    }

    public function dashboard()
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $reservations = $user->client
            ?->reservations()
            ->with(['chambre.type', 'facture'])
            ->latest()
            ->get() ?? collect();

        // Vue client séparée
        return view('client.dashboard', compact('user', 'reservations'));
    }
}