<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommandeCafe extends Model
{
    protected $table = 'commandes_cafe';
    protected $primaryKey = 'id_commande';
    public $timestamps = false;

    protected $fillable = [
        'id_client','id_chambre','id_boisson','quantite'
    ];

    public function client()
    {
        return $this->belongsTo(Client::class, 'id_client');
    }

    public function chambre()
    {
        return $this->belongsTo(Chambre::class, 'id_chambre');
    }

    public function boisson()
    {
        return $this->belongsTo(Cafe::class, 'id_boisson');
    }
}
