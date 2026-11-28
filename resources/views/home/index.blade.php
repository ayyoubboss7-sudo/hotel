@extends('layouts.app')
@section('title', 'Grand Hôtel Lumière — Rabat')

@section('content')

<!-- Hero Section -->
<section class="hero">
    <div class="hero-bg">
        <div class="hero-overlay"></div>
        <div class="hero-particles" id="particles"></div>
    </div>
    <div class="hero-content">
        <p class="hero-pre animate-up delay-1">Bienvenue au</p>
        <h1 class="hero-title animate-up delay-2">
            Grand Hôtel<br><em>Lumière</em>
        </h1>
        <div class="hero-ornament animate-up delay-3">— ✦ —</div>
        <p class="hero-sub animate-up delay-4">L'excellence incarnée. Le luxe redéfini.</p>
        <div class="hero-actions animate-up delay-5">
            <a href="{{ route('reservations.create') }}" class="btn-primary">Réserver une Suite</a>
            <a href="{{ route('rooms.index') }}" class="btn-ghost">Découvrir</a>
        </div>
    </div>
    <div class="hero-scroll">
        <span class="scroll-line"></span>
        <span class="scroll-text">Défiler</span>
    </div>
</section>

<!-- Reservation CTA -->
<section class="section-reserve">
    <div class="container">
        <div class="reserve-card">
            <div class="reserve-ornament-tl">✦</div>
            <div class="reserve-ornament-br">✦</div>
            <span class="section-tag">Réservation</span>
            <h2>Commencez votre<br><em>séjour d'exception</em></h2>
            <p>Disponible 24h/24 — Confirmation immédiate — Annulation gratuite</p>
            <form class="quick-reserve-form" action="{{ route('reservations.store') }}" method="POST">
                @csrf
                <div class="form-row">
                    <div class="form-field">
                        <label>Arrivée</label>
                        <input type="date" name="date_debut" required min="{{ date('Y-m-d') }}">
                    </div>
                    <div class="form-field">
                        <label>Départ</label>
                        <input type="date" name="date_fin" required>
                    </div>
                    <div class="form-field">
                        <label>Type de chambre</label>
                        <select name="id_type">
                            <option value="">Toutes les suites</option>
                            @foreach($roomTypes as $type)
                            <option value="{{ $type->id_type }}">{{ $type->libelle }} — {{ number_format($type->prix_base, 0) }} MAD</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn-primary">Vérifier</button>
                </div>
            </form>
        </div>
    </div>
</section>
<!-- Stats Bar -->
<section class="stats-bar">
    <div class="stats-container">
        <div class="stat-item">
            <span class="stat-number">1924</span>
            <span class="stat-label">Fondé en</span>
        </div>
        <div class="stat-divider">✦</div>
        <div class="stat-item">
            <span class="stat-number">5★</span>
            <span class="stat-label">Étoiles</span>
        </div>
        <div class="stat-divider">✦</div>
        <div class="stat-item">
            <span class="stat-number">48</span>
            <span class="stat-label">Suites</span>
        </div>
        <div class="stat-divider">✦</div>
        <div class="stat-item">
            <span class="stat-number">∞</span>
            <span class="stat-label">Souvenirs</span>
        </div>
    </div>
</section>

<!-- Intro Section -->
<section class="section-intro">
    <div class="container">
        <div class="intro-layout">
            <div class="intro-visual">
                <div class="intro-img-frame">
                    <img src="{{ asset('images/room-default.jpg') }}" alt="Lobby" onerror="this.style.background='linear-gradient(135deg,#1a1208,#3d2b0a)'">
                    <div class="img-ornament-tl">✦</div>
                    <div class="img-ornament-br">✦</div>
                </div>
                <div class="intro-img-accent">
                    <img src="{{ asset('images/simple.jpg') }}" alt="Suite" onerror="this.style.background='linear-gradient(135deg,#2a1f0d,#1a1208)'">
                </div>
            </div>
            <div class="intro-text">
                <span class="section-tag">Notre Histoire</span>
                <h2 class="section-title">Un siècle<br><em>d'élégance</em></h2>
                <div class="title-ornament">— ✦ —</div>
                <p>Depuis 1924, le Grand Hôtel Lumière accueille les voyageurs les plus exigeants dans un écrin d'excellence et de raffinement absolu. Chaque détail de notre établissement a été pensé pour transcender vos attentes.</p>
                <p>Niché au cœur de Rabat, notre hôtel conjugue l'architecture mauresque traditionnelle avec le confort contemporain le plus abouti.</p>
                <a href="{{ route('about') }}" class="btn-text-link">En savoir plus <span>→</span></a>
            </div>
        </div>
    </div>
