@extends('layouts.admin')
@section('title', 'Réservation #{{ $reservation->id_reservation }}')

@section('content')
<div class="admin-page-header">
    <div>
        <span class="admin-breadcrumb"><a href="{{ route('admin.reservations.index') }}">Réservations</a> / #{{ str_pad($reservation->id_reservation, 5, '0', STR_PAD_LEFT) }}</span>
        <h1>Réservation <em>#{{ str_pad($reservation->id_reservation, 5, '0', STR_PAD_LEFT) }}</em></h1>
    </div>
    <div style="display:flex;gap:1rem;align-items:center">
        <span class="badge badge-{{ $reservation->statut === 'confirmée' ? 'success' : ($reservation->statut === 'annulée' ? 'danger' : 'warning') }}" style="font-size:0.75rem;padding:0.4rem 1rem">
            {{ $reservation->statut }}
        </span>
        <a href="{{ route('admin.reservations.index') }}" class="btn-ghost-sm">← Retour</a>
    </div>
</div>

<div class="admin-grid-2" style="margin-bottom:2px">
    <!-- Client Info -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3>Informations client</h3>
            <a href="{{ route('admin.clients.show', $reservation->id_client) }}" class="admin-link">Voir profil →</a>
        </div>
        <div style="display:flex;flex-direction:column;gap:0.8rem">
            <div class="res-info-row">
                <span class="res-info-label">Nom complet</span>
                <span>{{ $reservation->client->prenom }} {{ $reservation->client->nom }}</span>
            </div>
            <div class="res-info-row">
                <span class="res-info-label">Email</span>
                <span>{{ $reservation->client->email }}</span>
            </div>
            <div class="res-info-row">
                <span class="res-info-label">Téléphone</span>
                <span>{{ $reservation->client->telephone ?? '—' }}</span>
            </div>
            <div class="res-info-row">
                <span class="res-info-label">CIN</span>
                <span>{{ $reservation->client->cin ?? '—' }}</span>
            </div>
            <div class="res-info-row">
                <span class="res-info-label">Points fidélité</span>
                <span style="color:var(--gold)">✦ {{ $reservation->client->points_fidelite }}</span>
            </div>
        </div>
    </div>

    <!-- Chambre Info -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3>Chambre réservée</h3>
            <a href="{{ route('admin.chambres.edit', $reservation->chambre->id_chambre) }}" class="admin-link">Modifier →</a>
        </div>
        <div style="display:flex;flex-direction:column;gap:0.8rem">
            <div class="res-info-row">
                <span class="res-info-label">Numéro</span>
                <span style="color:var(--text-light)">{{ $reservation->chambre->numero }}</span>
            </div>
            <div class="res-info-row">
                <span class="res-info-label">Type</span>
                <span>{{ $reservation->chambre->type->libelle }}</span>
            </div>
            <div class="res-info-row">
                <span class="res-info-label">Étage</span>
                <span>{{ $reservation->chambre->etage }}</span>
            </div>
            <div class="res-info-row">
                <span class="res-info-label">Prix/nuit</span>
                <span style="color:var(--gold);font-family:var(--font-serif)">
                    {{ number_format($reservation->chambre->prix ?? $reservation->chambre->type->prix_base, 0) }} MAD
                </span>
            </div>
            <div class="res-info-row">
                <span class="res-info-label">Équipements</span>
                <span style="font-size:0.78rem">
                    {{ $reservation->chambre->equipements->pluck('libelle')->implode(', ') ?: '—' }}
                </span>
            </div>
        </div>
    </div>
</div>

