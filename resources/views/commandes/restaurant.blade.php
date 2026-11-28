@extends('layouts.app')
@section('title', 'Menu Restaurant — Grand Hôtel Lumière')

@section('content')

<section class="page-hero" style="min-height:40vh;background:linear-gradient(160deg,#0d0a04,#1a1005);">
    <div class="page-hero-content">
        <span class="section-tag light">Room Service</span>
        <h1 class="page-hero-title">Menu <em>Restaurant</em></h1>
        <div class="title-ornament light">— ✦ —</div>
        <p class="page-hero-sub">Livraison en chambre • 30 minutes</p>
    </div>
</section>

<section style="padding:80px 0;background:#faf8f4;">
<div class="container">

    @if(!$reservation)
    <div style="background:rgba(184,146,74,0.08);border:1px solid rgba(184,146,74,0.25);border-left:3px solid #b8924a;padding:1.5rem 2rem;margin-bottom:3rem;text-align:center;">
        <p style="color:#b8924a;font-family:'Cormorant Garamond',serif;font-size:1.2rem;">
            ✦ Le service room service est réservé aux clients ayant une réservation active.
        </p>
        <a href="{{ route('reservations.create') }}" class="btn-primary" style="margin-top:1rem;display:inline-block;">Réserver une chambre</a>
    </div>
    @else
    <div style="background:rgba(76,180,76,0.06);border:1px solid rgba(76,180,76,0.2);padding:1rem 1.5rem;margin-bottom:3rem;display:flex;align-items:center;gap:1rem;">
        <span style="font-size:1.5rem;">🛏</span>
        <p style="color:#4cb44c;font-size:0.88rem;">
            Livraison en <strong>Chambre {{ $reservation->chambre->numero }}</strong> —
            {{ $reservation->chambre->type->libelle }}
        </p>
    </div>
    @endif

    @if(session('success'))
    <div style="background:rgba(76,180,76,0.1);border:1px solid rgba(76,180,76,0.3);color:#4cb44c;padding:1rem 1.5rem;margin-bottom:2rem;border-radius:2px;">
        ✓ {{ session('success') }}
    </div>
    @endif

    <div style="display:grid;grid-template-columns:1fr 320px;gap:3rem;align-items:start;">

        {{-- Menu --}}
        <div>
            @foreach($menu as $categorie => $plats)
            <div style="margin-bottom:3rem;">
                <h2 style="font-family:'Cormorant Garamond',serif;font-size:1.8rem;color:#1a1208;margin-bottom:0.5rem;">{{ $categorie }}</h2>
                <div style="width:40px;height:2px;background:#b8924a;margin-bottom:1.5rem;"></div>
                <div style="display:flex;flex-direction:column;gap:2px;">
                    @foreach($plats as $plat)
                    <div style="background:white;border:1px solid #e8e0d0;padding:1.5rem;display:flex;justify-content:space-between;align-items:center;gap:2rem;">
                        <div>
                            <h3 style="font-family:'Cormorant Garamond',serif;font-size:1.2rem;margin-bottom:0.3rem;">{{ $plat->nom_plat }}</h3>
                        </div>
                        <div style="display:flex;align-items:center;gap:1.5rem;flex-shrink:0;">
                            <span style="font-family:'Cormorant Garamond',serif;font-size:1.3rem;color:#b8924a;white-space:nowrap;">
                                {{ number_format($plat->prix, 0) }} MAD
                            </span>
                            @if($reservation)
                            <form action="{{ route('commandes.restaurant.store') }}" method="POST" style="display:flex;align-items:center;gap:8px;">
                                @csrf
                                <input type="hidden" name="id_repas" value="{{ $plat->id_repas }}">
                                <input type="hidden" name="id_chambre" value="{{ $reservation->chambre->id_chambre }}">
                                <input type="number" name="quantite" value="1" min="1" max="10"
                                    style="width:55px;padding:6px;border:1px solid #e8e0d0;text-align:center;font-size:0.9rem;">
                                <button type="submit" class="btn-primary" style="padding:8px 16px;font-size:0.75rem;white-space:nowrap;">
                                    Commander
                                </button>
                            </form>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>

        {{-- Sidebar commandes récentes --}}
        <div style="position:sticky;top:100px;">
            <div style="background:white;border:1px solid #e8e0d0;border-top:3px solid #b8924a;padding:2rem;">
                <h3 style="font-family:'Cormorant Garamond',serif;font-size:1.4rem;margin-bottom:0.5rem;">Mes commandes</h3>
                <div style="width:30px;height:1px;background:#b8924a;margin-bottom:1.5rem;"></div>
                @forelse($commandes as $cmd)
                <div style="padding:0.8rem 0;border-bottom:1px solid #f0ebe0;">
                    <div style="display:flex;justify-content:space-between;align-items:start;">
                        <div>
                            <p style="font-size:0.88rem;color:#1a1208;">{{ $cmd->repas->nom_plat }}</p>
                            <p style="font-size:0.72rem;color:#6b5c3e;">Qté: {{ $cmd->quantite }}</p>
                        </div>
                        <div style="text-align:right;">
                            <p style="font-size:0.88rem;color:#b8924a;">{{ number_format($cmd->montant_total, 0) }} MAD</p>
                            <span style="font-size:0.65rem;padding:2px 8px;background:{{ $cmd->statut === 'livré' ? 'rgba(76,180,76,0.1)' : 'rgba(184,146,74,0.1)' }};color:{{ $cmd->statut === 'livré' ? '#4cb44c' : '#b8924a' }};">
                                {{ $cmd->statut }}
                            </span>
                        </div>
                    </div>
                </div>
                @empty
                <p style="color:#6b5c3e;font-size:0.85rem;text-align:center;padding:1rem 0;">Aucune commande récente</p>
                @endforelse
            </div>

            <div style="margin-top:1rem;text-align:center;">
                <a href="{{ route('commandes.cafe') }}" class="btn-ghost" style="width:100%;display:block;">
                    ☕ Café & Bar
                </a>
            </div>
        </div>
    </div>
</div>
</section>
@endsection
