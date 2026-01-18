<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tienda extends Model
{
    use HasFactory;

    protected $table = 'tienda';

    protected $primaryKey = 'id';  // Nombre del campo de la clave primaria
    public $timestamps = false;  // Desactivar timestamps, ya que tienes las columnas 'creado_en' y 'actualizado_en'

    protected $fillable = [
        'nombre',
        'descripcion',
        'precio',
        'imagen',
        'id_usuario', // Asegurarse de que este campo está aquí
        'id_categoria', // Asegurarse de que este campo está aquí
    ];

    // Relación con el usuario
    public function user()
    {
        return $this->belongsTo(User::class, 'id_usuario');
    }

    // Relación con la categoría
    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'id_categoria');
    }
    
        // En el modelo Tienda.php
    public function imagenes()
    {
        return $this->hasMany(ImagenProducto::class, 'producto_id');
    }

}

