<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showRegisterForm()
{
    return view('auth.register');
}
    public function register(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8',
            'telefono' => 'nullable|string|max:15',
            'municipio' => 'required|string|max:255',
            'ejido' => 'required|string|max:255',
            'direccion' => 'required|string|max:255',
        ]);
        User::create([
            'nombre' => $request->nombre,
            'apellido' => $request->apellido,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'telefono' => $request->telefono,
            'municipio' => $request->municipio,
            'ejido' => $request->ejido,
            'direccion' => $request->direccion,
            'idrol' => 2,
        ]);
        return redirect()->route('login.form')->with('success', 'Usuario registrado con éxito');
    }

    public function showLoginForm()
{
    return view('auth.login');
}

public function login(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);
    if (auth()->attempt($request->only('email', 'password'))) {
        return redirect()->route('tienda')->with('success', 'Inicio de sesión exitoso');
    }
    return back()->withErrors(['email' => 'Credenciales incorrectas']);
}

public function logout()
{
    Auth::logout();
    return redirect('/landing');
}
}