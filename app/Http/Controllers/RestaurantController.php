<?php

namespace App\Http\Controllers;

use App\Models\Restaurant;
use App\Models\Cafe;
use Illuminate\Http\Request;

class RestaurantController extends Controller
{
    public function index()
    {
        $menuItems = Restaurant::where('disponibilite', true)
            ->orderBy('categorie')
            ->get();

        $cafeItems = Cafe::where('disponibilite', true)->get();

        return view('restaurant.index', compact('menuItems', 'cafeItems'));
    }
}
