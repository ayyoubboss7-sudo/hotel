<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Restaurant extends Model
{
    protected $table = 'restaurant';
    protected $primaryKey = 'id_repas';
    public $timestamps = false;

    protected $fillable = ['nom_plat','categorie','prix'];

    public function commandes()
    {
        return $this->hasMany(CommandeRestaurant::class, 'id_repas');
    }
}
