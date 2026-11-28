@extends('layouts.admin')
@section('title', 'Tableau de bord — Administration')

@section('content')
<div class="admin-page-header">
    <div>
        <span class="admin-breadcrumb">Administration</span>
        <h1>Tableau de <em>bord</em></h1>
    </div>
    <div class="admin-header-actions">
        <span class="admin-date">{{ now()->format('d F Y') }}</span>
    </div>
</div>

<!-- KPI Cards -->
<div class="kpi-grid">
    <div class="kpi-card">
        <div class="kpi-icon">🛏</div>
        <div class="kpi-body">
            <span class="kpi-label">Chambres disponibles</span>
            <span class="kpi-value">{{ $stats['chambres_libres'] }}</span>
            <span class="kpi-sub">sur {{ $stats['total_chambres'] }} au total</span>
        </div>
        <div class="kpi-bar">
            <div class="kpi-bar-fill" style="width:{{ $stats['total_chambres'] > 0 ? round(($stats['chambres_libres']/$stats['total_chambres'])*100) : 0 }}%"></div>
        </div>
    </div>
    <div class="kpi-card featured">
        <div class="kpi-icon">📋</div>
        <div class="kpi-body">
            <span class="kpi-label">Réservations ce mois</span>
            <span class="kpi-value">{{ $stats['reservations_mois'] }}</span>
            <span class="kpi-sub">{{ $stats['reservations_attente'] }} en attente</span>
        </div>
        @if($stats['reservations_attente'] > 0)
        <div class="kpi-alert">⚠ {{ $stats['reservations_attente'] }} à traiter</div>
        @endif
    </div>
    <div class="kpi-card">
        <div class="kpi-icon">👥</div>
        <div class="kpi-body">
            <span class="kpi-label">Clients inscrits</span>
            <span class="kpi-value">{{ $stats['total_clients'] }}</span>
            <span class="kpi-sub">+{{ $stats['nouveaux_clients'] }} ce mois</span>
        </div>
    </div>
    <div class="kpi-card">
        <div class="kpi-icon">💰</div>
        <div class="kpi-body">
            <span class="kpi-label">Revenus ce mois</span>
            <span class="kpi-value">{{ number_format($stats['revenus_mois'], 0) }}</span>
            <span class="kpi-sub">MAD</span>
        </div>
    </div>
</div>

<!-- Réservations récentes + État chambres -->
<div class="admin-grid-2">
    <div class="admin-card">
        <div class="admin-card-header">
            <h3>Réservations récentes</h3>
            <a href="{{ route('admin.reservations.index') }}" class="admin-link">Voir tout →</a>
        </div>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Client</th>
                    <th>Chambre</th>
                    <th>Arrivée</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentReservations as $res)
                <tr>
                    <td class="td-id">#{{ str_pad($res->id_reservation, 4, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $res->client?->prenom }} {{ $res->client?->nom }}</td>
                    <td>{{ $res->chambre?->type?->libelle }} {{ $res->chambre?->numero }}</td>
                    <td>{{ \Carbon\Carbon::parse($res->date_debut)->format('d/m/Y') }}</td>
                    <td>
                        <span class="badge badge-{{ $res->statut === 'confirmée' ? 'success' : ($res->statut === 'annulée' ? 'danger' : 'warning') }}">
                            {{ $res->statut }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="admin-empty">Aucune réservation.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="admin-card">
        <div class="admin-card-header">
            <h3>État des chambres</h3>
            <a href="{{ route('admin.chambres.index') }}" class="admin-link">Gérer →</a>
        </div>
        <div class="room-status-list">
            @forelse($chambresStatus as $chambre)
            <div class="room-status-item">
                <div class="room-status-dot dot-{{ $chambre->statut === 'libre' ? 'green' : ($chambre->statut === 'occupée' ? 'red' : 'orange') }}"></div>
                <div class="room-status-info">
                    <span class="room-status-num">Ch. {{ $chambre->numero }}</span>
                    <span class="room-status-type">{{ $chambre->type?->libelle }}</span>
                </div>
                <span class="badge badge-{{ $chambre->statut === 'libre' ? 'success' : ($chambre->statut === 'occupée' ? 'danger' : 'warning') }}">
                    {{ $chambre->statut }}
                </span>
            </div>
            @empty
            <p class="admin-empty">Aucune chambre.</p>
            @endforelse
        </div>
    </div>
</div>

<!-- Commandes restaurant -->
<div class="admin-card" style="margin-top: 2px;">
    <div class="admin-card-header">
        <h3>Commandes restaurant en cours</h3>
        <span class="badge badge-warning">{{ $pendingOrders->count() }} en attente</span>
    </div>
    @if($pendingOrders->isEmpty())
    <p class="admin-empty">✓ Aucune commande en attente.</p>
    @else
    <table class="admin-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Client</th>
                <th>Chambre</th>
                <th>Plat</th>
                <th>Qté</th>
                <th>Montant</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pendingOrders as $order)
            <tr>
                <td class="td-id">#{{ $order->id_commande }}</td>
                <td>{{ $order->client?->prenom }}</td>
                <td>Ch. {{ $order->chambre?->numero }}</td>
                <td>{{ $order->repas?->nom_plat }}</td>
                <td>{{ $order->quantite }}</td>
                <td>{{ number_format($order->montant_total, 0) }} MAD</td>
                <td>
                    <form action="{{ route('admin.orders.update', $order->id_commande) }}" method="POST" style="display:inline">
                        @csrf @method('PATCH')
                        <input type="hidden" name="statut" value="préparé">
                        <button type="submit" class="btn-admin-sm">Préparer</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif
</div>

@endsection

@push('styles')
<style>
/* KPI bar */
.kpi-bar { margin-top: 12px; height: 3px; background: rgba(255,255,255,0.08); border-radius: 2px; overflow: hidden; }
.kpi-bar-fill { height: 100%; background: var(--gold, #b8924a); border-radius: 2px; transition: width 1s ease; }
.kpi-alert { margin-top: 10px; font-size: 0.72rem; color: #e8a838; letter-spacing: 0.05em; }

/* Room status dot */
.room-status-dot { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; }
.dot-green  { background: #4cb44c; box-shadow: 0 0 6px rgba(76,180,76,0.5); }
.dot-red    { background: #c94a4a; box-shadow: 0 0 6px rgba(201,74,74,0.5); }
.dot-orange { background: #e8a838; box-shadow: 0 0 6px rgba(232,168,56,0.5); }
.room-status-item { display: flex; align-items: center; gap: 12px; }
</style>
@endpush