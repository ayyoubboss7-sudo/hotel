<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Utilisateur extends Authenticatable
{
    use Notifiable;

    protected $table      = 'utilisateurs';
    protected $primaryKey = 'id_user';
    public $timestamps    = false;

    protected $fillable = [
        'nom_utilisateur',
        'mot_de_passe',
        'role',
        'dernier_acces',
    ];

    protected $hidden = ['mot_de_passe'];

    // Auth methods
    public function getAuthIdentifierName(): string  { return 'id_user'; }
    public function getAuthIdentifier()              { return $this->id_user; }
    public function getAuthPassword(): string        { return $this->mot_de_passe; }
    public function getAuthPasswordName(): string    { return 'mot_de_passe'; }

    // Désactiver remember_token — colonne inexistante
    public function getRememberTokenName()           { return null; }
    public function getRememberToken()               { return null; }
    public function setRememberToken($value)         { /* rien */ }

    // Relations
    public function client()  { return $this->hasOne(Client::class,  'id_user'); }
    public function employe() { return $this->hasOne(Employe::class, 'id_user'); }
    public function isAdmin() { return in_array($this->role, ['admin', 'receptionniste']); }
}