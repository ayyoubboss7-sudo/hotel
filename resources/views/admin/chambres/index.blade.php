{{-- admin/chambres/index.blade.php --}}
@extends('layouts.admin')
@section('title', 'Chambres — Administration')

@section('content')
<div class="admin-page-header">
    <div>
        <span class="admin-breadcrumb">Hébergement</span>
        <h1>Gestion des <em>Chambres</em></h1>
    </div>
    <a href="{{ route('admin.chambres.create') }}" class="btn-primary">+ Nouvelle chambre</a>
</div>

<div class="admin-filters">
    <form method="GET" action="{{ route('admin.chambres.index') }}" style="display:contents">
        <input type="text" name="search" class="admin-search-input" placeholder="Rechercher par numéro..." value="{{ request('search') }}">
        <select name="statut" class="admin-select" onchange="this.form.submit()">
            <option value="">Tous les statuts</option>
            <option value="libre" {{ request('statut') === 'libre' ? 'selected' : '' }}>Libre</option>
            <option value="occupée" {{ request('statut') === 'occupée' ? 'selected' : '' }}>Occupée</option>
            <option value="en nettoyage" {{ request('statut') === 'en nettoyage' ? 'selected' : '' }}>En nettoyage</option>
            <option value="maintenance" {{ request('statut') === 'maintenance' ? 'selected' : '' }}>Maintenance</option>
        </select>
        <select name="type" class="admin-select" onchange="this.form.submit()">
            <option value="">Tous les types</option>
            @foreach($types as $type)
            <option value="{{ $type->id_type }}" {{ request('type') == $type->id_type ? 'selected' : '' }}>{{ $type->libelle }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn-primary-sm">Filtrer</button>
        <a href="{{ route('admin.chambres.index') }}" class="btn-ghost-sm">Reset</a>
    </form>
</div>

<div class="admin-card">
    <table class="admin-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Numéro</th>
                <th>Type</th>
                <th>Étage</th>
                <th>Prix/nuit</th>
                <th>Équipements</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($chambers as $chambre)
            <tr>
                <td class="td-id">{{ $chambre->id_chambre }}</td>
                <td style="color:var(--text-light)">{{ $chambre->numero }}</td>
                <td>{{ $chambre->type->libelle }}</td>
                <td>{{ $chambre->etage }}</td>
                <td style="color:var(--gold);font-family:var(--font-serif)">{{ number_format($chambre->prix ?? $chambre->type->prix_base, 0) }} MAD</td>
                <td>
                    @foreach($chambre->equipements->take(3) as $eq)
                    <span style="font-size:0.65rem;color:var(--text-muted)">{{ $eq->libelle }}@if(!$loop->last), @endif</span>
                    @endforeach
                    @if($chambre->equipements->count() > 3)
                    <span style="font-size:0.65rem;color:var(--gold)">+{{ $chambre->equipements->count() - 3 }}</span>
                    @endif
                </td>
                <td>
                    <span class="badge badge-{{ $chambre->statut === 'libre' ? 'success' : ($chambre->statut === 'occupée' ? 'danger' : 'warning') }}">
                        {{ $chambre->statut }}
                    </span>
                </td>
                <td>
                    <div style="display:flex;gap:0.5rem">
                        <a href="{{ route('admin.chambres.edit', $chambre->id_chambre) }}" class="btn-admin-sm">Modifier</a>
                        <form action="{{ route('admin.chambres.destroy', $chambre->id_chambre) }}" method="POST" onsubmit="return confirm('Supprimer cette chambre ?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-admin-sm btn-admin-danger">Suppr.</button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="admin-pagination">
        {{ $chambers->links() }}
    </div>
</div>
@endsection
