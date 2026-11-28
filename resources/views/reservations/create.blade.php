@extends('layouts.app')
@section('title', 'Réservation — Grand Hôtel Lumière')

@section('content')

<section class="page-hero page-hero-reserve">
    <div class="page-hero-overlay"></div>
    <div class="page-hero-content">
        <span class="section-tag light">Séjour d'exception</span>
        <h1 class="page-hero-title">Votre<br><em>Réservation</em></h1>
        <div class="title-ornament light">— ✦ —</div>
    </div>
</section>

<section class="section-reservation">
    <div class="container">
        <div class="reservation-layout">

            <!-- Form -->
            <div class="reservation-form-wrap">
                <div class="form-card">
                    <h2>Détails du séjour</h2>
                    <div class="form-ornament">— ✦ —</div>

                    @if($errors->any())
                    <div class="alert alert-error">
                        @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                        @endforeach
                    </div>
                    @endif

                    <form action="{{ route('reservations.store') }}" method="POST" class="reservation-form">
                        @csrf

                        <div class="form-section">
                            <h3>Vos coordonnées</h3>
                            <div class="form-grid-2">
                                <div class="form-group">
                                    <label for="nom">Nom</label>
                                    <input type="text" id="nom" name="nom" value="{{ old('nom', auth()->user()?->client?->nom) }}" required placeholder="Votre nom">
                                </div>
                                <div class="form-group">
                                    <label for="prenom">Prénom</label>
                                    <input type="text" id="prenom" name="prenom" value="{{ old('prenom', auth()->user()?->client?->prenom) }}" required placeholder="Votre prénom">
                                </div>
                            </div>
                            <div class="form-grid-2">
                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input type="email" id="email" name="email" value="{{ old('email', auth()->user()?->client?->email) }}" required placeholder="email@exemple.com">
                                </div>
                                <div class="form-group">
                                    <label for="telephone">Téléphone</label>
                                    <input type="tel" id="telephone" name="telephone" value="{{ old('telephone', auth()->user()?->client?->telephone) }}" placeholder="+212 600 000 000">
                                </div>
                            </div>
                        </div>

                        <div class="form-section">
                            <h3>Votre séjour</h3>
                            <div class="form-grid-2">
                                <div class="form-group">
                                    <label for="date_debut">Date d'arrivée</label>
                                    <input type="date" id="date_debut" name="date_debut" value="{{ old('date_debut', request('date_debut')) }}" required min="{{ date('Y-m-d') }}">
                                </div>
                                <div class="form-group">
                                    <label for="date_fin">Date de départ</label>
                                    <input type="date" id="date_fin" name="date_fin" value="{{ old('date_fin', request('date_fin')) }}" required>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="id_chambre">Suite choisie</label>
                                <select id="id_chambre" name="id_chambre" required>
                                    <option value="">Sélectionnez votre suite</option>
                                    @foreach($chambers as $chambre)
                                    <option value="{{ $chambre->id_chambre }}"
                                        {{ old('id_chambre', request('id_chambre')) == $chambre->id_chambre ? 'selected' : '' }}
                                        data-price="{{ $chambre->prix ?? $chambre->type->prix_base }}">
                                        {{ $chambre->type->libelle }} — Ch. {{ $chambre->numero }} ({{ number_format($chambre->prix ?? $chambre->type->prix_base, 0) }} MAD/nuit)
                                    </option>
                                    @endforeach
                                </select>
                                <div id="availability-msg" style="display:none;margin-top:0.5rem;font-size:0.82rem;padding:0.5rem 0.8rem;border-radius:2px;"></div>
                            </div>
                            <div class="form-group">
                                <label for="mode_paiement">Mode de paiement</label>
                                <select id="mode_paiement" name="mode_paiement" required>
                                    <option value="">Choisir le mode de paiement</option>
                                    <option value="carte">Carte bancaire</option>
                                    <option value="virement">Virement bancaire</option>
                                    <option value="especes">Espèces à l'arrivée</option>
                                    <option value="cheque">Chèque</option>
                                </select>

                                <!-- Carte bancaire -->
                                <div id="card-fields" class="payment-extra" style="display:none;">
                                    <div class="payment-notice">
                                        <span class="payment-icon">💳</span>
                                        <div>
                                            <p class="payment-notice-title">Paiement par carte bancaire</p>
                                            <p class="payment-notice-sub">Votre carte sera débitée à l'arrivée à la réception. Aucune information bancaire n'est requise maintenant.</p>
                                        </div>
                                    </div>
                                    <div class="form-grid-2">
                                        <div class="form-group">
                                            <label>Nom sur la carte</label>
                                            <input type="text" name="carte_nom" placeholder="ex: YOUSSEF MOUHIB" style="text-transform:uppercase;">
                                        </div>
                                        <div class="form-group">
                                            <label>Type de carte</label>
                                            <select name="carte_type">
                                                <option value="">Sélectionner</option>
                                                <option value="visa">Visa</option>
                                                <option value="mastercard">Mastercard</option>
                                                <option value="cmi">CMI</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Virement bancaire -->
                                <div id="virement-fields" class="payment-extra" style="display:none;">
                                    <div class="payment-notice">
                                        <span class="payment-icon">🏦</span>
                                        <div>
                                            <p class="payment-notice-title">Coordonnées bancaires de l'hôtel</p>
                                            <p class="payment-notice-sub">Effectuez le virement avant votre arrivée et conservez le reçu.</p>
                                        </div>
                                    </div>
                                    <div class="rib-card">
                                        <div class="rib-row">
                                            <span class="rib-label">Banque</span>
                                            <span class="rib-value">Attijariwafa Bank</span>
                                        </div>
                                        <div class="rib-row">
                                            <span class="rib-label">Titulaire</span>
                                            <span class="rib-value">Grand Hôtel Lumière SARL</span>
                                        </div>
                                        <div class="rib-row">
                                            <span class="rib-label">RIB</span>
                                            <span class="rib-value rib-number" id="ribNumber">007 780 0012345678901234 56</span>
                                            <button type="button" class="rib-copy" onclick="copyRIB()">Copier</button>
                                        </div>
                                        <div class="rib-row">
                                            <span class="rib-label">IBAN</span>
                                            <span class="rib-value rib-number">MA64 0077 8000 1234 5678 9012 3456</span>
                                        </div>
                                        <div class="rib-row">
                                            <span class="rib-label">Référence</span>
                                            <span class="rib-value" style="color:#b8924a;">RES-{{ date('Ymd') }}-XXXX</span>
                                        </div>
                                    </div>
                                    <div class="form-group" style="margin-top:1.2rem;">
                                        <label>Votre nom complet (titulaire du compte)</label>
                                        <input type="text" name="virement_nom" placeholder="ex: Youssef Mouhib">
                                    </div>
                                    <div class="form-group">
                                        <label>Votre RIB / IBAN</label>
                                        <input type="text" name="virement_rib" placeholder="ex: MA64 XXXX XXXX XXXX XXXX XXXX XXXX">
                                    </div>
                                </div>

                                <!-- Espèces -->
                                <div id="especes-fields" class="payment-extra" style="display:none;">
                                    <div class="payment-notice">
                                        <span class="payment-icon">💵</span>
                                        <div>
                                            <p class="payment-notice-title">Règlement en espèces à l'arrivée</p>
                                            <p class="payment-notice-sub">Le montant total sera à régler en dirhams marocains (MAD) à la réception lors de votre check-in.</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Chèque -->
                                <div id="cheque-fields" class="payment-extra" style="display:none;">
                                    <div class="payment-notice">
                                        <span class="payment-icon">📝</span>
                                        <div>
                                            <p class="payment-notice-title">Paiement par chèque</p>
                                            <p class="payment-notice-sub">Libellé à l'ordre de : <strong>Grand Hôtel Lumière SARL</strong></p>
                                        </div>
                                    </div>
                                    <div class="form-group" style="margin-top:1.2rem;">
                                        <label>Numéro du chèque</label>
                                        <input type="text" name="cheque_numero" placeholder="ex: 1234567">
                                    </div>
                                    <div class="form-group">
                                        <label>Banque émettrice</label>
                                        <input type="text" name="cheque_banque" placeholder="ex: CIH Bank">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-section">
                            <h3>Services supplémentaires</h3>
                            <div class="extras-grid">
                                @foreach($services as $service)
                                <label class="extra-toggle" data-price="{{ $service->prix }}">
                                    <input type="checkbox" name="services[]" value="{{ $service->id_service }}">
                                    <div class="extra-card">
                                        <span class="extra-name">{{ $service->libelle }}</span>
                                        <span class="extra-price">{{ number_format($service->prix, 0) }} MAD</span>
                                    </div>
                                </label>
                                @endforeach
                            </div>
                        </div>

                        <button type="submit" class="btn-primary btn-full">
                            Confirmer la réservation ✦
                        </button>
                    </form>
                </div>
            </div>

            <!-- Summary Sidebar -->
            <div class="reservation-sidebar">
                <div class="summary-card" id="reservationSummary">
                    <h3>Récapitulatif</h3>
                    <div class="summary-ornament">— ✦ —</div>
                    <div class="summary-row">
                        <span>Suite</span>
                        <span id="summaryRoom">—</span>
                    </div>
                    <div class="summary-row">
                        <span>Arrivée</span>
                        <span id="summaryArrival">—</span>
                    </div>
                    <div class="summary-row">
                        <span>Départ</span>
                        <span id="summaryDeparture">—</span>
                    </div>
                    <div class="summary-row">
                        <span>Nuits</span>
                        <span id="summaryNights">—</span>
                    </div>
                    <div class="summary-row" id="summarySaisonRow" style="display:none;">
                        <span>Saison</span>
                        <span id="summarySaisonVal">—</span>
                    </div>
                    <div class="summary-row" id="summaryExtrasRow" style="display:none;">
                        <span>Services</span>
                        <span id="summaryExtrasLine">—</span>
                    </div>
                    <div class="summary-divider"></div>
                    <div class="summary-row summary-total">
                        <span>Total estimé</span>
                        <span id="summaryTotal">—</span>
                    </div>
                    <p class="summary-note">✓ Confirmation immédiate par email<br>✓ Annulation gratuite sous 48h<br>✓ Petit-déjeuner inclus</p>
                </div>

                <div class="sidebar-info">
                    <h4>Besoin d'aide ?</h4>
                    <p>Notre équipe de conciergerie est disponible 24h/24.</p>
                    <a href="tel:+212537000000" class="btn-ghost-sm btn-full-sm">+212 537 000 000</a>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection

