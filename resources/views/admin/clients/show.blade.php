@extends('layouts.admin')
@section('title', 'Client — ' . $client->prenom . ' ' . $client->nom)

@section('content')
<div class="admin-page-header">
    <div>
        <span class="admin-breadcrumb">
            <a href="{{ route('admin.clients.index') }}">Clients</a> / {{ $client->prenom }} {{ $client->nom }}
        </span>
        <h1>Fiche <em>Client</em></h1>
    </div>
    <div style="display:flex;gap:1rem;">
        <a href="{{ route('admin.clients.edit', $client->id_client) }}" class="btn-primary">Modifier</a>
        <a href="{{ route('admin.clients.index') }}" class="btn-ghost-sm">← Retour</a>
    </div>
</div>

<div class="admin-grid-2">
    {{-- Infos client --}}
    <div class="admin-card">
        <div class="admin-card-header"><h3>Informations personnelles</h3></div>
        <div style="display:flex;flex-direction:column;gap:1rem;padding:1.5rem;">
            <div class="profile-card" style="margin:0;text-align:left;display:flex;gap:1.5rem;align-items:center;">
                <div class="profile-avatar" style="width:64px;height:64px;font-size:1.8rem;flex-shrink:0;">
                    {{ strtoupper(substr($client->prenom, 0, 1)) }}
                </div>
                <div>
                    <h3 style="font-size:1.4rem;margin-bottom:0.2rem;">{{ $client->prenom }} {{ $client->nom }}</h3>
                    <p style="color:var(--gold);font-size:0.78rem;letter-spacing:0.1em;">
                        {{ $client->user?->nom_utilisateur ?? 'Sans compte' }}
                    </p>
                </div>
            </div>

            <table style="width:100%;border-collapse:collapse;">
                @foreach([
                    ['Email', $client->email],
                    ['Téléphone', $client->telephone ?? '—'],
                    ['CIN', $client->cin ?? '—'],
                    ['Adresse', $client->adresse ?? '—'],
                    ['Points fidélité', $client->points_fidelite ?? 0],
                    ['Inscrit le', \Carbon\Carbon::parse($client->created_at)->format('d/m/Y')],
                ] as [$label, $value])
                <tr style="border-bottom:1px solid var(--border);">
                    <td style="padding:0.75rem 0;font-size:0.72rem;letter-spacing:0.12em;text-transform:uppercase;color:var(--gold);width:140px;">{{ $label }}</td>
                    <td style="padding:0.75rem 0;color:var(--text-light);">{{ $value }}</td>
                </tr>
                @endforeach
            </table>

            @if($client->preferences)
            <div style="margin-top:0.5rem;">
                <p style="font-size:0.72rem;letter-spacing:0.12em;text-transform:uppercase;color:var(--gold);margin-bottom:0.5rem;">Préférences</p>
                <p style="color:var(--text-muted);font-size:0.88rem;">{{ $client->preferences }}</p>
            </div>
            @endif
        </div>
    </div>

    {{-- Stats --}}
    <div style="display:flex;flex-direction:column;gap:2px;">
        <div class="admin-card">
            <div class="admin-card-header"><h3>Statistiques</h3></div>
            <div class="kpi-grid" style="grid-template-columns:1fr 1fr;padding:1.5rem;gap:1rem;">
                <div class="kpi-card" style="padding:1.2rem;">
                    <div class="kpi-body">
                        <span class="kpi-label">Réservations</span>
                        <span class="kpi-value" style="font-size:2rem;">{{ $client->reservations->count() }}</span>
                    </div>
                </div>
                <div class="kpi-card featured" style="padding:1.2rem;">
                    <div class="kpi-body">
                        <span class="kpi-label">Total dépensé</span>
                        <span class="kpi-value" style="font-size:1.6rem;">
                            {{ number_format($client->reservations->sum(fn($r) => $r->facture?->montant_total ?? 0), 0) }}
                        </span>
                        <span class="kpi-sub">MAD</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Actions danger --}}
        <div class="admin-card">
            <div class="admin-card-header"><h3>Actions</h3></div>
            <div style="padding:1.5rem;">
                <form action="{{ route('admin.clients.destroy', $client->id_client) }}" method="POST"
                      onsubmit="return confirm('Supprimer ce client et son compte ?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-ghost-sm" style="color:#c94a4a;border-color:#c94a4a;width:100%;">
                        Supprimer le client
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Historique réservations --}}
<div class="admin-card" style="margin-top:2px;">
    <div class="admin-card-header">
        <h3>Historique des réservations</h3>
        <span class="badge badge-warning">{{ $client->reservations->count() }}</span>
    </div>
    @if($client->reservations->isEmpty())
    <p class="admin-empty">Aucune réservation.</p>
    @else
    <table class="admin-table">
        <thead>
            <tr><th>#</th><th>Chambre</th><th>Arrivée</th><th>Départ</th><th>Statut</th><th>Montant</th></tr>
        </thead>
        <tbody>
            @foreach($client->reservations as $res)
            <tr>
                <td class="td-id">#{{ str_pad($res->id_reservation, 4, '0', STR_PAD_LEFT) }}</td>
                <td>{{ $res->chambre?->type?->libelle }} {{ $res->chambre?->numero }}</td>
                <td>{{ \Carbon\Carbon::parse($res->date_debut)->format('d/m/Y') }}</td>
                <td>{{ \Carbon\Carbon::parse($res->date_fin)->format('d/m/Y') }}</td>
                <td>
                    <span class="badge badge-{{ $res->statut === 'confirmée' ? 'success' : ($res->statut === 'annulée' ? 'danger' : 'warning') }}">
                        {{ $res->statut }}
                    </span>
                </td>
                <td>{{ $res->facture ? number_format($res->facture->montant_total, 0).' MAD' : '—' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif
</div>
@endsection
