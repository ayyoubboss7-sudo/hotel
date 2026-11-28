<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Equipement extends Model
{
    protected $primaryKey = 'id_equipement';
    public $timestamps = false;

    protected $fillable = ['libelle'];

    public function chambres()
    {
        return $this->belongsToMany(
            Chambre::class,
            'chambre_equipements',
            'id_equipement',
            'id_chambre'
        );
    }
}
