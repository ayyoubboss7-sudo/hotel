@extends('layouts.admin')
@section('title', 'Modifier client — ' . $client->prenom . ' ' . $client->nom)

@section('content')
<div class="admin-page-header">
    <div>
        <span class="admin-breadcrumb">
            <a href="{{ route('admin.clients.index') }}">Clients</a> /
            <a href="{{ route('admin.clients.show', $client->id_client) }}">{{ $client->prenom }} {{ $client->nom }}</a> /
            Modifier
        </span>
        <h1>Modifier <em>Client</em></h1>
    </div>
    <a href="{{ route('admin.clients.show', $client->id_client) }}" class="btn-ghost-sm">← Retour</a>
</div>

<div class="admin-form-card">
    @if($errors->any())
    <div class="alert alert-error" style="margin-bottom:1.5rem;">
        @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
    </div>
    @endif

    <form action="{{ route('admin.clients.update', $client->id_client) }}" method="POST">
        @csrf @method('PUT')

        <div class="form-grid-2">
            <div class="form-group">
                <label>Prénom</label>
                <input type="text" name="prenom" value="{{ old('prenom', $client->prenom) }}" required>
            </div>
            <div class="form-group">
                <label>Nom</label>
                <input type="text" name="nom" value="{{ old('nom', $client->nom) }}" required>
            </div>
        </div>
        <div class="form-grid-2">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email', $client->email) }}" required>
            </div>
            <div class="form-group">
                <label>Téléphone</label>
                <input type="text" name="telephone" value="{{ old('telephone', $client->telephone) }}" placeholder="+212 6xx xxx xxx">
            </div>
        </div>
        <div class="form-grid-2">
            <div class="form-group">
                <label>CIN</label>
                <input type="text" name="cin" value="{{ old('cin', $client->cin) }}" placeholder="ex: AB123456">
            </div>
            <div class="form-group">
                <label>Points fidélité</label>
                <input type="number" name="points_fidelite" value="{{ old('points_fidelite', $client->points_fidelite ?? 0) }}" min="0">
            </div>
        </div>
        <div class="form-group">
            <label>Adresse</label>
            <input type="text" name="adresse" value="{{ old('adresse', $client->adresse) }}" placeholder="Adresse complète">
        </div>
        <div class="form-group">
            <label>Préférences</label>
            <textarea name="preferences" rows="3" placeholder="Préférences du client...">{{ old('preferences', $client->preferences) }}</textarea>
        </div>

        <div class="admin-form-divider"></div>
        <div style="display:flex;gap:1rem;justify-content:flex-end;">
            <a href="{{ route('admin.clients.show', $client->id_client) }}" class="btn-ghost-sm">Annuler</a>
            <button type="submit" class="btn-primary">Enregistrer les modifications</button>
        </div>
    </form>
</div>
@endsection
