<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tienda;
use App\Models\Categoria;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class ProductoController extends Controller
{
    // Mostrar los productos del usuario autenticado
    public function index()
    {
        // Obtener los productos que ha subido el usuario autenticado
        $productos = Tienda::where('id_usuario', Auth::id())->with('categoria')->get();
        return view('productos.index', compact('productos'));
    }
    
    // Mostrar el formulario para crear un nuevo producto
    public function create()
    {
        $categorias = Categoria::all(); // Obtener todas las categorías
        return view('productos.create', compact('categorias'));
    }

    // Guardar un nuevo producto
    public function store(Request $request)
{
    // Verificar si el usuario está autenticado
    if (!Auth::check()) {
        return redirect()->route('login')->with('error', 'Debes iniciar sesión para agregar un producto.');
    }
    // Validar los datos del formulario
    $request->validate([
        'nombre' => 'required|string|max:255',
        'descripcion' => 'required|string',
        'precio' => 'required|numeric',
        'imagen' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        'id_categoria' => 'required|exists:categorias,id', // Asegurar que la categoría existe en la BD
    ]);
    // Subir la imagen
    $imagenPath = $request->file('imagen')->store('productos', 'public');
    // Crear el producto y asociarlo al usuario autenticado
    $producto = new Tienda();
    $producto->nombre = $request->nombre;
    $producto->descripcion = $request->descripcion;
    $producto->precio = $request->precio;
    $producto->imagen = $imagenPath;
    $producto->id_usuario = Auth::id(); // Guardar el ID del usuario autenticado
    $producto->id_categoria = $request->id_categoria; // Guardar la categoría
    $producto->save(); // Guardar el producto en la BD
    return redirect()->route('productos.index')->with('success', 'Producto agregado exitosamente.');
}

    // Mostrar el formulario para editar un producto
    public function edit($id)
    {
        $producto = Tienda::where('id', $id)->where('id_usuario', Auth::id())->first();
        if (!$producto) {
            return redirect()->route('productos.index')->with('error', 'Producto no encontrado o no tienes permiso para editarlo.');
        }
        $categorias = Categoria::all(); // Obtener todas las categorías
        return view('productos.edit', compact('producto', 'categorias'));
    }

    // Actualizar un producto
    public function update(Request $request, $id)
    {
        // Validar los datos del formulario
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'precio' => 'required|numeric',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'id_categoria' => 'required|exists:categorias,id', // Validar la categoría
        ]);
        // Obtener el producto a editar
        $producto = Tienda::where('id', $id)->where('id_usuario', Auth::id())->first();
        if (!$producto) {
            return redirect()->route('productos.index')->with('error', 'Producto no encontrado o no tienes permiso para editarlo.');
        }
        // Actualizar los datos del producto
        $producto->nombre = $request->nombre;
        $producto->descripcion = $request->descripcion;
        $producto->precio = $request->precio;
        $producto->id_categoria = $request->id_categoria; // Actualizar la categoría
        // Si hay una nueva imagen, la subimos y eliminamos la anterior
        if ($request->hasFile('imagen')) {
            if ($producto->imagen && Storage::exists('public/' . $producto->imagen)) {
                Storage::delete('public/' . $producto->imagen);
            }
            $producto->imagen = $request->file('imagen')->store('productos', 'public');
        }
        // Guardar los cambios
        $producto->save();
        return redirect()->route('productos.index')->with('success', 'Producto actualizado exitosamente.');
    }

    // Eliminar un producto
    public function destroy($id)
    {
        // Obtener el producto a eliminar
        $producto = Tienda::where('id', $id)->where('id_usuario', Auth::id())->first();
        // Si el producto no pertenece al usuario, redirigir
        if (!$producto) {
            return redirect()->route('productos.index')->with('error', 'Producto no encontrado o no tienes permiso para eliminarlo.');
        }
        // Eliminar la imagen asociada al producto
        if ($producto->imagen && Storage::exists('public/' . $producto->imagen)) {
            Storage::delete('public/' . $producto->imagen);
        }
        // Eliminar el producto
        $producto->delete();
        return redirect()->route('productos.index')->with('success', 'Producto eliminado exitosamente.');
    }

    // Mostrar los detalles de un producto
    public function show($id)
    {
        // Recupera el producto junto con la información del usuario que lo subió
        $producto = Tienda::with('user')->findOrFail($id);
        // Generar el enlace de WhatsApp
        $telefono = $producto->user->telefono;
        $whatsappUrl = 'https://wa.me/521' . preg_replace('/[^0-9]/', '', $telefono);
        // Generar el código QR
        $qrCode = QrCode::size(200)->generate($whatsappUrl);
        return view('productos.show', compact('producto', 'qrCode'));
    }
}