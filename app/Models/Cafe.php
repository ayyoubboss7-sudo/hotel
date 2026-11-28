<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cafe extends Model
{
    protected $table = 'cafe';
    protected $primaryKey = 'id_boisson';
    public $timestamps = false;

    protected $fillable = ['nom_boisson','taille','prix'];

    public function commandes()
    {
        return $this->hasMany(CommandeCafe::class, 'id_boisson');
    }
}
