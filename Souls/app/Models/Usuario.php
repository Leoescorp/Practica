<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Usuario extends Authenticatable
{
    protected $table = 'usuario';
    protected $primaryKey = 'ID_Usuario';
    public $timestamps = false;

    protected $fillable = [
        'Nombre',
        'Apellido',
        'ID_TD',
        'N_Documento',
        'ID_Rol',
        'Correo',
        'Password',
        'Actividad'
    ];

    protected $hidden = ['Password'];

    public function getAuthPassword() {
        return $this->Password;
    }

    public function TD() {
        return $this->belongsTo(Documento::class, 'ID_TD', 'ID_TD');
    }

    public function ROL() {
        return $this->belongsTo(Rol::class, 'ID_Rol', 'ID_Rol');
    }
}
