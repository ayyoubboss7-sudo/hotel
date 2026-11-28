@extends('layouts.app')
@section('title', 'Mon Espace — Grand Hôtel Lumière')

@section('content')

<section class="page-hero" style="min-height:40vh;background:linear-gradient(160deg,#120f07,#0d0c09);padding-top:80px;">
    <div class="page-hero-content">
        <span class="section-tag light">Espace personnel</span>
        <h1 class="page-hero-title">Bienvenue,<br><em>{{ $user->client?->prenom ?? $user->nom_utilisateur }}</em></h1>
        <div class="title-ornament light">— ✦ —</div>
    </div>
</section>

<section style="padding:5rem 0 8rem;background:#faf8f4;">
    <div class="container">

        @if(session('success'))
        <div style="background:rgba(76,180,76,0.1);border:1px solid rgba(76,180,76,0.3);color:#4cb44c;padding:1rem 1.5rem;margin-bottom:2rem;">
            ✓ {{ session('success') }}
        </div>
        @endif

        <div style="display:grid;grid-template-columns:260px 1fr;gap:3rem;align-items:start;">

            {{-- Sidebar --}}
            <aside>
                <div style="background:white;border:1px solid #e8e0d0;border-top:3px solid #b8924a;padding:2rem;text-align:center;margin-bottom:2px;">
                    <div style="width:60px;height:60px;border-radius:50%;background:#2a1f0d;display:flex;align-items:center;justify-content:center;font-family:'Cormorant Garamond',serif;font-size:1.8rem;color:#b8924a;margin:0 auto 1rem;">
                        {{ strtoupper(substr($user->client?->prenom ?? $user->nom_utilisateur, 0, 1)) }}
                    </div>
                    <h3 style="font-family:'Cormorant Garamond',serif;font-size:1.2rem;margin-bottom:0.3rem;">
                        {{ $user->client?->prenom }} {{ $user->client?->nom }}
                    </h3>
                    <p style="font-size:0.78rem;color:#6b5c3e;">{{ $user->client?->email }}</p>
                    <span style="display:inline-block;margin-top:0.8rem;padding:0.3rem 0.8rem;border:1px solid #b8924a;color:#b8924a;font-size:0.7rem;letter-spacing:0.1em;">
                        ✦ {{ $user->client?->points_fidelite ?? 0 }} points
                    </span>
                </div>

                <nav style="background:white;border:1px solid #e8e0d0;overflow:hidden;">
                    <a href="{{ route('dashboard') }}" style="display:block;padding:1rem 1.5rem;font-size:0.78rem;letter-spacing:0.1em;text-transform:uppercase;color:#b8924a;border-bottom:1px solid #e8e0d0;background:rgba(184,146,74,0.05);">
                        Mes réservations
                    </a>
                    <a href="{{ route('reservations.create') }}" style="display:block;padding:1rem 1.5rem;font-size:0.78rem;letter-spacing:0.1em;text-transform:uppercase;color:#6b5c3e;border-bottom:1px solid #e8e0d0;">
                        Nouvelle réservation
                    </a>
                    <a href="{{ route('commandes.restaurant') }}" style="display:block;padding:1rem 1.5rem;font-size:0.78rem;letter-spacing:0.1em;text-transform:uppercase;color:#6b5c3e;border-bottom:1px solid #e8e0d0;">
                        Room Service
                    </a>
                    <a href="{{ route('commandes.cafe') }}" style="display:block;padding:1rem 1.5rem;font-size:0.78rem;letter-spacing:0.1em;text-transform:uppercase;color:#6b5c3e;border-bottom:1px solid #e8e0d0;">
                        Café & Bar
                    </a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" style="display:block;width:100%;text-align:left;padding:1rem 1.5rem;font-size:0.78rem;letter-spacing:0.1em;text-transform:uppercase;color:#c94a4a;background:none;border:none;cursor:pointer;font-family:'Jost',sans-serif;">
                            Déconnexion
                        </button>
                    </form>
                </nav>
            </aside>

            {{-- Main --}}
            <main>
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:2rem;">
                    <h2 style="font-family:'Cormorant Garamond',serif;font-size:2rem;">Mes <em>Réservations</em></h2>
                    <a href="{{ route('reservations.create') }}" class="btn-primary">+ Nouvelle</a>
                </div>

                @if($reservations->isEmpty())
                <div style="text-align:center;padding:5rem 2rem;border:1px solid #e8e0d0;background:white;">
                    <span style="font-size:2rem;color:#b8924a;opacity:0.3;display:block;margin-bottom:1.5rem;">✦</span>
                    <h3 style="font-family:'Cormorant Garamond',serif;font-size:1.5rem;margin-bottom:0.5rem;">Aucune réservation</h3>
                    <p style="color:#6b5c3e;margin-bottom:2rem;">Commencez votre premier séjour d'exception.</p>
                    <a href="{{ route('reservations.create') }}" class="btn-primary">Réserver maintenant</a>
                </div>
                @else
                <div style="display:flex;flex-direction:column;gap:2px;">
                    @foreach($reservations as $res)
                    <div style="background:white;border:1px solid #e8e0d0;border-left:3px solid {{ $res->statut === 'confirmée' ? '#4cb44c' : ($res->statut === 'annulée' ? '#c94a4a' : '#b8924a') }};overflow:hidden;{{ $res->statut === 'annulée' ? 'opacity:0.6;' : '' }}">
                        <div style="display:flex;justify-content:space-between;align-items:flex-start;padding:1.5rem 1.5rem 0;">
                            <div>
                                <span style="font-size:0.65rem;letter-spacing:0.2em;color:#b8924a;display:block;margin-bottom:0.2rem;">
                                    #{{ str_pad($res->id_reservation, 5, '0', STR_PAD_LEFT) }}
                                </span>
                                <h3 style="font-family:'Cormorant Garamond',serif;font-size:1.2rem;">
                                    {{ $res->chambre?->type?->libelle }} — Ch. {{ $res->chambre?->numero }}
                                </h3>
                            </div>
                            <span style="font-size:0.65rem;letter-spacing:0.12em;text-transform:uppercase;padding:0.3rem 0.8rem;border:1px solid #e8e0d0;color:#6b5c3e;">
                                {{ $res->statut }}
                            </span>
                        </div>
                        <div style="padding:1rem 1.5rem 1.5rem;">
                            <div style="display:flex;align-items:center;gap:2rem;flex-wrap:wrap;">
                                <div>
                                    <span style="display:block;font-size:0.62rem;letter-spacing:0.15em;text-transform:uppercase;color:#b8924a;margin-bottom:0.2rem;">Arrivée</span>
                                    <span style="font-size:0.9rem;">{{ \Carbon\Carbon::parse($res->date_debut)->format('d M Y') }}</span>
                                </div>
                                <span style="color:#6b5c3e;">→</span>
                                <div>
                                    <span style="display:block;font-size:0.62rem;letter-spacing:0.15em;text-transform:uppercase;color:#b8924a;margin-bottom:0.2rem;">Départ</span>
                                    <span style="font-size:0.9rem;">{{ \Carbon\Carbon::parse($res->date_fin)->format('d M Y') }}</span>
                                </div>
                                <div>
                                    <span style="display:block;font-size:0.62rem;letter-spacing:0.15em;text-transform:uppercase;color:#b8924a;margin-bottom:0.2rem;">Durée</span>
                                    <span style="font-size:0.9rem;">
                                        {{ \Carbon\Carbon::parse($res->date_debut)->diffInDays(\Carbon\Carbon::parse($res->date_fin)) }} nuit(s)
                                    </span>
                                </div>
                                <div>
                                    <span style="display:block;font-size:0.62rem;letter-spacing:0.15em;text-transform:uppercase;color:#b8924a;margin-bottom:0.2rem;">Paiement</span>
                                    <span style="font-size:0.9rem;">{{ ucfirst($res->mode_paiement ?? '—') }}</span>
                                </div>
                            </div>

                            @if($res->facture)
                            <div style="margin-top:1rem;padding-top:1rem;border-top:1px solid #f0ebe0;display:flex;align-items:center;gap:1rem;">
                                <span style="font-size:0.78rem;color:#6b5c3e;">Total facturé :</span>
                                <strong style="font-family:'Cormorant Garamond',serif;font-size:1.2rem;color:#b8924a;">
                                    {{ number_format($res->facture->montant_total, 0) }} MAD
                                </strong>
                                <span style="font-size:0.7rem;color:{{ $res->facture->statut_paiement === 'payé' ? '#4cb44c' : '#6b5c3e' }};">
                                    {{ $res->facture->statut_paiement }}
                                </span>
                            </div>
                            @endif
                        </div>

                        @if($res->statut === 'en attente')
                        <div style="padding:0 1.5rem 1.5rem;">
                            <form action="{{ route('reservations.destroy', $res->id_reservation) }}" method="POST"
                                  onsubmit="return confirm('Annuler cette réservation ?')">
                                @csrf @method('DELETE')
                                <button type="submit" style="font-size:0.72rem;letter-spacing:0.1em;text-transform:uppercase;padding:0.4rem 1rem;border:1px solid #c94a4a;color:#c94a4a;background:none;cursor:pointer;font-family:'Jost',sans-serif;">
                                    Annuler la réservation
                                </button>
                            </form>
                        </div>
                        @endif
                    </div>
                    @endforeach
                </div>
                @endif
            </main>
        </div>
    </div>
</section>

@endsection
