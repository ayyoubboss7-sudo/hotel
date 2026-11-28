<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $primaryKey = 'id_reservation';

    protected $fillable = [
        'id_client', 'id_chambre', 'date_debut', 'date_fin', 'statut', 'mode_paiement'
    ];

    protected $casts = [
        'date_debut' => 'date',
        'date_fin'   => 'date',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class, 'id_client');
    }

    public function chambre()
    {
        return $this->belongsTo(Chambre::class, 'id_chambre');
    }

    public function extras()
    {
        return $this->hasMany(ReservationExtras::class, 'id_reservation');
    }

    public function facture()
    {
        return $this->hasOne(Facture::class, 'id_reservation');
    }

    public function getNuitsAttribute()
    {
        return $this->date_debut->diffInDays($this->date_fin);
    }
}