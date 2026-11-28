@extends('layouts.app')
@section('title', 'Créer un compte — Grand Hôtel Lumière')

@section('content')
<section class="auth-section">
    <div class="auth-bg"></div>
    <div class="auth-container" style="max-width:520px">
        <div class="auth-ornament-tl">✦</div>
        <div class="auth-ornament-br">✦</div>
        <div class="auth-header">
            <span class="logo-ornament">✦</span>
            <h1>Grand Hôtel<br><em>Lumière</em></h1>
            <span class="logo-ornament">✦</span>
        </div>
        <h2>Créer un compte</h2>
        <p class="auth-sub">Rejoignez notre programme de fidélité exclusif</p>

        @if($errors->any())
        <div class="alert alert-error">
            @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
        </div>
        @endif

        <form action="{{ route('register') }}" method="POST" class="auth-form">
            @csrf
            <div class="form-grid-2">
                <div class="form-group">
                    <label for="nom">Nom</label>
                    <input type="text" id="nom" name="nom" value="{{ old('nom') }}" required placeholder="Nom">
                </div>
                <div class="form-group">
                    <label for="prenom">Prénom</label>
                    <input type="text" id="prenom" name="prenom" value="{{ old('prenom') }}" required placeholder="Prénom">
                </div>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="email@exemple.com">
            </div>
            <div class="form-group">
                <label for="telephone">Téléphone</label>
                <input type="tel" id="telephone" name="telephone" value="{{ old('telephone') }}" placeholder="+212 600 000 000">
            </div>
            <div class="form-group">
                <label for="nom_utilisateur">Nom d'utilisateur</label>
                <input type="text" id="nom_utilisateur" name="nom_utilisateur" value="{{ old('nom_utilisateur') }}" required placeholder="Identifiant unique">
            </div>
            <div class="form-grid-2">
                <div class="form-group">
                    <label for="mot_de_passe">Mot de passe</label>
                    <input type="password" id="mot_de_passe" name="mot_de_passe" required placeholder="Min. 6 caractères">
                </div>
                <div class="form-group">
                    <label for="mot_de_passe_confirmation">Confirmer</label>
                    <input type="password" id="mot_de_passe_confirmation" name="mot_de_passe_confirmation" required placeholder="Répéter">
                </div>
            </div>
            <button type="submit" class="btn-primary btn-full" style="margin-top:0.5rem">Créer mon compte</button>
        </form>
        <p class="auth-footer">Déjà un compte ? <a href="{{ route('login') }}">Se connecter</a></p>
    </div>
</section>
@endsection
