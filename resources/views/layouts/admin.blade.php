<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin — Grand Hôtel Lumière')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=Jost:wght@200;300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="admin-body">
<div class="grain-overlay"></div>

<!-- Admin Sidebar -->
<aside class="admin-sidebar" id="adminSidebar">
    <div class="admin-logo">
        <span class="logo-ornament">✦</span>
        <div>
            <span class="admin-logo-text">Grand Hôtel</span>
            <span class="admin-logo-sub">Administration</span>
        </div>
    </div>

    <nav class="admin-nav">
        <div class="admin-nav-group">
            <span class="admin-nav-label">Principal</span>
            <a href="{{ route('admin.dashboard') }}" class="admin-nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span class="nav-icon">⬡</span> Tableau de bord
            </a>
        </div>

        <div class="admin-nav-group">
            <span class="admin-nav-label">Hébergement</span>
            <a href="{{ route('admin.chambres.index') }}" class="admin-nav-item {{ request()->routeIs('admin.chambres.*') ? 'active' : '' }}">
                <span class="nav-icon">🛏</span> Chambres
            </a>
            <a href="{{ route('admin.reservations.index') }}" class="admin-nav-item {{ request()->routeIs('admin.reservations.*') ? 'active' : '' }}">
                <span class="nav-icon">📋</span> Réservations
            </a>
        </div>

        <div class="admin-nav-group">
            <span class="admin-nav-label">Clients</span>
            <a href="{{ route('admin.clients.index') }}" class="admin-nav-item {{ request()->routeIs('admin.clients.*') ? 'active' : '' }}">
                <span class="nav-icon">👥</span> Clients
            </a>
            <a href="{{ route('admin.employes.index') }}" class="admin-nav-item {{ request()->routeIs('admin.employes.*') ? 'active' : '' }}">
                <span class="nav-icon">👤</span> Employés
            </a>
        </div>

        <div class="admin-nav-group">
            <span class="admin-nav-label">Restauration</span>
            <a href="#" class="admin-nav-item">
                <span class="nav-icon">🍽</span> Menu Restaurant
            </a>
            <a href="#" class="admin-nav-item">
                <span class="nav-icon">☕</span> Café & Bar
            </a>
            <a href="#" class="admin-nav-item">
                <span class="nav-icon">📦</span> Commandes
            </a>
        </div>

        <div class="admin-nav-group">
            <span class="admin-nav-label">Finance</span>
            <a href="#" class="admin-nav-item">
                <span class="nav-icon">🧾</span> Factures
            </a>
            <a href="#" class="admin-nav-item">
                <span class="nav-icon">📊</span> Rapports
            </a>
        </div>
    </nav>

    <div class="admin-sidebar-footer">
        <div class="admin-user-info">
            <div class="admin-user-avatar">{{ strtoupper(substr(auth()->user()->nom_utilisateur, 0, 1)) }}</div>
            <div>
                <span class="admin-user-name">{{ auth()->user()->nom_utilisateur }}</span>
                <span class="admin-user-role">{{ ucfirst(auth()->user()->role) }}</span>
            </div>
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="admin-logout-btn" title="Déconnexion">⏻</button>
        </form>
    </div>
</aside>

<!-- Main Content -->
<div class="admin-main">
    <header class="admin-topbar">
        <button class="sidebar-toggle" id="sidebarToggle">☰</button>
        <div class="topbar-right">
            @if(session('success'))
            <div class="topbar-alert success">{{ session('success') }}</div>
            @endif
            <a href="{{ route('home') }}" class="topbar-link" target="_blank">Voir le site →</a>
        </div>
    </header>

    <div class="admin-content">
        @if($errors->any())
        <div class="alert alert-error" style="margin-bottom:1.5rem">
            @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
        </div>
        @endif
        @yield('content')
    </div>
</div>

<script src="{{ asset('js/app.js') }}"></script>
<script>
document.getElementById('sidebarToggle')?.addEventListener('click', () => {
    document.getElementById('adminSidebar')?.classList.toggle('collapsed');
    document.querySelector('.admin-main')?.classList.toggle('expanded');
});
</script>
</body>
</html>
