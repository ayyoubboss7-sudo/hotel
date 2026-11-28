@extends('layouts.admin')
@section('title', 'Clients — Administration')

@section('content')
<div class="admin-page-header">
    <div>
        <span class="admin-breadcrumb">Clients</span>
        <h1>Gestion des <em>Clients</em></h1>
    </div>
</div>

<div class="admin-filters">
    <form method="GET" action="{{ route('admin.clients.index') }}" style="display:contents">
        <input type="text" name="search" class="admin-search-input" placeholder="Nom, prénom, email..." value="{{ request('search') }}">
        <button type="submit" class="btn-primary-sm">Rechercher</button>
        <a href="{{ route('admin.clients.index') }}" class="btn-ghost-sm">Reset</a>
    </form>
</div>

<div class="admin-card">
    <table class="admin-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Client</th>
                <th>Email</th>
                <th>Téléphone</th>
                <th>Réservations</th>
                <th>Points</th>
                <th>Inscrit le</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($clients as $client)
            <tr>
                <td class="td-id">{{ $client->id_client }}</td>
                <td>
                    <div style="display:flex;align-items:center;gap:0.8rem">
                        <div style="width:30px;height:30px;background:var(--gold-dark);border-radius:50%;display:flex;align-items:center;justify-content:center;font-family:var(--font-serif);color:var(--gold-light);flex-shrink:0">
                            {{ strtoupper(substr($client->prenom ?? '?', 0, 1)) }}
                        </div>
                        <div>
                            <span style="color:var(--text-light);display:block">{{ $client->prenom }} {{ $client->nom }}</span>
                            @if($client->cin)
                            <span style="font-size:0.65rem;color:var(--text-muted)">CIN: {{ $client->cin }}</span>
                            @endif
                        </div>
                    </div>
                </td>
                <td>{{ $client->email ?? '—' }}</td>
                <td>{{ $client->telephone ?? '—' }}</td>
                <td style="text-align:center">
                    <span style="color:var(--gold);font-family:var(--font-serif)">{{ $client->reservations->count() }}</span>
                </td>
                <td style="color:var(--gold);font-size:0.78rem">✦ {{ $client->points_fidelite }}</td>
                <td style="font-size:0.72rem">{{ $client->created_at->format('d/m/Y') }}</td>
                <td>
                    <div style="display:flex;gap:0.4rem">
                        <a href="{{ route('admin.clients.show', $client->id_client) }}" class="btn-admin-sm">Voir</a>
                        <a href="{{ route('admin.clients.edit', $client->id_client) }}" class="btn-admin-sm">Modifier</a>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="admin-pagination">
        {{ $clients->links() }}
    </div>
</div>
@endsection
