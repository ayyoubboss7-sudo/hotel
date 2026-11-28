@extends('layouts.admin')
@section('title', 'Réservations — Administration')

@section('content')
<div class="admin-page-header">
    <div>
        <span class="admin-breadcrumb">Hébergement</span>
        <h1>Gestion des <em>Réservations</em></h1>
    </div>
</div>

<div class="admin-filters">
    <form method="GET" action="{{ route('admin.reservations.index') }}" style="display:contents">
        <input type="text" name="search" class="admin-search-input" placeholder="Rechercher un client..." value="{{ request('search') }}">
        <select name="statut" class="admin-select" onchange="this.form.submit()">
            <option value="">Tous les statuts</option>
            <option value="en attente" {{ request('statut') === 'en attente' ? 'selected' : '' }}>En attente</option>
            <option value="confirmée"  {{ request('statut') === 'confirmée'  ? 'selected' : '' }}>Confirmée</option>
            <option value="annulée"    {{ request('statut') === 'annulée'    ? 'selected' : '' }}>Annulée</option>
        </select>
        <input type="date" name="date_from" class="admin-search-input" style="flex:0;min-width:160px" value="{{ request('date_from') }}">
        <button type="submit" class="btn-primary-sm">Filtrer</button>
        <a href="{{ route('admin.reservations.index') }}" class="btn-ghost-sm">Reset</a>
    </form>
</div>

<div class="admin-card">
    <table class="admin-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Client</th>
                <th>Chambre</th>
                <th>Arrivée</th>
                <th>Départ</th>
                <th>Nuits</th>
                <th>Paiement</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reservations as $res)
            <tr>
                <td class="td-id">#{{ str_pad($res->id_reservation, 5, '0', STR_PAD_LEFT) }}</td>
                <td>
                    <a href="{{ route('admin.clients.show', $res->id_client) }}" style="color:var(--text-light);transition:color 0.2s">
                        {{ $res->client->prenom }} {{ $res->client->nom }}
                    </a>
                </td>
                <td>{{ $res->chambre->type->libelle }} — {{ $res->chambre->numero }}</td>
                <td>{{ $res->date_debut->format('d/m/Y') }}</td>
                <td>{{ $res->date_fin->format('d/m/Y') }}</td>
                <td>{{ $res->nuits }}</td>
                <td style="font-size:0.72rem">{{ $res->mode_paiement }}</td>
                <td>
                    <span class="badge badge-{{ $res->statut === 'confirmée' ? 'success' : ($res->statut === 'annulée' ? 'danger' : 'warning') }}">
                        {{ $res->statut }}
                    </span>
                </td>
                <td>
                    <div style="display:flex;gap:0.4rem;flex-wrap:wrap">
                        <a href="{{ route('admin.reservations.show', $res->id_reservation) }}" class="btn-admin-sm">Voir</a>
                        @if($res->statut === 'en attente')
                        <form action="{{ route('admin.reservations.update', $res->id_reservation) }}" method="POST" style="display:inline">
                            @csrf @method('PUT')
                            <input type="hidden" name="statut" value="confirmée">
                            <button type="submit" class="btn-admin-sm">Confirmer</button>
                        </form>
                        @endif
                        @if($res->statut !== 'annulée')
                        <form action="{{ route('admin.reservations.update', $res->id_reservation) }}" method="POST" style="display:inline"
                              onsubmit="return confirm('Annuler cette réservation ?')">
                            @csrf @method('PUT')
                            <input type="hidden" name="statut" value="annulée">
                            <button type="submit" class="btn-admin-sm btn-admin-danger">Annuler</button>
                        </form>
                        @endif
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="admin-pagination">
        {{ $reservations->links() }}
    </div>
</div>
@endsection
