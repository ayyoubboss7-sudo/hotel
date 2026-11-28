@extends('layouts.app')
@section('title', 'Restaurant — Grand Hôtel Lumière')

@section('content')

<section class="page-hero page-hero-restaurant">
    <div class="page-hero-overlay"></div>
    <div class="page-hero-content">
        <span class="section-tag light">Gastronomie</span>
        <h1 class="page-hero-title">Le Restaurant<br><em>Lumière</em></h1>
        <div class="title-ornament light">— ✦ —</div>
        <p>Une symphonie de saveurs, une ode à la haute cuisine</p>
    </div>
</section>

<section class="section-menu">
    <div class="container">
        <div class="menu-intro">
            <span class="section-tag">Notre Carte</span>
            <h2 class="section-title">Le Menu<br><em>du Chef</em></h2>
            <div class="title-ornament">— ✦ —</div>
            <p class="menu-intro-text">Notre Chef étoilé Youssef Benali compose chaque jour une partition culinaire qui célèbre les produits du terroir marocain sublimés par les techniques de la grande cuisine française.</p>
        </div>

        <!-- Category Tabs -->
        <div class="menu-tabs">
            <button class="menu-tab active" data-cat="Entrée">Entrées</button>
            <div class="tab-ornament">✦</div>
            <button class="menu-tab" data-cat="Plat principal">Plats</button>
            <div class="tab-ornament">✦</div>
            <button class="menu-tab" data-cat="Dessert">Desserts</button>
            <div class="tab-ornament">✦</div>
            <button class="menu-tab" data-cat="Boisson">Boissons</button>
        </div>

        <div class="menu-grid" id="menuGrid">
            @foreach($menuItems as $item)
            <div class="menu-item" data-cat="{{ $item->categorie }}" style="{{ !in_array($item->categorie, ['Entrée']) ? 'display:none' : '' }}">
                <div class="menu-item-body">
                    <div class="menu-item-header">
                        <h3>{{ $item->nom_plat }}</h3>
                        <span class="menu-item-price">{{ number_format($item->prix, 0) }} MAD</span>
                    </div>
                    <span class="menu-item-cat">{{ $item->categorie }}</span>
                    @if(!$item->disponibilite)
                    <span class="menu-unavailable">Indisponible aujourd'hui</span>
                    @endif
                </div>
                <div class="menu-item-ornament">✦</div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Cafe Section -->
<section class="section-cafe">
    <div class="container">
        <div class="section-header centered">
            <span class="section-tag">Café & Lounge</span>
            <h2 class="section-title">Le Bar<br><em>Lumière</em></h2>
            <div class="title-ornament">— ✦ —</div>
        </div>
        <div class="cafe-grid">
            @foreach($cafeItems as $boisson)
            <div class="cafe-card">
                <span class="cafe-icon">☕</span>
                <h4>{{ $boisson->nom_boisson }}</h4>
                <span class="cafe-size">{{ $boisson->taille }}</span>
                <span class="cafe-price">{{ number_format($boisson->prix, 0) }} MAD</span>
            </div>
            @endforeach
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
document.querySelectorAll('.menu-tab').forEach(tab => {
    tab.addEventListener('click', function() {
        document.querySelectorAll('.menu-tab').forEach(t => t.classList.remove('active'));
        this.classList.add('active');
        const cat = this.dataset.cat;
        document.querySelectorAll('.menu-item').forEach(item => {
            item.style.display = item.dataset.cat === cat ? 'flex' : 'none';
        });
    });
});
</script>
@endpush