@push('styles')
<style>
.payment-extra { margin-top: 1.2rem; }
.payment-notice {
    display: flex;
    gap: 1rem;
    align-items: flex-start;
    background: rgba(184,146,74,0.06);
    border: 1px solid rgba(184,146,74,0.2);
    border-left: 3px solid #b8924a;
    padding: 1.2rem 1.4rem;
    margin-bottom: 1.2rem;
}
.payment-icon { font-size: 1.6rem; line-height: 1; }
.payment-notice-title { font-family: 'Cormorant Garamond', serif; font-size: 1.05rem; color: #b8924a; margin-bottom: 0.3rem; }
.payment-notice-sub { font-size: 0.82rem; color: rgba(245,240,232,0.55); line-height: 1.6; }
.rib-card {
    background: rgba(245,240,232,0.03);
    border: 1px solid rgba(184,146,74,0.15);
    padding: 1.4rem 1.6rem;
}
.rib-row {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 0.6rem 0;
    border-bottom: 1px solid rgba(184,146,74,0.08);
}
.rib-row:last-child { border-bottom: none; }
.rib-label {
    font-size: 0.65rem;
    letter-spacing: 0.15em;
    text-transform: uppercase;
    color: #b8924a;
    min-width: 80px;
    font-family: 'Jost', sans-serif;
}
.rib-value { font-size: 0.88rem; color: rgba(245,240,232,0.85); flex: 1; }
.rib-number { font-family: monospace; letter-spacing: 0.05em; }
.rib-copy {
    background: rgba(184,146,74,0.1);
    border: 1px solid rgba(184,146,74,0.3);
    color: #b8924a;
    font-size: 0.7rem;
    padding: 0.25rem 0.7rem;
    cursor: pointer;
    font-family: 'Jost', sans-serif;
    letter-spacing: 0.08em;
    transition: all 0.2s;
}
.rib-copy:hover { background: rgba(184,146,74,0.2); }
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-8px); }
    to   { opacity: 1; transform: translateY(0); }
}
</style>
@endpush

