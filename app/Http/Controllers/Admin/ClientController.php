<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $query = Client::with(['user', 'reservations']);

        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('nom', 'like', "%{$request->search}%")
                  ->orWhere('prenom', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%")
                  ->orWhere('telephone', 'like', "%{$request->search}%");
            });
        }

        $clients = $query->latest()->paginate(20);
        return view('admin.clients.index', compact('clients'));
    }

    public function show($id)
    {
        $client = Client::with([
            'user',
            'reservations.chambre.type',
            'reservations.facture',
        ])->findOrFail($id);

        return view('admin.clients.show', compact('client'));
    }

    public function edit($id)
    {
        $client = Client::findOrFail($id);
        return view('admin.clients.edit', compact('client'));
    }

    public function update(Request $request, $id)
    {
        $client = Client::findOrFail($id);
        $request->validate([
            'nom'       => 'required|max:50',
            'prenom'    => 'required|max:50',
            'email'     => "required|email|unique:clients,email,{$id},id_client",
            'telephone' => 'nullable|max:20',
            'cin'       => "nullable|unique:clients,cin,{$id},id_client|max:20",
        ]);

        $client->update($request->only(['nom', 'prenom', 'email', 'telephone', 'cin', 'adresse', 'preferences']));
        return redirect()->route('admin.clients.show', $id)->with('success', 'Client mis à jour.');
    }

    public function destroy($id)
    {
        $client = Client::findOrFail($id);
        $client->user?->delete();
        $client->delete();
        return redirect()->route('admin.clients.index')->with('success', 'Client supprimé.');
    }
}
