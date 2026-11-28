@extends('layouts.admin')
@section('title', 'Employés — Administration')

@section('content')
<div class="admin-page-header">
    <div>
        <span class="admin-breadcrumb">Administration</span>
        <h1>Gestion des <em>Employés</em></h1>
    </div>
    <a href="{{ route('admin.employes.create') }}" class="btn-primary">+ Nouvel employé</a>
</div>

@if(session('success'))
<div class="alert" style="background:rgba(76,180,76,0.1);border:1px solid rgba(76,180,76,0.3);color:#6dc96d;padding:1rem;margin-bottom:1.5rem;">
    {{ session('success') }}
</div>
@endif

<div class="admin-card">
    <div class="admin-card-header">
        <h3>Liste des employés</h3>
        <span class="badge badge-warning">{{ $employes->total() }} au total</span>
    </div>
    <table class="admin-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Nom complet</th>
                <th>Poste</th>
                <th>Email</th>
                <th>Téléphone</th>
                <th>Date embauche</th>
                <th>Compte</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($employes as $emp)
            <tr>
                <td class="td-id">#{{ str_pad($emp->id_employe, 3, '0', STR_PAD_LEFT) }}</td>
                <td>
                    <div style="display:flex;align-items:center;gap:10px;">
                        <div style="width:34px;height:34px;border-radius:50%;background:var(--gold-dark);display:flex;align-items:center;justify-content:center;font-family:var(--font-serif);color:var(--gold-light);font-size:1rem;flex-shrink:0;">
                            {{ strtoupper(substr($emp->prenom, 0, 1)) }}
                        </div>
                        <div>
                            <span style="color:var(--text-light);">{{ $emp->prenom }} {{ $emp->nom }}</span>
                        </div>
                    </div>
                </td>
                <td>
                    <span class="badge badge-{{ in_array($emp->poste, ['manager','directeur']) ? 'success' : 'warning' }}">
                        {{ ucfirst($emp->poste) }}
                    </span>
                </td>
                <td style="color:var(--text-muted);font-size:0.85rem;">{{ $emp->email ?? '—' }}</td>
                <td style="color:var(--text-muted);font-size:0.85rem;">{{ $emp->telephone ?? '—' }}</td>
                <td style="color:var(--text-muted);font-size:0.85rem;">
                    {{ $emp->date_embauche ? \Carbon\Carbon::parse($emp->date_embauche)->format('d/m/Y') : '—' }}
                </td>
                <td>
                    @if($emp->user)
                    <span style="font-size:0.78rem;color:var(--gold);">{{ $emp->user->nom_utilisateur }}</span>
                    <br><span style="font-size:0.68rem;color:var(--text-muted);">{{ $emp->user->role }}</span>
                    @else
                    <span style="color:var(--text-muted);font-size:0.78rem;">—</span>
                    @endif
                </td>
                <td>
                    <form action="{{ route('admin.employes.destroy', $emp->id_employe) }}" method="POST"
                          onsubmit="return confirm('Supprimer {{ $emp->prenom }} {{ $emp->nom }} ?')" style="display:inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-admin-sm" style="color:#c94a4a;border-color:#c94a4a;">
                            Supprimer
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="8" class="admin-empty">Aucun employé enregistré.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div style="padding:1rem 1.5rem;">
        {{ $employes->links() }}
    </div>
</div>
@endsection
