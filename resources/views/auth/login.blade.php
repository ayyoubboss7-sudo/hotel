@extends('layouts.app')
@section('title', 'Connexion — Grand Hôtel Lumière')

@section('content')
<section class="auth-section">
    <div class="auth-bg"></div>
    <div class="auth-container">
        <div class="auth-ornament-tl">✦</div>
        <div class="auth-ornament-br">✦</div>
        <div class="auth-header">
            <span class="logo-ornament">✦</span>
            <h1>Grand Hôtel<br><em>Lumière</em></h1>
            <span class="logo-ornament">✦</span>
        </div>
        <h2>Bienvenue</h2>
        <p class="auth-sub">Connectez-vous à votre espace personnel</p>

        @if($errors->any())
        <div class="alert alert-error">
            @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
        </div>
        @endif

        <form action="{{ route('login') }}" method="POST" class="auth-form">
            @csrf
            <div class="form-group">
                <label for="nom_utilisateur">Nom d'utilisateur</label>
                <input type="text" id="nom_utilisateur" name="nom_utilisateur" value="{{ old('nom_utilisateur') }}" required autofocus placeholder="Votre identifiant">
            </div>
            <div class="form-group">
                <label for="mot_de_passe">Mot de passe</label>
                <input type="password" id="mot_de_passe" name="mot_de_passe" required placeholder="••••••••">
            </div>
            <div class="form-check">
                <label><input type="checkbox" name="remember"> Se souvenir de moi</label>
            </div>
            <button type="submit" class="btn-primary btn-full">Se connecter</button>
        </form>
        <p class="auth-footer">Pas encore de compte ? <a href="{{ route('register') }}">Créer un compte</a></p>
    </div>
</section>
@endsection
