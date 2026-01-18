<?php

namespace App\Http\Controllers;

use App\Models\Tienda;
use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TiendaController extends Controller
{
    public function index(Request $request)
    {
        // Obtener todas las categorías
        $categorias = Categoria::all();

        // Obtener los productos filtrados por categoría si se selecciona una
        $query = Tienda::query();
        
        if ($request->has('categoria') && $request->categoria != '') {
            $query->where('id_categoria', $request->categoria);
        }

        $productos = $query->get();

        $user = Auth::user(); // Obtener el usuario autenticado
        return view('tienda', compact('productos', 'categorias', 'user'));
    }
}