</section>

<!-- Rooms Section -->
<section class="section-rooms">
    <div class="container">
        <div class="section-header centered">
            <span class="section-tag">Hébergement</span>
            <h2 class="section-title">Nos <em>Chambres</em><br>& Suites</h2>
            <div class="title-ornament">— ✦ —</div>
        </div>
        <div class="rooms-grid">
            @foreach($roomTypes as $type)
            <div class="room-card">
                <div class="room-card-img">
                    <img src="{{ $type->image_url ?? asset('images/room-default.jpg') }}" alt="{{ $type->libelle }}" onerror="this.style.background='linear-gradient(160deg,#1e1608,#2d2010)'">
                    <div class="room-card-badge">À partir de <strong>{{ number_format($type->prix_base, 0) }} MAD</strong></div>
                </div>
                <div class="room-card-body">
                    <div class="room-card-meta">
                        <span class="room-capacity">{{ $type->capacite }} pers.</span>
                        <span class="room-divider">·</span>
                        <span class="room-type-label">{{ $type->libelle }}</span>
                    </div>
                    <h3>{{ $type->description ?? $type->libelle }}</h3>
                    <a href="{{ route('rooms.show', $type->id_type) }}" class="room-card-link">Voir la suite <span>→</span></a>
                </div>
            </div>
            @endforeach
        </div>
        <div class="section-cta">
            <a href="{{ route('rooms.index') }}" class="btn-primary">Toutes nos chambres</a>
        </div>
    </div>
</section>

<!-- Experience Section -->
<section class="section-experience">
    <div class="experience-bg"></div>
    <div class="container">
        <div class="section-header centered light">
            <span class="section-tag light">L'Expérience</span>
            <h2 class="section-title light">Au-delà<br>de <em>l'ordinaire</em></h2>
            <div class="title-ornament light">— ✦ —</div>
        </div>
        <div class="experience-grid">
            <div class="exp-card">
                <div class="exp-icon">🍽</div>
                <h3>Restaurant Gastronomique</h3>
                <p>Notre chef étoilé vous convie à un voyage culinaire entre tradition marocaine et haute cuisine française.</p>
                <a href="{{ route('restaurant') }}" class="exp-link">Découvrir →</a>
            </div>
            <div class="exp-card featured">
                <div class="exp-icon">♨</div>
                <h3>Spa & Bien-être</h3>
                <p>Un havre de sérénité de 1 200 m² avec hammam royal, soins signature et piscine chauffée.</p>
                <a href="{{ route('services') }}" class="exp-link">Réserver →</a>
            </div>
            <div class="exp-card">
                <div class="exp-icon">🌙</div>
                <h3>Rooftop Bar</h3>
                <p>Savourez un cocktail au coucher du soleil avec une vue imprenable sur Rabat et l'Atlantique.</p>
                <a href="{{ route('services') }}" class="exp-link">En savoir plus →</a>
            </div>
        </div>
    </div>
</section>



<!-- Testimonials -->
<section class="section-testimonials">
    <div class="container">
        <div class="section-header centered">
            <span class="section-tag">Témoignages</span>
            <h2 class="section-title">Ce que disent<br>nos <em>hôtes</em></h2>
            <div class="title-ornament">— ✦ —</div>
        </div>
        <div class="testimonials-grid">
            <div class="testimonial-card">
                <div class="testimonial-stars">★★★★★</div>
                <p>"Une expérience absolument inoubliable. Le service est d'un raffinement rare, et chaque détail témoigne d'un soin exceptionnel."</p>
                <div class="testimonial-author">
                    <div class="author-avatar">M</div>
                    <div><strong>Mohammed A.</strong><br><span>Suite Panoramique</span></div>
                </div>
            </div>
            <div class="testimonial-card featured">
                <div class="testimonial-stars">★★★★★</div>
                <p>"Le meilleur hôtel du Maroc sans aucun doute. La vue depuis la suite Penthouse sur Rabat est tout simplement magique."</p>
                <div class="testimonial-author">
                    <div class="author-avatar">S</div>
                    <div><strong>Sophie L.</strong><br><span>Penthouse Suite</span></div>
                </div>
            </div>
            <div class="testimonial-card">
                <div class="testimonial-stars">★★★★★</div>
                <p>"Le restaurant gastronomique m'a transporté. Une cuisine d'excellence qui célèbre la richesse des saveurs marocaines."</p>
                <div class="testimonial-author">
                    <div class="author-avatar">K</div>
                    <div><strong>Karim B.</strong><br><span>Séjour affaires</span></div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
