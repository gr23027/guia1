<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;




class User extends Model
{


protected $table = 'usuarios';
protected $fillable = ['nombre', 'email', 'telefono'];

public function prestamos()
{
    return $this->hasMany(Prestamo::class, 'id_usuario');

}
}
