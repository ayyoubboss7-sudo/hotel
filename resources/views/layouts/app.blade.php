<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Grand Hôtel Lumière')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=Jost:wght@200;300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>
<body>

<!-- Grain overlay -->
<div class="grain-overlay"></div>

<!-- Navigation -->
<nav class="navbar" id="navbar">
    <div class="nav-container">
        <a href="{{ route('home') }}" class="nav-logo">
            <span class="logo-ornament">✦</span>
            <span class="logo-text">Grand Hôtel<br><em>Lumière</em></span>
            <span class="logo-ornament">✦</span>
        </a>
        <ul class="nav-links">
            <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Accueil</a></li>
            <li><a href="{{ route('rooms.index') }}" class="{{ request()->routeIs('rooms.*') ? 'active' : '' }}">Chambres</a></li>
            <li><a href="{{ route('restaurant') }}" class="{{ request()->routeIs('restaurant') ? 'active' : '' }}">Restaurant</a></li>
            <li><a href="{{ route('services') }}" class="{{ request()->routeIs('services') ? 'active' : '' }}">Services</a></li>
            <li><a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a></li>
        </ul>
        <div class="nav-actions">
            @auth
                <a href="{{ route('dashboard') }}" class="btn-nav">Mon Espace</a>
            @else
                <a href="{{ route('login') }}" class="btn-nav-ghost">Connexion</a>
                <a href="{{ route('reservations.create') }}" class="btn-nav">Réserver</a>
            @endauth
        </div>
        <button class="nav-toggle" id="navToggle">
            <span></span><span></span><span></span>
        </button>
    </div>
</nav>

<!-- Mobile Menu -->
<div class="mobile-menu" id="mobileMenu">
    <ul>
        <li><a href="{{ route('home') }}">Accueil</a></li>
        <li><a href="{{ route('rooms.index') }}">Chambres</a></li>
        <li><a href="{{ route('restaurant') }}">Restaurant</a></li>
        <li><a href="{{ route('services') }}">Services</a></li>
        <li><a href="{{ route('contact') }}">Contact</a></li>
        <li><a href="{{ route('reservations.create') }}" class="mobile-cta">Réserver</a></li>
    </ul>
</div>

<!-- Page Content -->
@yield('content')

<!-- Footer -->
<footer class="footer">
    <div class="footer-top">
        <div class="footer-brand">
            <div class="footer-logo">
                <span class="logo-ornament">✦</span>
                <span>Grand Hôtel Lumière</span>
                <span class="logo-ornament">✦</span>
            </div>
            <p class="footer-tagline">L'art de l'hospitalité depuis 1924</p>
        </div>
        <div class="footer-divider-ornament">
            <span>— ✦ —</span>
        </div>
        <div class="footer-grid">
            <div class="footer-col">
                <h4>Navigation</h4>
                <ul>
                    <li><a href="{{ route('rooms.index') }}">Nos Chambres</a></li>
                    <li><a href="{{ route('restaurant') }}">Restaurant</a></li>
                    <li><a href="{{ route('services') }}">Services & Spa</a></li>
                    <li><a href="{{ route('reservations.create') }}">Réservation</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Contact</h4>
                <ul>
                    <li>Avenue Mohammed V, Rabat</li>
                    <li>+212 537 000 000</li>
                    <li>contact@hotel-lumiere.ma</li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Horaires</h4>
                <ul>
                    <li>Réception 24h/24</li>
                    <li>Restaurant: 7h – 23h</li>
                    <li>Spa: 9h – 21h</li>
                </ul>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <p>© {{ date('Y') }} Grand Hôtel Lumière. Tous droits réservés.</p>
    </div>
</footer>

<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')
</body>
</html>