@push('scripts')
<script>
const dateDebut  = document.getElementById('date_debut');
const dateFin    = document.getElementById('date_fin');
const roomSelect = document.getElementById('id_chambre');

// ── Helpers nuits ────────────────────────────────────────
function getNights() {
    const s = new Date(dateDebut.value);
    const e = new Date(dateFin.value);
    return isNaN(s) || isNaN(e) ? 0 : Math.max(0, (e - s) / 86400000);
}

function getExtrasTotal() {
    let total = 0;
    document.querySelectorAll('.extra-toggle input[type=checkbox]:checked').forEach(cb => {
        total += parseFloat(cb.closest('.extra-toggle').dataset.price || 0);
    });
    return total;
}

// ── Saison ───────────────────────────────────────────────
function getSaisonCoeff(dateStr) {
    if (!dateStr) return 1.0;
    const mois = new Date(dateStr).getMonth() + 1; // 1-12
    if ([6, 7, 8].includes(mois))   return 1.5;   // Été       — haute saison
    if ([3, 4, 5].includes(mois))   return 1.0;   // Printemps — normal
    if ([9, 10, 11].includes(mois)) return 1.1;   // Automne   — légère hausse
    if ([12, 1, 2].includes(mois))  return 0.8;   // Hiver     — basse saison
    return 1.0;
}

