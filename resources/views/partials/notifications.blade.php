{{-- resources/views/partials/notifications.blade.php --}}
{{-- À inclure dans navbar.blade.php juste avant les liens auth --}}

@auth
@php
    $reservations = \App\Models\Reservation::with('chambre.type')
        ->whereHas('client', fn($q) => $q->where('id_user', Auth::id()))
        ->latest()
        ->take(10)
        ->get();

    $nonLues = $reservations->whereIn('statut', ['en attente', 'confirmée'])->count();
@endphp

<li class="impx-notif-wrapper" style="position: relative;">

    {{-- CLOCHE BUTTON --}}
    <a href="#notif-dropdown"
       class="impx-notif-bell uk-navbar-nav-subtitle"
       data-uk-toggle="target: #notif-dropdown"
       style="position: relative; cursor: pointer;">
        <div>
            <i class="fa fa-bell" style="font-size: 20px;"></i>
            @if($nonLues > 0)
                <span class="notif-badge">{{ $nonLues }}</span>
            @endif
            <div class="uk-navbar-subtitle">Notifications</div>
        </div>
    </a>

    {{-- DROPDOWN --}}
    <div id="notif-dropdown"
         class="notif-dropdown uk-card uk-card-default uk-box-shadow-large"
         style="display:none; position:absolute; right:0; top:70px; width:360px; z-index:999; border-radius:12px; overflow:hidden;">

        {{-- Header --}}
        <div class="notif-header" style="background:#1a2942; padding:16px 20px; display:flex; justify-content:space-between; align-items:center;">
            <h6 style="margin:0; color:#fff; font-size:15px;">
                <i class="fa fa-bell uk-margin-small-right" style="color:#00c8c8;"></i>Mes Réservations
            </h6>
            @if($nonLues > 0)
                <span style="background:#00c8c8; color:#fff; border-radius:20px; padding:2px 10px; font-size:12px; font-weight:600;">
                    {{ $nonLues }} active(s)
                </span>
            @endif
        </div>

        {{-- Liste --}}
        <ul style="margin:0; padding:0; list-style:none; max-height:380px; overflow-y:auto;">
            @forelse($reservations as $r)
            @php
                $icon = match($r->statut) {
                    'confirmée'  => ['icon' => 'fa-check-circle',  'color' => '#22c55e', 'bg' => '#dcfce7'],
                    'en attente' => ['icon' => 'fa-clock-o',       'color' => '#f59e0b', 'bg' => '#fef9c3'],
                    'annulée'    => ['icon' => 'fa-times-circle',  'color' => '#ef4444', 'bg' => '#fee2e2'],
                    default      => ['icon' => 'fa-info-circle',   'color' => '#6b7a8d', 'bg' => '#f3f4f6'],
                };
                $jours = \Carbon\Carbon::parse($r->date_debut)->diffInDays($r->date_fin);
            @endphp
            <li style="border-bottom: 1px solid #f0f0f0;">
                <div style="padding: 14px 20px; display:flex; gap:14px; align-items:flex-start; background: {{ $r->statut === 'en attente' ? '#fffbeb' : '#fff' }};">

                    {{-- Icône statut --}}
                    <div style="width:40px; height:40px; border-radius:50%; background:{{ $icon['bg'] }}; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                        <i class="fa {{ $icon['icon'] }}" style="color:{{ $icon['color'] }}; font-size:18px;"></i>
                    </div>

                    {{-- Infos --}}
                    <div style="flex:1; min-width:0;">
                        <p style="margin:0; font-weight:600; font-size:14px; color:#1a2942;">
                            {{ $r->chambre->type->libelle ?? 'Chambre' }} — N° {{ $r->chambre->numero ?? '' }}
                        </p>
                        <p style="margin:2px 0 0; font-size:12px; color:#6b7a8d;">
                            <i class="fa fa-calendar uk-margin-small-right"></i>
                            {{ \Carbon\Carbon::parse($r->date_debut)->format('d/m/Y') }}
                            →
                            {{ \Carbon\Carbon::parse($r->date_fin)->format('d/m/Y') }}
                            ({{ $jours }} nuit{{ $jours > 1 ? 's' : '' }})
                        </p>
                        <p style="margin:4px 0 0;">
                            <span style="display:inline-block; padding:2px 10px; border-radius:20px; font-size:11px; font-weight:600; background:{{ $icon['bg'] }}; color:{{ $icon['color'] }};">
                                {{ ucfirst($r->statut) }}
                            </span>
                        </p>
                    </div>

                    {{-- Date création --}}
                    <div style="font-size:11px; color:#9ca3af; white-space:nowrap; flex-shrink:0;">
                        {{ $r->created_at->diffForHumans() }}
                    </div>

                </div>
            </li>
            @empty
            <li>
                <div style="padding:40px 20px; text-align:center; color:#9ca3af;">
                    <i class="fa fa-calendar-o" style="font-size:32px; display:block; margin-bottom:12px;"></i>
                    <p style="margin:0;">Aucune réservation pour le moment.</p>
                </div>
            </li>
            @endforelse
        </ul>

        {{-- Footer --}}
        <div style="padding:12px 20px; border-top:1px solid #f0f0f0; background:#f8fafc; text-align:center;">
            <a href="{{ route('client.reservations') }}"
               style="font-size:13px; color:#00c8c8; font-weight:600; text-decoration:none;">
                Voir toutes mes réservations →
            </a>
        </div>

    </div>
</li>

{{-- CSS --}}
<style>
.notif-badge {
    position: absolute;
    top: 8px;
    right: -4px;
    background: #ef4444;
    color: #fff;
    border-radius: 50%;
    width: 18px;
    height: 18px;
    font-size: 10px;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px solid #fff;
    line-height: 1;
}

.impx-notif-bell {
    position: relative;
    display: inline-block;
}

.impx-notif-bell > div {
    position: relative;
}

/* Animation cloche */
@keyframes bell-ring {
    0%, 100% { transform: rotate(0deg); }
    20%       { transform: rotate(15deg); }
    40%       { transform: rotate(-15deg); }
    60%       { transform: rotate(10deg); }
    80%       { transform: rotate(-10deg); }
}

.impx-notif-bell .fa-bell {
    animation: bell-ring 3s ease-in-out infinite;
    transform-origin: top center;
    display: inline-block;
}

/* Scrollbar propre */
#notif-dropdown ul::-webkit-scrollbar { width: 4px; }
#notif-dropdown ul::-webkit-scrollbar-track { background: #f1f1f1; }
#notif-dropdown ul::-webkit-scrollbar-thumb { background: #00c8c8; border-radius: 4px; }
</style>

{{-- JS : toggle dropdown au clic --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const bell     = document.querySelector('.impx-notif-bell');
    const dropdown = document.getElementById('notif-dropdown');

    if (!bell || !dropdown) return;

    bell.addEventListener('click', function (e) {
        e.preventDefault();
        e.stopPropagation();
        const isVisible = dropdown.style.display === 'block';
        dropdown.style.display = isVisible ? 'none' : 'block';
    });

    // Fermer si clic ailleurs
    document.addEventListener('click', function (e) {
        if (!bell.contains(e.target) && !dropdown.contains(e.target)) {
            dropdown.style.display = 'none';
        }
    });
});
</script>
@endauth
