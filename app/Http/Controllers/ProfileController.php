<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Muestra la vista del perfil del usuario.
     *
     * @return \Illuminate\View\View
     */
    public function show()
    {
        // Obtener el usuario autenticado
        $user = Auth::user();
        
        // Retornar la vista con la información del usuario
        return view('profile', compact('user'));
    }

    /**
     * Actualiza los datos del perfil del usuario.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request)
    {
        // Validar los datos del formulario
        $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'telefono' => 'required|string|max:15',
            'direccion' => 'required|string|max:255',
            'municipio' => 'required|string|max:255',
            'ejido' => 'required|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Imagen opcional
        ]);
        // Obtener el usuario autenticado
        $user = Auth::user();
        // Actualizar los campos del usuario
        $user->nombre = $request->nombre;
        $user->apellido = $request->apellido;
        $user->telefono = $request->telefono;
        $user->direccion = $request->direccion;
        $user->municipio = $request->municipio;
        $user->ejido = $request->ejido;
        // Si el usuario ha subido una nueva foto de perfil
        if ($request->hasFile('photo')) {
            // Eliminar la foto anterior si existe
            if ($user->photo && Storage::exists('public/' . $user->photo)) {
                Storage::delete('public/' . $user->photo);
            }
            // Subir la nueva foto de perfil
            $user->photo = $request->file('photo')->store('photos', 'public');
        }
        // Guardar los cambios en la base de datos
        $user->save();
        // Redirigir al perfil con un mensaje de éxito
        return redirect()->route('profile')->with('success', 'Perfil actualizado exitosamente');
    }

    public function updateProfilePicture(Request $request)
{
    $user = Auth::user();

    if ($request->hasFile('photo')) {
        $path = $request->file('photo')->store('profile_pictures', 'public');
        $user->photo = $path;
        $user->save();
    }

    return back()->with('success', 'Foto de perfil actualizada correctamente.');
}

}