function getSaisonNom(dateStr) {
    if (!dateStr) return '';
    const mois = new Date(dateStr).getMonth() + 1;
    if ([6, 7, 8].includes(mois))   return '☀️ Été';
    if ([3, 4, 5].includes(mois))   return '🌸 Printemps';
    if ([9, 10, 11].includes(mois)) return '🍂 Automne';
    if ([12, 1, 2].includes(mois))  return '❄️ Hiver';
    return '';
}

// ── Update récapitulatif ─────────────────────────────────
function updateSummary() {
    const nights   = getNights();
    const price    = parseFloat(roomSelect.selectedOptions[0]?.dataset.price) || 0;
    const roomName = roomSelect.selectedOptions[0]?.text.split(' — ')[0] || '—';
    const extras   = getExtrasTotal();

    // Calcul avec coefficient saison
    const coeff    = getSaisonCoeff(dateDebut.value);
    const saison   = getSaisonNom(dateDebut.value);
    const prixNuit = price * coeff;
    const total    = nights * prixNuit + extras;

    document.getElementById('summaryRoom').textContent      = roomName || '—';
    document.getElementById('summaryArrival').textContent   = dateDebut.value || '—';
    document.getElementById('summaryDeparture').textContent = dateFin.value   || '—';
    document.getElementById('summaryNights').textContent    = nights > 0 ? nights + ' nuit(s)' : '—';

    // Ligne saison
    const saisonRow = document.getElementById('summarySaisonRow');
    const saisonVal = document.getElementById('summarySaisonVal');
    if (saisonRow && saisonVal) {
        saisonRow.style.display = dateDebut.value ? 'flex' : 'none';
        saisonVal.textContent   = saison + (coeff !== 1.0 ? ' (×' + coeff + ')' : '');
        saisonVal.style.color   = coeff > 1.0
            ? '#c94a4a'   // rouge = plus cher
            : coeff < 1.0
                ? '#4cb44c'   // vert = moins cher
                : '#b8924a';  // or = prix normal
    }

    // Ligne extras
    const extrasRow  = document.getElementById('summaryExtrasRow');
    const extrasLine = document.getElementById('summaryExtrasLine');
    if (extrasRow) {
        extrasRow.style.display = extras > 0 ? 'flex' : 'none';
        if (extrasLine) extrasLine.textContent = extras.toLocaleString('fr-MA') + ' MAD';
    }

    // Total
    document.getElementById('summaryTotal').textContent = total > 0
        ? total.toLocaleString('fr-MA') + ' MAD' : '—';
}

