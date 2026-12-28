<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class SesionController extends Controller
{
    public function indexSesion()
    {
        return view('sesion');
    }
    public function iniciarSesion(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended(route('inicio'))->with('success', '¡Bienvenido de nuevo a SmartTour!');
        }

        return back()->withErrors([
            'email' => 'Las credenciales proporcionadas no son correctas.',
        ])->onlyInput('email');
    }
    public function indexRegistro()
    {
        return view('registro');
    }
    public function registro(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'tipo_cuenta' => 'required|in:turista,empresa,admin', // Solo acepta estas dos opciones
            'password' => 'required|string|min:8|confirmed', // 'confirmed' busca automáticamente el campo 'password_confirmation'
        ]);

        // 2. Crear el usuario en la base de datos
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'tipo_cuenta' => $request->tipo_cuenta,
            // NUNCA guardes la contraseña en texto plano, siempre usa Hash::make
            'password' => Hash::make($request->password),
        ]);

        // 3. Iniciar sesión automáticamente después de registrarse
        Auth::login($user);

        // 4. Redirigir al panel principal con un mensaje de éxito
        return redirect()->route('inicio')->with('success', '¡Cuenta creada con éxito! Bienvenido a SmartTour.');
    }
    public function cerrarSesion(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('inicio')->with('success', 'Has cerrado sesión exitosamente.');
    }
}
