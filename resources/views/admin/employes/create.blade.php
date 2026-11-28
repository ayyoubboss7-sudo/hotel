@extends('layouts.admin')
@section('title', 'Nouvel employé — Administration')

@section('content')
<div class="admin-page-header">
    <div>
        <span class="admin-breadcrumb"><a href="{{ route('admin.employes.index') }}">Employés</a> / Nouveau</span>
        <h1>Nouvel <em>Employé</em></h1>
    </div>
    <a href="{{ route('admin.employes.index') }}" class="btn-ghost-sm">← Retour</a>
</div>

<div class="admin-form-card">
    @if($errors->any())
    <div class="alert alert-error" style="margin-bottom:1.5rem;">
        @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
    </div>
    @endif

    <form action="{{ route('admin.employes.store') }}" method="POST">
        @csrf

        <h3 style="font-family:var(--font-serif);font-size:1.2rem;margin-bottom:1.5rem;color:var(--gold);">
            ✦ Informations personnelles
        </h3>

        <div class="form-grid-2">
            <div class="form-group">
                <label>Prénom</label>
                <input type="text" name="prenom" value="{{ old('prenom') }}" required placeholder="ex: Youssef">
            </div>
            <div class="form-group">
                <label>Nom</label>
                <input type="text" name="nom" value="{{ old('nom') }}" required placeholder="ex: Benali">
            </div>
        </div>

        <div class="form-grid-2">
            <div class="form-group">
                <label>Poste</label>
                <select name="poste" required>
                    <option value="">Sélectionner un poste</option>
                    @foreach(['manager','receptionniste','gouvernante','chef de cuisine','serveur','agent de sécurité','technicien'] as $p)
                    <option value="{{ $p }}" {{ old('poste') === $p ? 'selected' : '' }}>{{ ucfirst($p) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Date d'embauche</label>
                <input type="date" name="date_embauche" value="{{ old('date_embauche') }}">
            </div>
        </div>

        <div class="form-grid-2">
            <div class="form-group">
                <label>Email professionnel</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="prenom.nom@hotel-lumiere.ma">
            </div>
            <div class="form-group">
                <label>Téléphone</label>
                <input type="text" name="telephone" value="{{ old('telephone') }}" placeholder="+212 6xx xxx xxx">
            </div>
        </div>

        <div class="admin-form-divider"></div>

        <h3 style="font-family:var(--font-serif);font-size:1.2rem;margin-bottom:1.5rem;color:var(--gold);">
            ✦ Compte d'accès
        </h3>

        <div class="form-grid-2">
            <div class="form-group">
                <label>Nom d'utilisateur</label>
                <input type="text" name="nom_utilisateur" value="{{ old('nom_utilisateur') }}" required placeholder="ex: ybenali">
            </div>
            <div class="form-group">
                <label>Mot de passe</label>
                <input type="password" name="mot_de_passe" required placeholder="Minimum 6 caractères">
            </div>
        </div>

        <p style="font-size:0.78rem;color:var(--text-muted);margin-top:-0.5rem;margin-bottom:1.5rem;">
            ⚠ Le rôle est défini automatiquement selon le poste (manager → admin, autres → réceptionniste)
        </p>

        <div class="admin-form-divider"></div>

        <div style="display:flex;gap:1rem;justify-content:flex-end;">
            <a href="{{ route('admin.employes.index') }}" class="btn-ghost-sm">Annuler</a>
            <button type="submit" class="btn-primary">Créer l'employé</button>
        </div>
    </form>
</div>
@endsection
