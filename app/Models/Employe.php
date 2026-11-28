<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employe extends Model
{
    protected $primaryKey = 'id_employe';
    public $timestamps = false;

    protected $fillable = [
        'id_user','nom','prenom','poste'
    ];

    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class, 'id_user');
    }
    public function user() {
        return $this->belongsTo(Utilisateur::class, 'id_user');
    }
}
