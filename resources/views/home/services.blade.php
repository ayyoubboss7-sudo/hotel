@extends('layouts.app')
@section('title', 'Services & Spa — Grand Hôtel Lumière')

@section('content')

<!-- Page Hero -->
<section class="page-hero">
    <div class="page-hero-bg" style="background: linear-gradient(160deg, #0d0a04 0%, #1e1608 50%, #2a1f0d 100%);"></div>
    <div class="page-hero-content">
        <span class="section-tag light">Bien-être & Luxe</span>
        <h1 class="page-hero-title">Nos <em>Services</em></h1>
        <div class="title-ornament light">— ✦ —</div>
        <p class="page-hero-sub">Une expérience sensorielle au-delà de l'ordinaire</p>
    </div>
</section>

<!-- Services principaux -->
<section class="section-experience">
    <div class="experience-bg"></div>
    <div class="container">
        <div class="section-header centered light">
            <span class="section-tag light">Exclusivité</span>
            <h2 class="section-title light">Nos services<br><em>signature</em></h2>
            <div class="title-ornament light">— ✦ —</div>
        </div>
        <div class="experience-grid">
            <div class="exp-card">
                <div class="exp-icon">♨</div>
                <h3>Hammam Royal</h3>
                <p>Vivez une expérience authentique dans notre hammam traditionnel de 400 m², avec soins au savon beldi et ghassoul de l'Atlas.</p>
            </div>
            <div class="exp-card featured">
                <div class="exp-icon">🌊</div>
                <h3>Piscine Chauffée</h3>
                <p>Notre piscine intérieure chauffée à 28°C est disponible en accès privatif sur réservation, avec service de bar en bord de bassin.</p>
            </div>
            <div class="exp-card">
                <div class="exp-icon">💆</div>
                <h3>Soins & Massages</h3>
                <p>Nos thérapeutes certifiés vous proposent une gamme complète de soins corporels et de massages aux huiles d'argan du Maroc.</p>
            </div>
        </div>
    </div>
</section>

<!-- Services extras dynamiques -->
@if(isset($services) && $services->count())
<section style="padding: 100px 0; background: #faf8f4;">
    <div class="container">
        <div class="section-header centered">
            <span class="section-tag">À la carte</span>
            <h2 class="section-title">Services <em>disponibles</em></h2>
            <div class="title-ornament">— ✦ —</div>
        </div>
        <div class="rooms-grid" style="margin-top: 60px;">
            @foreach($services as $service)
            <div class="room-card">
                <div class="room-card-body" style="padding: 36px;">
                    <div class="room-card-meta">
                        <span class="room-type-label">Service</span>
                    </div>
                    <h3>{{ $service->libelle }}</h3>
                    @if($service->description)
                        <p style="color: #6b5c3e; margin: 12px 0; font-size: 0.95rem; line-height: 1.7;">{{ $service->description }}</p>
                    @endif
                    <div class="room-card-badge" style="position: static; display: inline-block; margin-top: 16px;">
                        {{ number_format($service->prix, 0) }} MAD
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- CTA Réservation -->
<section class="section-reserve">
    <div class="container">
        <div class="reserve-card">
            <div class="reserve-ornament-tl">✦</div>
            <div class="reserve-ornament-br">✦</div>
            <span class="section-tag">Réservation</span>
            <h2>Planifiez votre<br><em>moment de sérénité</em></h2>
            <p>Nos conseillers vous accompagnent pour composer votre séjour sur mesure</p>
            <div style="display: flex; gap: 16px; justify-content: center; flex-wrap: wrap; margin-top: 32px;">
                <a href="{{ route('reservations.create') }}" class="btn-primary">Réserver un séjour</a>
                <a href="{{ route('contact') }}" class="btn-ghost">Nous contacter</a>
            </div>
        </div>
    </div>
</section>

@endsection
