<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory;

    public $timestamps = false; // Desactiva created_at y updated_at
    protected $table = 'users'; // Define la tabla asociada
    protected $primaryKey = 'id'; // Define la clave primaria

    protected $fillable = [
        'nombre',
        'apellido',
        'email',
        'password',
        'telefono',
        'municipio',
        'ejido',
        'direccion',
        'idrol',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
}
