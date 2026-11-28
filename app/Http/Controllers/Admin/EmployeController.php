<?php
// ─────────────────────────────────────────────────────────
// app/Http/Middleware/AdminMiddleware.php
// ─────────────────────────────────────────────────────────
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check() || !in_array(auth()->user()->role, ['admin', 'receptionniste'])) {
            abort(403, 'Accès réservé au personnel.');
        }
        return $next($request);
    }
}

// ─────────────────────────────────────────────────────────
// app/Http/Middleware/Authenticate.php (override)
// ─────────────────────────────────────────────────────────
// namespace App\Http\Middleware;
// use Illuminate\Auth\Middleware\Authenticate as Middleware;
// class Authenticate extends Middleware {
//     protected function redirectTo($request) {
//         return $request->expectsJson() ? null : route('login');
//     }
// }

// ─────────────────────────────────────────────────────────
// app/Http/Controllers/Admin/EmployeController.php
// ─────────────────────────────────────────────────────────
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Employe;
use App\Models\Utilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class EmployeController extends Controller
{
    public function index()
    {
        $employes = Employe::with('user')->paginate(20);
        return view('admin.employes.index', compact('employes'));
    }

    public function create()
    {
        return view('admin.employes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom'             => 'required|max:50',
            'prenom'          => 'required|max:50',
            'poste'           => 'required',
            'email'           => 'nullable|email',
            'telephone'       => 'nullable|max:20',
            'date_embauche'   => 'nullable|date',
            'nom_utilisateur' => 'required|unique:utilisateurs|max:50',
            'mot_de_passe'    => 'required|min:6',
        ]);

        $user = Utilisateur::create([
            'nom_utilisateur' => $request->nom_utilisateur,
            'mot_de_passe'    => Hash::make($request->mot_de_passe),
            'role'            => $request->poste === 'manager' ? 'admin' : 'receptionniste',
        ]);

        Employe::create([
            'id_user'       => $user->id_user,
            'nom'           => $request->nom,
            'prenom'        => $request->prenom,
            'poste'         => $request->poste,
            'email'         => $request->email,
            'telephone'     => $request->telephone,
            'date_embauche' => $request->date_embauche,
        ]);

        return redirect()->route('admin.employes.index')->with('success', 'Employé créé avec succès.');
    }

    public function destroy($id)
    {
        $employe = Employe::findOrFail($id);
        $employe->user?->delete();
        $employe->delete();
        return back()->with('success', 'Employé supprimé.');
    }
}
