<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Chambre;
use App\Models\TypeChambre;
use App\Models\Equipement;
use Illuminate\Http\Request;

class ChambreController extends Controller
{
    public function index(Request $request)
    {
        $query = Chambre::with(['type', 'equipements']);

        if ($request->search) {
            $query->where('numero', 'like', "%{$request->search}%");
        }
        if ($request->statut) {
            $query->where('statut', $request->statut);
        }
        if ($request->type) {
            $query->where('id_type', $request->type);
        }

        $chambers = $query->orderBy('etage')->paginate(15);
        $types = TypeChambre::all();

        return view('admin.chambres.index', compact('chambers', 'types'));
    }

    public function create()
    {
        $types = TypeChambre::all();
        $equipements = Equipement::all();
        return view('admin.chambres.create', compact('types', 'equipements'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'numero'   => 'required|unique:chambres|max:10',
            'id_type'  => 'required|exists:type_chambre,id_type',
            'etage'    => 'required|integer|min:0|max:99',
            'prix'     => 'nullable|numeric|min:0',
            'statut'   => 'required|in:libre,occupée,en nettoyage,maintenance',
        ]);

        $chambre = Chambre::create($request->only(['numero', 'id_type', 'etage', 'prix', 'statut']));

        if ($request->equipements) {
            $chambre->equipements()->sync($request->equipements);
        }

        return redirect()->route('admin.chambres.index')
            ->with('success', "Chambre {$chambre->numero} créée avec succès.");
    }

    public function edit($id)
    {
        $chambre = Chambre::with('equipements')->findOrFail($id);
        $types = TypeChambre::all();
        $equipements = Equipement::all();
        return view('admin.chambres.edit', compact('chambre', 'types', 'equipements'));
    }

    public function update(Request $request, $id)
    {
        $chambre = Chambre::findOrFail($id);
        $request->validate([
            'numero'  => "required|unique:chambres,numero,{$id},id_chambre|max:10",
            'id_type' => 'required|exists:type_chambre,id_type',
            'etage'   => 'required|integer|min:0|max:99',
            'prix'    => 'nullable|numeric|min:0',
            'statut'  => 'required|in:libre,occupée,en nettoyage,maintenance',
        ]);

        $chambre->update($request->only(['numero', 'id_type', 'etage', 'prix', 'statut']));
        $chambre->equipements()->sync($request->equipements ?? []);

        return redirect()->route('admin.chambres.index')
            ->with('success', "Chambre {$chambre->numero} mise à jour.");
    }

    public function destroy($id)
    {
        $chambre = Chambre::findOrFail($id);
        $chambre->equipements()->detach();
        $chambre->delete();
        return back()->with('success', 'Chambre supprimée.');
    }
}
