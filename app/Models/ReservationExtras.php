<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ReservationExtras extends Model {
    protected $table      = 'reservation_extras';
    protected $primaryKey = 'id';
    public $timestamps    = false;
    protected $fillable   = ['id_reservation', 'id_service', 'quantite'];

    public function service() {
        return $this->belongsTo(ServicesExtras::class, 'id_service');
    }
    public function reservation() {
        return $this->belongsTo(Reservation::class, 'id_reservation');
    }
}