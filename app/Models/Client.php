<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $primaryKey = 'id_client';

    protected $fillable = [
        'id_user','nom','prenom','cin','telephone','email','adresse'
    ];

    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class, 'id_user');
    }
    public function user() {
        return $this->belongsTo(Utilisateur::class, 'id_user');
    }
    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'id_client');
    }

    public function commandesRestaurant()
    {
        return $this->hasMany(CommandeRestaurant::class, 'id_client');
    }

    public function commandesCafe()
    {
        return $this->hasMany(CommandeCafe::class, 'id_client');
    }
}
