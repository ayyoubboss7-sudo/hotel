@extends('layouts.app')
@section('title', 'Chambres & Suites — Grand Hôtel Lumière')

@section('content')

<section class="page-hero page-hero-rooms">
    <div class="page-hero-overlay"></div>
    <div class="page-hero-content">
        <span class="section-tag light">Hébergement</span>
        <h1 class="page-hero-title">Chambres<br>& <em>Suites</em></h1>
        <div class="title-ornament light">— ✦ —</div>
        <p>Chaque espace, une invitation au rêve</p>
    </div>
</section>

<section class="section-filter">
    <div class="container">
        <div class="filter-bar">
            <button class="filter-btn active" data-filter="all">Toutes</button>
            <button class="filter-btn" data-filter="simple">Simple</button>
            <button class="filter-btn" data-filter="double">Double</button>
            <button class="filter-btn" data-filter="suite">Suite</button>
            <button class="filter-btn" data-filter="familiale">Familiale</button>
            <button class="filter-btn" data-filter="penthouse">Penthouse</button>
        </div>
    </div>
</section>

<section class="section-rooms-full">
    <div class="container">
        <div class="rooms-list">
            @foreach($chambers as $chambre)
            <div class="room-list-item" data-type="{{ strtolower($chambre->type->libelle) }}">
                <div class="room-list-img">
                    <img src="{{ $chambre->type->image_url ?? asset('images/simple.jpg') }}" alt="{{ $chambre->type->libelle }}" onerror="this.style.background='linear-gradient(160deg,#1e1608,#2d2010)'">
                    <div class="room-status status-{{ $chambre->statut === 'libre' ? 'available' : 'occupied' }}">
                        {{ $chambre->statut === 'libre' ? 'Disponible' : ucfirst($chambre->statut) }}
                    </div>
                </div>
                <div class="room-list-body">
                    <div class="room-list-header">
                        <div>
                            <span class="room-number">Chambre {{ $chambre->numero }}</span>
                            <h2>{{ $chambre->type->libelle }}
                                @if($chambre->type->libelle === 'Penthouse' || $chambre->type->libelle === 'Suite')
                                <em> — Signature</em>
                                @endif
                            </h2>
                        </div>
                        <div class="room-price">
                            <span class="price-amount">{{ number_format($chambre->prix ?? $chambre->type->prix_base, 0) }}</span>
                            <span class="price-currency">MAD / nuit</span>
                        </div>
                    </div>
                    <p class="room-description">{{ $chambre->type->description }}</p>
                    <div class="room-details">
                        <span class="room-detail-pill">👥 {{ $chambre->type->capacite }} personnes</span>
                        <span class="room-detail-pill">🏢 Étage {{ $chambre->etage }}</span>
                        @foreach($chambre->equipements->take(4) as $eq)
                        <span class="room-detail-pill">✓ {{ $eq->libelle }}</span>
                        @endforeach
                    </div>
                    <div class="room-list-actions">
                        <a href="{{ route('rooms.show', $chambre->id_chambre) }}" class="btn-ghost-sm">Voir détails</a>
                        @if($chambre->statut === 'libre')
                        <a href="{{ route('reservations.create', ['id_chambre' => $chambre->id_chambre]) }}" class="btn-primary-sm">Réserver</a>
                        @else
                        <span class="btn-disabled">Indisponible</span>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
document.querySelectorAll('.filter-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        const filter = this.dataset.filter;
        document.querySelectorAll('.room-list-item').forEach(item => {
            item.style.display = (filter === 'all' || item.dataset.type.includes(filter)) ? 'flex' : 'none';
        });
    });
});

</script>
@endpush
@push('styles')
<style>
/* Bouton désactivé */
.btn-disabled {
    display: inline-block;
    padding: 0.5rem 1.2rem;
    font-size: 0.75rem;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: #6b5c3e;
    border: 1px solid rgba(107,92,62,0.3);
    cursor: not-allowed;
    opacity: 0.6;
    font-family: 'Jost', sans-serif;
}

/* Badge statut */
.status-available {
    background: rgba(76,180,76,0.85);
    color: white;
}
.status-occupied {
    background: rgba(180,76,76,0.85);
    color: white;
}

/* Chambre occupée — légèrement grisée */
.room-list-item:has(.status-occupied) {
    opacity: 0.75;
}
.room-list-item:has(.status-occupied) .room-list-img {
    filter: grayscale(30%);
}
</style>
@endpush