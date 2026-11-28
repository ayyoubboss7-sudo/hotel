<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TypeChambre extends Model
{
    protected $table = 'type_chambre';
    protected $primaryKey = 'id_type';
    public $timestamps = false;

    protected $fillable = [
        'libelle','description','capacite','prix_base'
    ];

    public function chambres()
    {
        return $this->hasMany(Chambre::class, 'id_type');
    }
}
