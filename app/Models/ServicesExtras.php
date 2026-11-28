<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServicesExtras extends Model
{
    protected $table = 'services_extras';
    protected $primaryKey = 'id_service';
    public $timestamps = false;

    protected $fillable = ['libelle','prix'];

    public function reservations()
    {
        return $this->belongsToMany(
            Reservation::class,
            'reservation_extras',
            'id_service',
            'id_reservation'
        );
    }
}
