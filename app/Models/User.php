<?php

namespace App\Models;

use Tymon\JWTAuth\Contracts\JWTSubject;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;


class User extends Authenticatable implements JWTSubject
{
    use Notifiable;

    protected $table = 'cat_usuarios';
    protected $primaryKey = 'id_usuario';
    public $timestamps = false;

    protected $fillable = [
        'username',
        'password'
    ];

    protected $hidden = [
        'password'
    ];

    // ========================
    // JWTSubject obligatorios
    // ========================

    public function getJWTIdentifier()
    {
        // Devuelve la clave primaria del usuario
        return $this->id_usuario ?? $this->getKey(); // <- Asegúrate que tu tabla tenga campo 'id'
    }

    public function getJWTCustomClaims()
    {
        return [];
    }
}