// ── Listeners ────────────────────────────────────────────
roomSelect.addEventListener('change', updateSummary);
document.querySelectorAll('.extra-toggle input[type=checkbox]').forEach(cb => {
    cb.addEventListener('change', updateSummary);
});

// ── Payment fields toggle ────────────────────────────────
const modeSelect = document.getElementById('mode_paiement');

const paymentMap = {
    'carte':    'card-fields',
    'virement': 'virement-fields',
    'especes':  'especes-fields',
    'cheque':   'cheque-fields',
};

function togglePaymentFields() {
    Object.values(paymentMap).forEach(id => {
        const el = document.getElementById(id);
        if (el) el.style.display = 'none';
    });
    const target = paymentMap[modeSelect.value];
    if (target) {
        const el = document.getElementById(target);
        if (el) {
            el.style.display = 'block';
            el.style.animation = 'fadeIn 0.3s ease';
        }
    }
}

modeSelect.addEventListener('change', togglePaymentFields);

// ── Copier RIB ───────────────────────────────────────────
function copyRIB() {
    const rib = document.getElementById('ribNumber')?.textContent?.trim();
    if (!rib) return;
    navigator.clipboard.writeText(rib.replace(/\s/g, '')).then(() => {
        const btn = document.querySelector('.rib-copy');
        const original = btn.textContent;
        btn.textContent = '✓ Copié';
        btn.style.color = '#6dc96d';
        setTimeout(() => {
            btn.textContent = original;
            btn.style.color = '';
        }, 2000);
    });
}

// ── Disponibilité par période ────────────────────────────
const availabilityMsg = document.getElementById('availability-msg');
const submitBtn       = document.querySelector('button[type=submit]');
let checkTimeout      = null;

function checkAvailability() {
    if (!dateDebut.value || !dateFin.value) return;
    const start = new Date(dateDebut.value);
    const end   = new Date(dateFin.value);
    if (end <= start) return;

    availabilityMsg.innerHTML   = '<span style="color:#b8924a;">⟳ Vérification en cours...</span>';
    availabilityMsg.style.display = 'block';
    submitBtn.disabled          = true;
    submitBtn.style.opacity     = '0.5';

    fetch(`/api/chambres-disponibles?date_debut=${dateDebut.value}&date_fin=${dateFin.value}`)
        .then(r => r.json())
        .then(data => {
            roomSelect.innerHTML = '<option value="">Sélectionnez votre suite</option>';

            if (data.chambres.length === 0) {
                availabilityMsg.innerHTML = '<span style="color:#c94a4a;">✗ Aucune chambre disponible pour cette période.</span>';
                submitBtn.disabled        = true;
                submitBtn.style.opacity   = '0.5';
                return;
            }

            data.chambres.forEach(c => {
                const opt       = document.createElement('option');
                opt.value       = c.id_chambre;
                opt.dataset.price = c.prix;
                opt.textContent = `${c.type} — Ch. ${c.numero} (${Number(c.prix).toLocaleString('fr-MA')} MAD/nuit)`;
                roomSelect.appendChild(opt);
            });

            availabilityMsg.innerHTML = `<span style="color:#4cb44c;">✓ ${data.chambres.length} chambre(s) disponible(s).</span>`;
            submitBtn.disabled        = false;
            submitBtn.style.opacity   = '1';
            updateSummary();
        })
        .catch(() => {
            availabilityMsg.innerHTML = '<span style="color:#c94a4a;">✗ Erreur de vérification.</span>';
        });
}

dateDebut.addEventListener('change', () => {
    updateSummary();
    clearTimeout(checkTimeout);
    checkTimeout = setTimeout(checkAvailability, 600);
});
dateFin.addEventListener('change', () => {
    updateSummary();
    clearTimeout(checkTimeout);
    checkTimeout = setTimeout(checkAvailability, 600);
});
</script>
@endpush