@extends('layouts.app')
@section('title', 'À Propos — Grand Hôtel Lumière')

@section('content')

<!-- Page Hero -->
<section class="page-hero">
    <div class="page-hero-bg" style="background: linear-gradient(160deg, #0d0a04 0%, #1e1608 50%, #2a1f0d 100%);"></div>
    <div class="page-hero-content">
        <span class="section-tag light">Notre Histoire</span>
        <h1 class="page-hero-title">À <em>Propos</em></h1>
        <div class="title-ornament light">— ✦ —</div>
        <p class="page-hero-sub">Un siècle d'élégance au cœur de Rabat</p>
    </div>
</section>

<!-- Histoire Section -->
<section class="section-intro" style="padding: 100px 0;">
    <div class="container">
        <div class="intro-layout">
            <div class="intro-visual">
                <div class="intro-img-frame">
                    <img src="{{ asset('images/room-default.jpg') }}" alt="Lobby Historique"
                         onerror="this.style.background='linear-gradient(135deg,#1a1208,#3d2b0a)'">
                    <div class="img-ornament-tl">✦</div>
                    <div class="img-ornament-br">✦</div>
                </div>
            </div>
            <div class="intro-text">
                <span class="section-tag">Depuis 1924</span>
                <h2 class="section-title">Un héritage<br><em>d'excellence</em></h2>
                <div class="title-ornament">— ✦ —</div>
                <p>Fondé en 1924 par la famille Lumière, notre hôtel est né d'une vision audacieuse : offrir à Rabat un établissement à la hauteur des plus grandes maisons européennes, tout en célébrant la richesse de l'architecture mauresque.</p>
                <p>Cent ans plus tard, le Grand Hôtel Lumière demeure fidèle à cette promesse fondatrice — un lieu où chaque pierre raconte une histoire, où chaque service est un art de vivre.</p>
            </div>
        </div>
    </div>
</section>

<!-- Valeurs -->
<section class="section-experience">
    <div class="experience-bg"></div>
    <div class="container">
        <div class="section-header centered light">
            <span class="section-tag light">Nos Valeurs</span>
            <h2 class="section-title light">Ce qui nous<br><em>définit</em></h2>
            <div class="title-ornament light">— ✦ —</div>
        </div>
        <div class="experience-grid">
            <div class="exp-card">
                <div class="exp-icon">🏛</div>
                <h3>Patrimoine</h3>
                <p>Classé monument historique, notre bâtiment incarne le mariage parfait entre l'art mauresque et l'Art Déco des années 20.</p>
            </div>
            <div class="exp-card featured">
                <div class="exp-icon">✦</div>
                <h3>Excellence</h3>
                <p>Chaque détail est soigné avec une rigueur absolue. De la sélection de nos tissus aux formations de notre équipe, rien n'est laissé au hasard.</p>
            </div>
            <div class="exp-card">
                <div class="exp-icon">🌿</div>
                <h3>Durabilité</h3>
                <p>Engagés pour un luxe responsable, nous préservons notre environnement tout en offrant une expérience de premier rang.</p>
            </div>
        </div>
    </div>
</section>

<!-- Chiffres clés -->
<section style="padding: 80px 0; background: var(--bg-light, #faf8f4);">
    <div class="container">
        <div class="section-header centered">
            <span class="section-tag">En chiffres</span>
            <h2 class="section-title">Notre <em>hôtel</em></h2>
            <div class="title-ornament">— ✦ —</div>
        </div>
        <div class="stats-bar" style="margin-top: 40px; border-radius: 12px;">
            <div class="stats-container">
                <div class="stat-item">
                    <span class="stat-number">100</span>
                    <span class="stat-label">Ans d'histoire</span>
                </div>
                <div class="stat-divider">✦</div>
                <div class="stat-item">
                    <span class="stat-number">48</span>
                    <span class="stat-label">Suites de luxe</span>
                </div>
                <div class="stat-divider">✦</div>
                <div class="stat-item">
                    <span class="stat-number">120</span>
                    <span class="stat-label">Collaborateurs</span>
                </div>
                <div class="stat-divider">✦</div>
                <div class="stat-item">
                    <span class="stat-number">5★</span>
                    <span class="stat-label">Étoiles</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="section-reserve">
    <div class="container">
        <div class="reserve-card">
            <div class="reserve-ornament-tl">✦</div>
            <div class="reserve-ornament-br">✦</div>
            <span class="section-tag">Vivez l'expérience</span>
            <h2>Rejoignez notre<br><em>histoire</em></h2>
            <p>Réservez votre séjour et devenez acteur d'un siècle d'élégance</p>
            <a href="{{ route('reservations.create') }}" class="btn-primary" style="margin-top: 24px; display: inline-block;">Réserver maintenant</a>
        </div>
    </div>
</section>

@endsection
