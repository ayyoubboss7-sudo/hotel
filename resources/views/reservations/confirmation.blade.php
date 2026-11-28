@extends('layouts.app')
@section('title', 'Réservation Confirmée — Grand Hôtel Lumière')

@section('content')

<section style="min-height: 100vh; background: linear-gradient(160deg, #0d0a04 0%, #1a1208 60%, #0d0a04 100%); display: flex; align-items: center; justify-content: center; padding: 120px 20px 80px;">
    <div style="max-width: 640px; width: 100%; text-align: center;">

        {{-- Ornement animé --}}
        <div style="font-size: 3rem; color: #b8924a; margin-bottom: 2rem; animation: pulse 2s ease-in-out infinite;">✦</div>

        {{-- Titre --}}
        <p style="font-family: 'Jost', sans-serif; font-size: 0.75rem; letter-spacing: 0.3em; text-transform: uppercase; color: #b8924a; margin-bottom: 1rem;">Réservation confirmée</p>
        <h1 style="font-family: 'Cormorant Garamond', serif; font-size: clamp(2.5rem, 6vw, 4rem); font-weight: 300; color: #f5f0e8; line-height: 1.1; margin-bottom: 0.5rem;">
            Merci, <em style="color: #b8924a;">{{ $reservation->client->prenom }}</em>
        </h1>
        <p style="font-family: 'Jost', sans-serif; color: rgba(245,240,232,0.55); font-size: 0.9rem; letter-spacing: 0.1em; margin-bottom: 3rem;">
            Votre séjour d'exception est réservé
        </p>

        {{-- Carte de confirmation --}}
        <div style="background: rgba(245,240,232,0.04); border: 1px solid rgba(184,146,74,0.25); padding: 3rem; margin-bottom: 2rem; position: relative;">
            <div style="position: absolute; top: -1px; left: 50%; transform: translateX(-50%); background: #b8924a; color: #0d0a04; font-size: 0.65rem; letter-spacing: 0.2em; padding: 0.3rem 1.2rem; text-transform: uppercase; font-family: 'Jost', sans-serif;">
                #{{ str_pad($reservation->id_reservation, 5, '0', STR_PAD_LEFT) }}
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-top: 1rem;">
                <div style="text-align: left;">
                    <p style="font-size: 0.65rem; letter-spacing: 0.2em; text-transform: uppercase; color: #b8924a; margin-bottom: 0.5rem; font-family: 'Jost', sans-serif;">Suite</p>
                    <p style="color: #f5f0e8; font-family: 'Cormorant Garamond', serif; font-size: 1.3rem;">
                        {{ $reservation->chambre->type->libelle }}<br>
                        <span style="font-size: 0.9rem; color: rgba(245,240,232,0.55);">Chambre {{ $reservation->chambre->numero }}</span>
                    </p>
                </div>
                <div style="text-align: left;">
                    <p style="font-size: 0.65rem; letter-spacing: 0.2em; text-transform: uppercase; color: #b8924a; margin-bottom: 0.5rem; font-family: 'Jost', sans-serif;">Statut</p>
                    <p style="color: #f5f0e8; font-family: 'Cormorant Garamond', serif; font-size: 1.3rem;">
                        En attente
                        <br><span style="font-size: 0.8rem; color: rgba(245,240,232,0.4);">Confirmation sous 24h</span>
                    </p>
                </div>
                <div style="text-align: left;">
                    <p style="font-size: 0.65rem; letter-spacing: 0.2em; text-transform: uppercase; color: #b8924a; margin-bottom: 0.5rem; font-family: 'Jost', sans-serif;">Arrivée</p>
                    <p style="color: #f5f0e8; font-family: 'Cormorant Garamond', serif; font-size: 1.3rem;">
                        {{ \Carbon\Carbon::parse($reservation->date_debut)->format('d M Y') }}
                    </p>
                </div>
                <div style="text-align: left;">
                    <p style="font-size: 0.65rem; letter-spacing: 0.2em; text-transform: uppercase; color: #b8924a; margin-bottom: 0.5rem; font-family: 'Jost', sans-serif;">Départ</p>
                    <p style="color: #f5f0e8; font-family: 'Cormorant Garamond', serif; font-size: 1.3rem;">
                        {{ \Carbon\Carbon::parse($reservation->date_fin)->format('d M Y') }}
                    </p>
                </div>
                <div style="text-align: left;">
                    <p style="font-size: 0.65rem; letter-spacing: 0.2em; text-transform: uppercase; color: #b8924a; margin-bottom: 0.5rem; font-family: 'Jost', sans-serif;">Durée</p>
                    <p style="color: #f5f0e8; font-family: 'Cormorant Garamond', serif; font-size: 1.3rem;">
                        {{ \Carbon\Carbon::parse($reservation->date_debut)->diffInDays(\Carbon\Carbon::parse($reservation->date_fin)) }} nuit(s)
                    </p>
                </div>
                <div style="text-align: left;">
                    <p style="font-size: 0.65rem; letter-spacing: 0.2em; text-transform: uppercase; color: #b8924a; margin-bottom: 0.5rem; font-family: 'Jost', sans-serif;">Paiement</p>
                    <p style="color: #f5f0e8; font-family: 'Cormorant Garamond', serif; font-size: 1.3rem;">
                        {{ ucfirst($reservation->mode_paiement) }}
                    </p>
                </div>
            </div>

            {{-- Extras --}}
            @if($reservation->extras && $reservation->extras->count())
            <div style="margin-top: 2rem; padding-top: 2rem; border-top: 1px solid rgba(184,146,74,0.15); text-align: left;">
                <p style="font-size: 0.65rem; letter-spacing: 0.2em; text-transform: uppercase; color: #b8924a; margin-bottom: 1rem; font-family: 'Jost', sans-serif;">Services inclus</p>
                <div style="display: flex; flex-wrap: wrap; gap: 0.5rem;">
                    @foreach($reservation->extras as $extra)
                    <span style="background: rgba(184,146,74,0.1); border: 1px solid rgba(184,146,74,0.2); color: #f5f0e8; font-size: 0.75rem; padding: 0.3rem 0.8rem; font-family: 'Jost', sans-serif;">
                        {{ $extra->service->libelle }}
                    </span>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Total estimé --}}
            <div style="margin-top: 2rem; padding-top: 2rem; border-top: 1px solid rgba(184,146,74,0.15); display: flex; justify-content: space-between; align-items: center;">
                <span style="font-size: 0.75rem; letter-spacing: 0.15em; text-transform: uppercase; color: rgba(245,240,232,0.5); font-family: 'Jost', sans-serif;">Total estimé</span>
                <span style="font-family: 'Cormorant Garamond', serif; font-size: 2rem; color: #b8924a;">
                    {{ number_format(
                        \Carbon\Carbon::parse($reservation->date_debut)->diffInDays(\Carbon\Carbon::parse($reservation->date_fin))
                        * ($reservation->chambre->prix ?? $reservation->chambre->type->prix_base),
                        0, ',', ' '
                    ) }} MAD
                </span>
            </div>
        </div>
