@extends('layouts.app')
@section('title', 'Café & Bar — Grand Hôtel Lumière')

@section('content')

<section class="page-hero" style="min-height:40vh;background:linear-gradient(160deg,#0a0805,#1a1005);">
    <div class="page-hero-content">
        <span class="section-tag light">Room Service</span>
        <h1 class="page-hero-title">Café <em>& Bar</em></h1>
        <div class="title-ornament light">— ✦ —</div>
        <p class="page-hero-sub">Livraison en chambre • 15 minutes</p>
    </div>
</section>

<section style="padding:80px 0;background:#faf8f4;">
<div class="container">

    @if(!$reservation)
    <div style="background:rgba(184,146,74,0.08);border:1px solid rgba(184,146,74,0.25);border-left:3px solid #b8924a;padding:1.5rem 2rem;margin-bottom:3rem;text-align:center;">
        <p style="color:#b8924a;font-family:'Cormorant Garamond',serif;font-size:1.2rem;">
            ✦ Service réservé aux clients avec une réservation active.
        </p>
        <a href="{{ route('reservations.create') }}" class="btn-primary" style="margin-top:1rem;display:inline-block;">Réserver</a>
    </div>
    @else
    <div style="background:rgba(76,180,76,0.06);border:1px solid rgba(76,180,76,0.2);padding:1rem 1.5rem;margin-bottom:3rem;display:flex;align-items:center;gap:1rem;">
        <span style="font-size:1.5rem;">🛏</span>
        <p style="color:#4cb44c;font-size:0.88rem;">
            Livraison en <strong>Chambre {{ $reservation->chambre->numero }}</strong>
        </p>
    </div>
    @endif

    @if(session('success'))
    <div style="background:rgba(76,180,76,0.1);border:1px solid rgba(76,180,76,0.3);color:#4cb44c;padding:1rem 1.5rem;margin-bottom:2rem;">
        ✓ {{ session('success') }}
    </div>
    @endif

    <div style="display:grid;grid-template-columns:1fr 320px;gap:3rem;align-items:start;">

        {{-- Boissons --}}
        <div>
            @foreach($boissons as $taille => $items)
            <div style="margin-bottom:3rem;">
                <h2 style="font-family:'Cormorant Garamond',serif;font-size:1.8rem;color:#1a1208;margin-bottom:0.5rem;">Format {{ $taille }}</h2>
                <div style="width:40px;height:2px;background:#b8924a;margin-bottom:1.5rem;"></div>
                <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:2px;">
                    @foreach($items as $boisson)
                    <div style="background:white;border:1px solid #e8e0d0;padding:1.5rem;">
                        <div style="font-size:2rem;margin-bottom:0.5rem;">☕</div>
                        <h3 style="font-family:'Cormorant Garamond',serif;font-size:1.2rem;margin-bottom:0.3rem;">{{ $boisson->nom_boisson }}</h3>
                        <p style="font-family:'Cormorant Garamond',serif;font-size:1.3rem;color:#b8924a;margin-bottom:1rem;">
                            {{ number_format($boisson->prix, 0) }} MAD
                        </p>
                        @if($reservation)
                        <form action="{{ route('commandes.cafe.store') }}" method="POST" style="display:flex;gap:8px;">
                            @csrf
                            <input type="hidden" name="id_boisson" value="{{ $boisson->id_boisson }}">
                            <input type="hidden" name="id_chambre" value="{{ $reservation->chambre->id_chambre }}">
                            <input type="number" name="quantite" value="1" min="1" max="10"
                                style="width:55px;padding:6px;border:1px solid #e8e0d0;text-align:center;">
                            <button type="submit" class="btn-primary" style="flex:1;padding:8px;font-size:0.75rem;">
                                Commander
                            </button>
                        </form>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>

        {{-- Sidebar --}}
        <div style="position:sticky;top:100px;">
            <div style="background:white;border:1px solid #e8e0d0;border-top:3px solid #b8924a;padding:2rem;">
                <h3 style="font-family:'Cormorant Garamond',serif;font-size:1.4rem;margin-bottom:0.5rem;">Mes commandes</h3>
                <div style="width:30px;height:1px;background:#b8924a;margin-bottom:1.5rem;"></div>
                @forelse($commandes as $cmd)
                <div style="padding:0.8rem 0;border-bottom:1px solid #f0ebe0;">
                    <div style="display:flex;justify-content:space-between;align-items:start;">
                        <div>
                            <p style="font-size:0.88rem;color:#1a1208;">{{ $cmd->boisson->nom_boisson }}</p>
                            <p style="font-size:0.72rem;color:#6b5c3e;">Qté: {{ $cmd->quantite }}</p>
                        </div>
                        <div style="text-align:right;">
                            <p style="font-size:0.88rem;color:#b8924a;">{{ number_format($cmd->montant_total, 0) }} MAD</p>
                            <span style="font-size:0.65rem;padding:2px 8px;background:rgba(184,146,74,0.1);color:#b8924a;">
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
                <a href="{{ route('commandes.restaurant') }}" class="btn-ghost" style="width:100%;display:block;">
                    🍽 Menu Restaurant
                </a>
            </div>
        </div>
    </div>
</div>
</section>
@endsection