<div class="admin-grid-2" style="margin-bottom:2px">
    <!-- Séjour -->
    <div class="admin-card">
        <div class="admin-card-header"><h3>Détails du séjour</h3></div>
        <div style="display:flex;flex-direction:column;gap:0.8rem">
            <div class="res-info-row">
                <span class="res-info-label">Arrivée</span>
                <span>{{ $reservation->date_debut->format('d F Y') }}</span>
            </div>
            <div class="res-info-row">
                <span class="res-info-label">Départ</span>
                <span>{{ $reservation->date_fin->format('d F Y') }}</span>
            </div>
            <div class="res-info-row">
                <span class="res-info-label">Durée</span>
                <span>{{ $reservation->nuits }} nuit(s)</span>
            </div>
            <div class="res-info-row">
                <span class="res-info-label">Paiement</span>
                <span>{{ $reservation->mode_paiement }}</span>
            </div>
            <div class="res-info-row">
                <span class="res-info-label">Créée le</span>
                <span>{{ $reservation->created_at->format('d/m/Y H:i') }}</span>
            </div>
        </div>
    </div>

    <!-- Facture / Extras -->
    <div class="admin-card">
        <div class="admin-card-header"><h3>Facture & Extras</h3></div>
        @if($reservation->facture)
        <div style="display:flex;flex-direction:column;gap:0.8rem;margin-bottom:1.5rem">
            <div class="res-info-row">
                <span class="res-info-label">Montant total</span>
                <span style="color:var(--gold);font-family:var(--font-serif);font-size:1.3rem">
                    {{ number_format($reservation->facture->montant_total, 0) }} MAD
                </span>
            </div>
            <div class="res-info-row">
                <span class="res-info-label">Statut paiement</span>
                <span class="badge badge-{{ $reservation->facture->statut_paiement === 'payé' ? 'success' : 'warning' }}">
                    {{ $reservation->facture->statut_paiement }}
                </span>
            </div>
        </div>
        @else
        <p style="color:var(--text-muted);font-size:0.82rem;margin-bottom:1.5rem">Facture non encore générée.</p>
        @endif

        @if($reservation->extras->isNotEmpty())
        <div>
            <span style="font-size:0.65rem;letter-spacing:0.2em;text-transform:uppercase;color:var(--gold);display:block;margin-bottom:0.8rem">Services réservés</span>
            @foreach($reservation->extras as $extra)
            <div class="res-info-row">
                <span>{{ $extra->service->libelle }}</span>
                <span style="color:var(--gold)">× {{ $extra->quantite }} — {{ number_format($extra->service->prix * $extra->quantite, 0) }} MAD</span>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</div>

<!-- Actions -->
<div class="admin-card">
    <div class="admin-card-header"><h3>Actions</h3></div>
    <div style="display:flex;gap:1rem;flex-wrap:wrap">
        @if($reservation->statut === 'en attente')
        <form action="{{ route('admin.reservations.update', $reservation->id_reservation) }}" method="POST">
            @csrf @method('PUT')
            <input type="hidden" name="statut" value="confirmée">
            <button type="submit" class="btn-primary">✓ Confirmer la réservation</button>
        </form>
        @endif
        @if($reservation->statut !== 'annulée')
        <form action="{{ route('admin.reservations.update', $reservation->id_reservation) }}" method="POST"
              onsubmit="return confirm('Annuler cette réservation ?')">
            @csrf @method('PUT')
            <input type="hidden" name="statut" value="annulée">
            <button type="submit" class="btn-ghost">✗ Annuler</button>
        </form>
        @endif
        <form action="{{ route('admin.reservations.destroy', $reservation->id_reservation) }}" method="POST"
              onsubmit="return confirm('Supprimer définitivement cette réservation ?')">
            @csrf @method('DELETE')
            <button type="submit" class="btn-ghost" style="border-color:rgba(180,76,76,0.4);color:#c96d6d">Supprimer</button>
        </form>
    </div>
</div>

@push('styles')
<style>
.res-info-row { display:flex; justify-content:space-between; align-items:center; padding:0.5rem 0; border-bottom:1px solid rgba(201,168,76,0.05); font-size:0.82rem; }
.res-info-label { font-size:0.62rem; letter-spacing:0.15em; text-transform:uppercase; color:var(--gold); }
</style>
@endpush
@endsection
