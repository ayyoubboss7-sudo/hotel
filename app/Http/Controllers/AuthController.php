<?php

namespace App\Http\Controllers;

use App\Models\Utilisateur;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return auth()->check() ? redirect()->route('dashboard') : view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'nom_utilisateur' => 'required|string',
            'mot_de_passe'    => 'required|string',
        ]);

        $user = Utilisateur::where('nom_utilisateur', $request->nom_utilisateur)->first();

        if ($user && Hash::check($request->mot_de_passe, $user->mot_de_passe)) {
            Auth::login($user, $request->remember);
            $user->update(['dernier_acces' => now()]);
            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors(['nom_utilisateur' => 'Identifiants incorrects.'])->withInput();
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'nom_utilisateur' => 'required|unique:utilisateurs|max:50',
            'mot_de_passe'    => 'required|min:6|confirmed',
            'nom'             => 'required|max:50',
            'prenom'          => 'required|max:50',
            'email'           => 'required|email|unique:clients',
            'telephone'       => 'nullable|string|max:20',
        ]);

        $user = Utilisateur::create([
            'nom_utilisateur' => $request->nom_utilisateur,
            'mot_de_passe'    => Hash::make($request->mot_de_passe),
            'role'            => 'client',
        ]);

        Client::create([
            'id_user'   => $user->id_user,
            'nom'       => $request->nom,
            'prenom'    => $request->prenom,
            'email'     => $request->email,
            'telephone' => $request->telephone,
        ]);

        Auth::login($user);
        return redirect()->route('dashboard')->with('success', 'Bienvenue au Grand Hôtel Lumière !');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }
}
