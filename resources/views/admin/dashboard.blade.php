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
    </div>
    <div class="kpi-card featured">
        <div class="kpi-icon">📋</div>
        <div class="kpi-body">
            <span class="kpi-label">Réservations ce mois</span>
            <span class="kpi-value">{{ $stats['reservations_mois'] }}</span>
            <span class="kpi-sub">{{ $stats['reservations_attente'] }} en attente</span>
        </div>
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

<!-- Recent Reservations & Room Status -->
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
                @foreach($recentReservations as $res)
                <tr>
                    <td class="td-id">#{{ str_pad($res->id_reservation, 4, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $res->client->prenom }} {{ $res->client->nom }}</td>
                    <td>{{ $res->chambre->type->libelle }} {{ $res->chambre->numero }}</td>
                    <td>{{ $res->date_debut->format('d/m/Y') }}</td>
                    <td>
                        <span class="badge badge-{{ $res->statut === 'confirmée' ? 'success' : ($res->statut === 'annulée' ? 'danger' : 'warning') }}">
                            {{ $res->statut }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="admin-card">
        <div class="admin-card-header">
            <h3>État des chambres</h3>
            <a href="{{ route('admin.chambres.index') }}" class="admin-link">Gérer →</a>
        </div>
        <div class="room-status-list">
            @foreach($chambresStatus as $chambre)
            <div class="room-status-item">
                <div class="room-status-info">
                    <span class="room-status-num">Ch. {{ $chambre->numero }}</span>
                    <span class="room-status-type">{{ $chambre->type->libelle }}</span>
                </div>
                <span class="badge badge-{{ $chambre->statut === 'libre' ? 'success' : ($chambre->statut === 'occupée' ? 'danger' : 'warning') }}">
                    {{ $chambre->statut }}
                </span>
            </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Commandes Restaurant en cours -->
<div class="admin-card" style="margin-top:2px">
    <div class="admin-card-header">
        <h3>Commandes restaurant en cours</h3>
        <span class="badge badge-warning">{{ $pendingOrders->count() }} en attente</span>
    </div>
    @if($pendingOrders->isEmpty())
    <p class="admin-empty">Aucune commande en attente.</p>
    @else
    <table class="admin-table">
        <thead>
            <tr><th>#</th><th>Client</th><th>Chambre</th><th>Plat</th><th>Qté</th><th>Montant</th><th>Action</th></tr>
        </thead>
        <tbody>
            @foreach($pendingOrders as $order)
            <tr>
                <td class="td-id">#{{ $order->id_commande }}</td>
                <td>{{ $order->client->prenom }}</td>
                <td>Ch. {{ $order->chambre->numero }}</td>
                <td>{{ $order->repas->nom_plat }}</td>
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
