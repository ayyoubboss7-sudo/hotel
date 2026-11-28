<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Facture #{{ $facture->id_facture }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 13px;
            color: #1a2942;
            background: #fff;
        }

        /* ── Header ── */
        .header {
            background: #1a2942;
            color: #fff;
            padding: 30px 40px;
            display: table;
            width: 100%;
        }
        .header-left  { display: table-cell; vertical-align: middle; width: 60%; }
        .header-right { display: table-cell; vertical-align: middle; width: 40%; text-align: right; }

        .hotel-name {
            font-size: 26px;
            font-weight: bold;
            color: #00c8c8;
            letter-spacing: 1px;
        }
        .hotel-sub {
            font-size: 12px;
            color: #8a9bb5;
            margin-top: 4px;
        }
        .facture-title {
            font-size: 28px;
            font-weight: bold;
            color: #fff;
        }
        .facture-num {
            font-size: 13px;
            color: #00c8c8;
            margin-top: 4px;
        }

        /* ── Body ── */
        .body { padding: 36px 40px; }

        /* ── Info boxes ── */
        .info-row {
            display: table;
            width: 100%;
            margin-bottom: 30px;
        }
        .info-box {
            display: table-cell;
            width: 48%;
            vertical-align: top;
            background: #f8fafc;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 18px 20px;
        }
        .info-box + .info-box { margin-left: 4%; }

        .info-box h4 {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #00c8c8;
            margin-bottom: 10px;
            padding-bottom: 8px;
            border-bottom: 1px solid #e5e7eb;
        }
        .info-box p {
            font-size: 13px;
            line-height: 1.8;
            color: #374151;
        }
        .info-box strong { color: #1a2942; }

        /* ── Statut badge ── */
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }
        .badge-paye    { background: #dcfce7; color: #16a34a; }
        .badge-attente { background: #fef9c3; color: #d97706; }

        /* ── Table détail ── */
        .detail-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 24px;
        }
        .detail-table thead tr {
            background: #1a2942;
            color: #fff;
        }
        .detail-table thead th {
            padding: 12px 16px;
            text-align: left;
            font-size: 12px;
            letter-spacing: 0.5px;
        }
        .detail-table thead th:last-child { text-align: right; }

        .detail-table tbody tr { border-bottom: 1px solid #f0f0f0; }
        .detail-table tbody tr:nth-child(even) { background: #f8fafc; }
        .detail-table tbody td {
            padding: 12px 16px;
            font-size: 13px;
            color: #374151;
        }
        .detail-table tbody td:last-child { text-align: right; font-weight: bold; }

        /* ── Total ── */
        .total-box {
            width: 280px;
            margin-left: auto;
            border: 2px solid #1a2942;
            border-radius: 8px;
            overflow: hidden;
        }
        .total-row {
            display: table;
            width: 100%;
            padding: 10px 16px;
            border-bottom: 1px solid #e5e7eb;
        }
        .total-label { display: table-cell; color: #6b7a8d; font-size: 13px; }
        .total-value { display: table-cell; text-align: right; font-size: 13px; font-weight: bold; color: #1a2942; }
        .total-final {
            background: #1a2942;
            padding: 14px 16px;
            display: table;
            width: 100%;
        }
        .total-final .total-label { color: #8a9bb5; font-size: 13px; }
        .total-final .total-value  { color: #00c8c8; font-size: 20px; font-weight: bold; }

        /* ── Extras ── */
        .section-title {
            font-size: 13px;
            font-weight: bold;
            color: #1a2942;
            margin: 24px 0 12px;
            padding-bottom: 6px;
            border-bottom: 2px solid #00c8c8;
            display: inline-block;
        }

        /* ── Footer ── */
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            text-align: center;
            color: #9ca3af;
            font-size: 11px;
            line-height: 1.8;
        }
        .footer strong { color: #00c8c8; }

        /* ── Watermark statut ── */
        .watermark {
            position: fixed;
            top: 45%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-35deg);
            font-size: 72px;
            font-weight: bold;
            opacity: 0.05;
            color: #1a2942;
            white-space: nowrap;
            z-index: -1;
        }
    </style>
</head>
<body>

    {{-- Watermark --}}
    @if($facture->statut_paiement === 'payé')
        <div class="watermark">PAYÉ</div>
    @else
        <div class="watermark">EN ATTENTE</div>
    @endif

    {{-- HEADER --}}
    <div class="header">
        <div class="header-left">
            <div class="hotel-name">&#127968; HOTEL MANAGEMENT</div>
            <div class="hotel-sub">Av. Mohammed V — Rabat, Maroc<br>Tél : +212 537 000 000 — contact@hotel.ma</div>
        </div>
        <div class="header-right">
            <div class="facture-title">FACTURE</div>
            <div class="facture-num"># {{ str_pad($facture->id_facture, 6, '0', STR_PAD_LEFT) }}</div>
        </div>
    </div>

    <div class="body">

        {{-- INFO BOXES --}}
        <div class="info-row">

            {{-- Client --}}
            <div class="info-box">
                <h4>Informations Client</h4>
                <p>
                    <strong>{{ $facture->reservation->client->nom ?? '' }} {{ $facture->reservation->client->prenom ?? '' }}</strong><br>
                    @if($facture->reservation->client->email)
                        {{ $facture->reservation->client->email }}<br>
                    @endif
                    @if($facture->reservation->client->telephone)
                        {{ $facture->reservation->client->telephone }}<br>
                    @endif
                    @if($facture->reservation->client->cin)
                        CIN : {{ $facture->reservation->client->cin }}
                    @endif
                </p>
            </div>

            {{-- Facture info --}}
            <div class="info-box">
                <h4>Détails de la Facture</h4>
                <p>
                    <strong>Date émission :</strong>
                    {{ $facture->date_facture ? \Carbon\Carbon::parse($facture->date_facture)->format('d/m/Y') : now()->format('d/m/Y') }}<br>
                    <strong>Mode de paiement :</strong> {{ $facture->mode_paiement ?? 'Non défini' }}<br>
                    <strong>Statut :</strong>
                    <span class="badge {{ $facture->statut_paiement === 'payé' ? 'badge-paye' : 'badge-attente' }}">
                        {{ ucfirst($facture->statut_paiement) }}
                    </span>
                </p>
            </div>

        </div>

        {{-- DÉTAIL SÉJOUR --}}
        @php
            $reservation = $facture->reservation;
            $chambre     = $reservation->chambre;
            $jours       = \Carbon\Carbon::parse($reservation->date_debut)->diffInDays($reservation->date_fin);
            $prixNuit    = $chambre->prix ?? $chambre->type->prix_base ?? 0;
            $sousTotal   = $prixNuit * $jours;
        @endphp

        <div class="section-title">Détail du Séjour</div>

        <table class="detail-table">
            <thead>
                <tr>
                    <th>Description</th>
                    <th>Type</th>
                    <th>Nuits</th>
                    <th>Prix / nuit</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <strong>Chambre N° {{ $chambre->numero }}</strong><br>
                        <span style="font-size:11px; color:#6b7a8d;">
                            Étage {{ $chambre->etage ?? '-' }} —
                            Du {{ \Carbon\Carbon::parse($reservation->date_debut)->format('d/m/Y') }}
                            au {{ \Carbon\Carbon::parse($reservation->date_fin)->format('d/m/Y') }}
                        </span>
                    </td>
                    <td>{{ $chambre->type->libelle ?? '-' }}</td>
                    <td style="text-align:center;">{{ $jours }}</td>
                    <td>{{ number_format($prixNuit, 2) }} MAD</td>
                    <td>{{ number_format($sousTotal, 2) }} MAD</td>
                </tr>
                <tr>
    <td>
        <strong>Tarif saison</strong><br>
        <span style="font-size:11px; color:#6b7a8d;">
            {{ \App\Helpers\SaisonHelper::getNom($reservation->date_debut) }}
            — coefficient x{{ \App\Helpers\SaisonHelper::getCoefficient($reservation->date_debut) }}
        </span>
    </td>
    <td colspan="3">–</td>
    <td>Inclus</td>
</tr>
                {{-- Services extras --}}
                @foreach($reservation->extras as $extra)
                @php $montantExtra = $extra->service->prix * $extra->quantite; @endphp
                <tr>
                    <td>
                        <strong>{{ $extra->service->libelle }}</strong><br>
                        <span style="font-size:11px; color:#6b7a8d;">Service extra</span>
                    </td>
                    <td>Extra</td>
                    <td style="text-align:center;">{{ $extra->quantite }}x</td>
                    <td>{{ number_format($extra->service->prix, 2) }} MAD</td>
                    <td>{{ number_format($montantExtra, 2) }} MAD</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- TOTAL --}}
        @php
            $totalExtras = $reservation->extras->sum(fn($e) => $e->service->prix * $e->quantite);
            $tva         = $facture->montant_total * 0.20;
            $htva        = $facture->montant_total - $tva;
        @endphp

        <div class="total-box">
            <div class="total-row">
                <div class="total-label">Sous-total HT</div>
                <div class="total-value">{{ number_format($htva, 2) }} MAD</div>
            </div>
            <div class="total-row">
                <div class="total-label">TVA (20%)</div>
                <div class="total-value">{{ number_format($tva, 2) }} MAD</div>
            </div>
            <div class="total-final">
                <div class="total-label">TOTAL TTC</div>
                <div class="total-value">{{ number_format($facture->montant_total, 2) }} MAD</div>
            </div>
        </div>

        {{-- FOOTER --}}
        <div class="footer">
            <strong>HOTEL MANAGEMENT</strong> — Av. Mohammed V, Rabat, Maroc<br>
            Tél : +212 537 000 000 &bull; Email : contact@hotel.ma<br>
            Merci pour votre confiance. Nous espérons vous revoir très bientôt !<br>
            <span style="font-size:10px; color:#d1d5db;">
                Document généré le {{ now()->format('d/m/Y à H:i') }} —
                Facture N° {{ str_pad($facture->id_facture, 6, '0', STR_PAD_LEFT) }}
            </span>
        </div>

    </div>

</body>
</html>
