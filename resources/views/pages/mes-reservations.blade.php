@extends('layouts.app')
@section('title', 'Mes Réservations')

@section('content')

<div class="impx-page-heading uk-position-relative rooms">
    <div class="impx-overlay dark"></div>
    <div class="uk-container">
        <div class="uk-light page-title">
            <h1 class="uk-margin-remove">Mes Réservations</h1>
            <p class="impx-text-large uk-margin-remove">Suivez le statut de vos réservations</p>
        </div>
    </div>
</div>

<div class="uk-padding uk-padding-remove-horizontal">
    <div class="uk-container">

        @if(session('success'))
        <div class="uk-alert-success" data-uk-alert>
            <a class="uk-alert-close" data-uk-close></a>
            <p>{{ session('success') }}</p>
        </div>
        @endif

        @forelse($reservations as $r)
        @php
            $jours = \Carbon\Carbon::parse($r->date_debut)->diffInDays($r->date_fin);
            $montant = ($r->chambre->prix ?? $r->chambre->type->prix_base ?? 0) * $jours;
        @endphp
        <div class="uk-card uk-card-default uk-box-shadow-medium uk-margin-medium-bottom" style="border-radius:12px; overflow:hidden;">

            {{-- Header couleur selon statut --}}
            <div style="padding:16px 24px; display:flex; justify-content:space-between; align-items:center;
                background: {{ $r->statut === 'confirmée' ? '#dcfce7' : ($r->statut === 'annulée' ? '#fee2e2' : '#fef9c3') }};">
                <div style="display:flex; align-items:center; gap:12px;">
                    <i class="fa {{ $r->statut === 'confirmée' ? 'fa-check-circle' : ($r->statut === 'annulée' ? 'fa-times-circle' : 'fa-clock-o') }}"
                       style="font-size:22px; color:{{ $r->statut === 'confirmée' ? '#16a34a' : ($r->statut === 'annulée' ? '#dc2626' : '#d97706') }};"></i>
                    <div>
                        <strong style="font-size:15px; color:#1a2942;">Réservation #{{ $r->id_reservation }}</strong>
                        <p style="margin:0; font-size:12px; color:#6b7a8d;">
                            Créée le {{ $r->created_at->format('d/m/Y à H:i') }}
                        </p>
                    </div>
                </div>
                <span style="padding:6px 16px; border-radius:20px; font-size:13px; font-weight:700;
                    background: {{ $r->statut === 'confirmée' ? '#16a34a' : ($r->statut === 'annulée' ? '#dc2626' : '#d97706') }};
                    color: #fff;">
                    {{ ucfirst($r->statut) }}
                </span>
            </div>

            {{-- Body --}}
            <div class="uk-card-body" style="padding:24px;">
                <div data-uk-grid>

                    {{-- Chambre info --}}
                    <div class="uk-width-1-3@m">
                        <h5 style="color:#1a2942; margin-bottom:8px;">
                            <i class="fa fa-bed impx-text-aqua uk-margin-small-right"></i>Chambre
                        </h5>
                        <p style="margin:0; font-size:16px; font-weight:600;">
                            {{ $r->chambre->type->libelle ?? 'Chambre' }} — N° {{ $r->chambre->numero }}
                        </p>
                        <p style="margin:4px 0 0; color:#6b7a8d;">Étage {{ $r->chambre->etage ?? '-' }}</p>
                    </div>

                    {{-- Dates --}}
                    <div class="uk-width-1-3@m">
                        <h5 style="color:#1a2942; margin-bottom:8px;">
                            <i class="fa fa-calendar impx-text-aqua uk-margin-small-right"></i>Dates
                        </h5>
                        <p style="margin:0;">
                            <strong>Arrivée :</strong> {{ \Carbon\Carbon::parse($r->date_debut)->format('d/m/Y') }}<br>
                            <strong>Départ :</strong> {{ \Carbon\Carbon::parse($r->date_fin)->format('d/m/Y') }}<br>
                            <strong>Durée :</strong> {{ $jours }} nuit{{ $jours > 1 ? 's' : '' }}
                        </p>
                    </div>

                    {{-- Montant --}}
                    <div class="uk-width-1-3@m">
                        <h5 style="color:#1a2942; margin-bottom:8px;">
                            <i class="fa fa-money impx-text-aqua uk-margin-small-right"></i>Montant
                        </h5>
                        <p style="margin:0; font-size:22px; font-weight:700; color:#00c8c8;">
                            {{ number_format($montant, 0) }} MAD
                        </p>
                        <p style="margin:4px 0 0; color:#6b7a8d; font-size:13px;">
                            Mode : {{ $r->mode_paiement ?? 'Non défini' }}
                        </p>
                        @if($r->facture)
                            <span style="display:inline-block; margin-top:6px; padding:3px 10px; border-radius:20px; font-size:12px;
                                background: {{ $r->facture->statut_paiement === 'payé' ? '#dcfce7' : '#fef9c3' }};
                                color: {{ $r->facture->statut_paiement === 'payé' ? '#16a34a' : '#d97706' }}; font-weight:600;">
                                Facture : {{ ucfirst($r->facture->statut_paiement) }}
                            </span>
                        @endif
                    </div>

                </div>

                {{-- Annuler si en attente --}}
                @if($r->statut === 'en attente')
                <div style="margin-top:20px; padding-top:16px; border-top:1px solid #f0f0f0;">
                    <form action="{{ route('client.reservations.annuler', $r->id_reservation) }}" method="POST"
                          onsubmit="return confirm('Confirmer l\'annulation de cette réservation ?')">
                        @csrf @method('PATCH')
                        <button type="submit" class="uk-button uk-button-danger uk-button-small">
                            <i class="fa fa-times uk-margin-small-right"></i>Annuler cette réservation
                        </button>
                    </form>
                </div>
                @endif
            </div>

        </div>
        @empty
        <div class="uk-text-center uk-padding-large">
            <i class="fa fa-calendar-o" style="font-size:60px; color:#d1d5db; display:block; margin-bottom:20px;"></i>
            <h4 style="color:#6b7a8d;">Vous n'avez pas encore de réservation.</h4>
            <a href="{{ route('rooms') }}" class="uk-button impx-button aqua uk-margin-top">
                Voir nos chambres
            </a>
        </div>
        @endforelse

        <div class="uk-flex uk-flex-center uk-margin-top">
            {{ $reservations->links() }}
        </div>

    </div>
</div>

@endsection
