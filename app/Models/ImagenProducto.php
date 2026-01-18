<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ImagenProducto extends Model
{
    use HasFactory;

    // Definir la tabla de la base de datos si no es el nombre pluralizado
    protected $table = 'imagen_producto';

    // Los campos que pueden ser llenados en la base de datos
    protected $fillable = [
        'producto_id',
        'ruta_imagen',
    ];

    // Definir la relación con el modelo Tienda
    public function producto()
    {
        return $this->belongsTo(Tienda::class, 'producto_id');
    }
}
