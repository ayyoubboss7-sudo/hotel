@extends('layouts.app')
@section('title', '{{ $chambre->type->libelle }} — Grand Hôtel Lumière')

@section('content')

<section class="room-detail-hero">
    <div class="room-detail-img">
        <img src="{{ $chambre->type->image_url ?? asset('images/simple.jpg') }}" alt="{{ $chambre->type->libelle }}" onerror="this.style.background='linear-gradient(160deg,#1e1608,#2d2010)'">
    </div>
    <div class="room-detail-overlay"></div>
    <div class="room-detail-header">
        <span class="section-tag light">Chambre {{ $chambre->numero }} — Étage {{ $chambre->etage }}</span>
        <h1>{{ $chambre->type->libelle }}<em> Suite</em></h1>
        <div class="title-ornament light">— ✦ —</div>
    </div>
</section>

<section class="room-detail-content">
    <div class="container">
        <div class="room-detail-layout">
            <div class="room-detail-main">
                <div class="room-detail-section">
                    <h2>Description</h2>
                    <p>{{ $chambre->type->description }}</p>
                    <p>Située au {{ $chambre->etage }}ème étage, cette chambre offre une vue imprenable et un confort inégalé. Chaque détail a été soigneusement sélectionné pour garantir une expérience de séjour inoubliable.</p>
                </div>
                <div class="room-detail-section">
                    <h2>Équipements</h2>
                    <div class="equip-grid">
                        @foreach($chambre->equipements as $eq)
                        <div class="equip-item">
                            <span class="equip-check">✓</span>
                            <span>{{ $eq->libelle }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
                @if($similar->isNotEmpty())
                <div class="room-detail-section">
                    <h2>Chambres similaires</h2>
                    <div class="similar-grid">
                        @foreach($similar as $s)
                        <a href="{{ route('rooms.show', $s->id_chambre) }}" class="similar-card">
                            <span>Chambre {{ $s->numero }}</span>
                            <span>Étage {{ $s->etage }}</span>
                            <span class="similar-price">{{ number_format($s->prix ?? $s->type->prix_base, 0) }} MAD</span>
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
            <div class="room-detail-sidebar">
                <div class="booking-card">
                    <div class="booking-price">
                        <span class="price-amount">{{ number_format($chambre->prix ?? $chambre->type->prix_base, 0) }}</span>
                        <span class="price-currency">MAD / nuit</span>
                    </div>
                    <div class="booking-meta">
                        <span>👥 {{ $chambre->type->capacite }} personnes max</span>
                        <span>🏢 Étage {{ $chambre->etage }}</span>
                        <span class="status-{{ $chambre->statut === 'libre' ? 'available' : 'occupied' }}">
                            ● {{ $chambre->statut === 'libre' ? 'Disponible' : ucfirst($chambre->statut) }}
                        </span>
                    </div>
                    @if($chambre->statut === 'libre')
                    <a href="{{ route('reservations.create', ['id_chambre' => $chambre->id_chambre]) }}" class="btn-primary btn-full" style="margin-top:1.5rem; text-align:center">
                        Réserver cette suite
                    </a>
                    @else
                    <div class="btn-disabled btn-full" style="margin-top:1.5rem; text-align:center">Indisponible</div>
                    @endif
                    <a href="{{ route('rooms.index') }}" class="btn-ghost-sm btn-full-sm" style="margin-top:0.8rem">← Toutes les chambres</a>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@push('styles')
<style>
.room-detail-hero { height: 70vh; position: relative; display: flex; align-items: flex-end; overflow: hidden; }
.room-detail-img { position: absolute; inset: 0; }
.room-detail-img img { width: 100%; height: 100%; object-fit: cover; }
.room-detail-overlay { position: absolute; inset: 0; background: linear-gradient(to top, rgba(13,12,9,0.9) 0%, transparent 60%); }
.room-detail-header { position: relative; z-index: 1; padding: 3rem; max-width: 1280px; margin: 0 auto; width: 100%; }
.room-detail-header h1 em { display: inline; }
.room-detail-content { padding: 5rem 0 8rem; }
.room-detail-layout { display: grid; grid-template-columns: 1fr 320px; gap: 4rem; align-items: start; }
.room-detail-section { margin-bottom: 3rem; padding-bottom: 3rem; border-bottom: 1px solid var(--border); }
.room-detail-section h2 { font-size: 1.5rem; margin-bottom: 1.5rem; }
.room-detail-section p { margin-bottom: 1rem; }
.equip-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 0.8rem; }
.equip-item { display: flex; align-items: center; gap: 0.8rem; padding: 0.7rem 1rem; border: 1px solid var(--border); font-size: 0.82rem; color: var(--text-muted); }
.equip-check { color: var(--gold); }
.similar-grid { display: flex; flex-direction: column; gap: 2px; }
.similar-card { display: flex; justify-content: space-between; align-items: center; padding: 1rem 1.2rem; background: var(--bg-card); border: 1px solid var(--border); font-size: 0.82rem; color: var(--text-muted); transition: var(--transition); }
.similar-card:hover { border-color: var(--gold); color: var(--text-light); }
.similar-price { color: var(--gold); font-family: var(--font-serif); }
.booking-card { background: var(--bg-card); border: 1px solid var(--border); padding: 2rem; position: sticky; top: 100px; }
.booking-price { margin-bottom: 1.5rem; }
.booking-meta { display: flex; flex-direction: column; gap: 0.5rem; font-size: 0.8rem; color: var(--text-muted); }
@media (max-width: 768px) { .room-detail-layout { grid-template-columns: 1fr; } .booking-card { position: static; } }
</style>
@endpush
