<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommandeRestaurant extends Model
{
    protected $table = 'commandes_restaurant';
    protected $primaryKey = 'id_commande';
    public $timestamps = false;

    protected $fillable = [
        'id_client','id_chambre','id_repas','quantite'
    ];

    public function client()
    {
        return $this->belongsTo(Client::class, 'id_client');
    }

    public function chambre()
    {
        return $this->belongsTo(Chambre::class, 'id_chambre');
    }

    public function repas()
    {
        return $this->belongsTo(Restaurant::class, 'id_repas');
    }
}
