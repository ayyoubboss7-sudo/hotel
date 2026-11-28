@extends('layouts.admin')
@section('title', isset($chambre) ? 'Modifier chambre' : 'Nouvelle chambre')

@section('content')
<div class="admin-page-header">
    <div>
        <span class="admin-breadcrumb"><a href="{{ route('admin.chambres.index') }}">Chambres</a> / {{ isset($chambre) ? 'Modifier' : 'Nouvelle' }}</span>
        <h1>{{ isset($chambre) ? "Chambre <em>{$chambre->numero}</em>" : 'Nouvelle <em>Chambre</em>' }}</h1>
    </div>
    <a href="{{ route('admin.chambres.index') }}" class="btn-ghost-sm">← Retour</a>
</div>

<div class="admin-form-card">
    <form action="{{ isset($chambre) ? route('admin.chambres.update', $chambre->id_chambre) : route('admin.chambres.store') }}" method="POST">
        @csrf
        @if(isset($chambre)) @method('PUT') @endif

        <div class="form-grid-2">
            <div class="form-group">
                <label for="numero">Numéro de chambre</label>
                <input type="text" id="numero" name="numero" value="{{ old('numero', $chambre->numero ?? '') }}" required placeholder="ex: 101">
            </div>
            <div class="form-group">
                <label for="etage">Étage</label>
                <input type="number" id="etage" name="etage" value="{{ old('etage', $chambre->etage ?? '') }}" required min="0" max="99" placeholder="0">
            </div>
        </div>

        <div class="form-grid-2">
            <div class="form-group">
                <label for="id_type">Type de chambre</label>
                <select id="id_type" name="id_type" required>
                    <option value="">Sélectionner un type</option>
                    @foreach($types as $type)
                    <option value="{{ $type->id_type }}"
                        {{ old('id_type', $chambre->id_type ?? '') == $type->id_type ? 'selected' : '' }}>
                        {{ $type->libelle }} — {{ number_format($type->prix_base, 0) }} MAD base
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="prix">Prix personnalisé (MAD/nuit) <span style="color:var(--text-muted);font-size:0.7em">optionnel</span></label>
                <input type="number" id="prix" name="prix" value="{{ old('prix', $chambre->prix ?? '') }}" step="0.01" min="0" placeholder="Laisser vide = prix du type">
            </div>
        </div>

        <div class="form-group">
            <label for="statut">Statut</label>
            <select id="statut" name="statut" required>
                @foreach(['libre', 'occupée', 'en nettoyage', 'maintenance'] as $s)
                <option value="{{ $s }}" {{ old('statut', $chambre->statut ?? 'libre') === $s ? 'selected' : '' }}>
                    {{ ucfirst($s) }}
                </option>
                @endforeach
            </select>
        </div>

        <div class="admin-form-divider"></div>

        <div class="form-group">
            <label>Équipements</label>
            <div class="extras-grid" style="margin-top:0.5rem">
                @foreach($equipements as $eq)
                <label class="extra-toggle">
                    <input type="checkbox" name="equipements[]" value="{{ $eq->id_equipement }}"
                        {{ in_array($eq->id_equipement, old('equipements', isset($chambre) ? $chambre->equipements->pluck('id_equipement')->toArray() : [])) ? 'checked' : '' }}>
                    <div class="extra-card">
                        <span class="extra-name">{{ $eq->libelle }}</span>
                    </div>
                </label>
                @endforeach
            </div>
        </div>

        <div class="admin-form-divider"></div>

        <div style="display:flex;gap:1rem;justify-content:flex-end">
            <a href="{{ route('admin.chambres.index') }}" class="btn-ghost-sm">Annuler</a>
            <button type="submit" class="btn-primary">
                {{ isset($chambre) ? 'Mettre à jour' : 'Créer la chambre' }}
            </button>
        </div>
    </form>
</div>
@endsection
