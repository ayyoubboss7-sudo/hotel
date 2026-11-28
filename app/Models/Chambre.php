<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chambre extends Model
{
    protected $primaryKey = 'id_chambre';

    protected $fillable = [
        'numero','id_type','etage','prix','statut'
    ];

    public function type()
    {
        return $this->belongsTo(TypeChambre::class, 'id_type');
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'id_chambre');
    }

    public function equipements()
    {
        return $this->belongsToMany(
            Equipement::class,
            'chambre_equipements',
            'id_chambre',
            'id_equipement'
        );
    }
}