@php
    use App\Helpers\SaisonHelper;
    $saison = SaisonHelper::getNom($reservation->date_debut);
    $coeff  = SaisonHelper::getCoefficient($reservation->date_debut);
@endphp

<div style="margin-top: 1rem; display: flex; justify-content: space-between; align-items: center;">
    <span style="font-size: 0.75rem; letter-spacing: 0.15em; text-transform: uppercase;
                 color: rgba(245,240,232,0.5); font-family: 'Jost', sans-serif;">
        Tarif saison
    </span>
    <span style="font-family: 'Cormorant Garamond', serif; font-size: 1.2rem; color: #f5f0e8;">
        @if($saison === 'Été') ☀️
        @elseif($saison === 'Printemps') 🌸
        @elseif($saison === 'Automne') 🍂
        @else ❄️
        @endif
        {{ $saison }}
        <span style="font-size: 0.9rem; color: #b8924a;">
            (x{{ $coeff }})
        </span>
    </span>
</div>
        {{-- Message rassurant --}}
        <div style="display: flex; justify-content: center; gap: 2rem; margin-bottom: 3rem; flex-wrap: wrap;">
            <span style="font-size: 0.75rem; color: rgba(245,240,232,0.45); font-family: 'Jost', sans-serif; letter-spacing: 0.05em;">✓ Confirmation par email sous 24h</span>
            <span style="font-size: 0.75rem; color: rgba(245,240,232,0.45); font-family: 'Jost', sans-serif; letter-spacing: 0.05em;">✓ Annulation gratuite sous 48h</span>
            <span style="font-size: 0.75rem; color: rgba(245,240,232,0.45); font-family: 'Jost', sans-serif; letter-spacing: 0.05em;">✓ Réception 24h/24</span>
        </div>

{{-- Actions --}}
<div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
    <a href="{{ route('dashboard') }}" class="btn-primary">Mes réservations</a>

    @if($reservation->facture)
        <a href="{{ route('factures.pdf', $reservation->facture->id_facture) }}"
           style="display:inline-flex; align-items:center; gap:0.5rem;
                  border: 1px solid rgba(184,146,74,0.4); color: #b8924a;
                  padding: 0.75rem 1.5rem; font-family: 'Jost', sans-serif;
                  font-size: 0.75rem; letter-spacing: 0.2em; text-transform: uppercase;
                  text-decoration: none; transition: all 0.3s;"
           onmouseover="this.style.background='rgba(184,146,74,0.1)'"
           onmouseout="this.style.background='transparent'">
            ↓ Télécharger Facture
        </a>
    @else
        <a href="{{ route('factures.pdf', $reservation->facture->id_facture) }}"
           style="display:inline-flex; align-items:center; gap:0.5rem;
                  border: 1px solid rgba(184,146,74,0.4); color: #b8924a;
                  padding: 0.75rem 1.5rem; font-family: 'Jost', sans-serif;
                  font-size: 0.75rem; letter-spacing: 0.2em; text-transform: uppercase;
                  text-decoration: none; transition: all 0.3s;"
           onmouseover="this.style.background='rgba(184,146,74,0.1)'"
           onmouseout="this.style.background='transparent'">
            ↓ Télécharger Facture
        </a>
    @endif

    <a href="{{ route('home') }}" class="btn-ghost">Retour à l'accueil</a>
</div>

        <p style="margin-top: 2rem; font-size: 0.75rem; color: rgba(245,240,232,0.3); font-family: 'Jost', sans-serif;">
            Une question ? <a href="{{ route('contact') }}" style="color: #b8924a;">Contactez-nous</a> · +212 537 000 000
        </p>
    </div>
</section>

@push('styles')
<style>
@keyframes pulse {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.6; transform: scale(1.1); }
}
</style>
@endpush

@endsection