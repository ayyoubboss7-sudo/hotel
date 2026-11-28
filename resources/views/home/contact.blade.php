@extends('layouts.app')
@section('title', 'Contact — Grand Hôtel Lumière')

@section('content')

<!-- Page Hero -->
<section class="page-hero">
    <div class="page-hero-bg" style="background: linear-gradient(160deg, #0d0a04 0%, #1e1608 50%, #2a1f0d 100%);"></div>
    <div class="page-hero-content">
        <span class="section-tag light">Contactez-nous</span>
        <h1 class="page-hero-title">Nous <em>Contacter</em></h1>
        <div class="title-ornament light">— ✦ —</div>
        <p class="page-hero-sub">Notre équipe est à votre disposition 24h/24</p>
    </div>
</section>

<!-- Contact Section -->
<section style="padding: 100px 0; background:linear-gradient(160deg, #0d0a04 0%, #1e1608 50%, #2a1f0d 100%);;">
    <div class="container">
        <div class="intro-layout">

            <!-- Infos -->
            <div class="intro-text">
                <span class="section-tag">Informations</span>
                <h2 class="section-title">Où nous<br><em>trouver</em></h2>
                <div class="title-ornament">— ✦ —</div>

                <div style="display: flex; flex-direction: column; gap: 28px; margin-top: 32px;">
                    <div style="display: flex; gap: 16px; align-items: flex-start;">
                        <span style="font-size: 1.5rem;">📍</span>
                        <div>
                            <strong style="display: block; margin-bottom: 4px; font-family: 'Cormorant Garamond', serif; font-size: 1.1rem;">Adresse</strong>
                            <span style="color: #6b5c3e;">Avenue Mohammed V, Rabat 10000, Maroc</span>
                        </div>
                    </div>
                    <div style="display: flex; gap: 16px; align-items: flex-start;">
                        <span style="font-size: 1.5rem;">📞</span>
                        <div>
                            <strong style="display: block; margin-bottom: 4px; font-family: 'Cormorant Garamond', serif; font-size: 1.1rem;">Téléphone</strong>
                            <span style="color: #6b5c3e;">+212 537 000 000</span>
                        </div>
                    </div>
                    <div style="display: flex; gap: 16px; align-items: flex-start;">
                        <span style="font-size: 1.5rem;">✉️</span>
                        <div>
                            <strong style="display: block; margin-bottom: 4px; font-family: 'Cormorant Garamond', serif; font-size: 1.1rem;">Email</strong>
                            <span style="color: #6b5c3e;">contact@hotel-lumiere.ma</span>
                        </div>
                    </div>
                    <div style="display: flex; gap: 16px; align-items: flex-start;">
                        <span style="font-size: 1.5rem;">🕐</span>
                        <div>
                            <strong style="display: block; margin-bottom: 4px; font-family: 'Cormorant Garamond', serif; font-size: 1.1rem;">Réception</strong>
                            <span style="color: #6b5c3e;">Ouverte 24h/24, 7j/7</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Formulaire -->
            <div class="intro-visual" style="display: flex; align-items: flex-start;">
                <div style="background: #2e2616ff; padding: 48px; border-radius: 4px; box-shadow: 0 8px 40px rgba(0,0,0,0.08); width: 100%; border-top: 3px solid #b8924a;">
                    <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 1.8rem; margin-bottom: 8px;">Envoyer un message</h3>
                    <div class="title-ornament" style="margin-bottom: 32px;">— ✦ —</div>

                    <div style="display: flex; flex-direction: column; gap: 20px;">
                        <div class="form-field">
                            <label style="display: block; margin-bottom: 8px; font-size: 0.75rem; letter-spacing: 0.1em; text-transform: uppercase; color: #6b5c3e;">Nom complet</label>
                            <input type="text" placeholder="Votre nom" style="width: 100%; padding: 14px 16px; border: 1px solid #e8e0d0; border-radius: 2px; font-family: 'Jost', sans-serif; font-size: 0.95rem; outline: none; box-sizing: border-box;">
                        </div>
                        <div class="form-field">
                            <label style="display: block; margin-bottom: 8px; font-size: 0.75rem; letter-spacing: 0.1em; text-transform: uppercase; color: #6b5c3e;">Email</label>
                            <input type="email" placeholder="votre@email.com" style="width: 100%; padding: 14px 16px; border: 1px solid #e8e0d0; border-radius: 2px; font-family: 'Jost', sans-serif; font-size: 0.95rem; outline: none; box-sizing: border-box;">
                        </div>
                        <div class="form-field">
                            <label style="display: block; margin-bottom: 8px; font-size: 0.75rem; letter-spacing: 0.1em; text-transform: uppercase; color: #6b5c3e;">Sujet</label>
                            <select style="width: 100%; padding: 14px 16px; border: 1px solid #e8e0d0; border-radius: 2px; font-family: 'Jost', sans-serif; font-size: 0.95rem; outline: none; background: white; box-sizing: border-box;">
                                <option>Réservation</option>
                                <option>Événement privé</option>
                                <option>Services Spa</option>
                                <option>Autre demande</option>
                            </select>
                        </div>
                        <div class="form-field">
                            <label style="display: block; margin-bottom: 8px; font-size: 0.75rem; letter-spacing: 0.1em; text-transform: uppercase; color: #6b5c3e;">Message</label>
                            <textarea rows="5" placeholder="Votre message..." style="width: 100%; padding: 14px 16px; border: 1px solid #e8e0d0; border-radius: 2px; font-family: 'Jost', sans-serif; font-size: 0.95rem; outline: none; resize: vertical; box-sizing: border-box;"></textarea>
                        </div>
                        <button class="btn-primary" style="width: 100%; border: none; cursor: pointer; font-size: 0.85rem;">Envoyer le message</button>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection
