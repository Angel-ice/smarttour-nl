<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SitioTuristico;
use App\Models\Categoria;
use App\Models\Evento;
use Illuminate\Support\Facades\Auth;
use Symfony\Contracts\EventDispatcher\Event;

class SitiosController extends Controller
{
    public function index()
    {
        $categorias = Categoria::select('id', 'nombre')->get();
        $titulo = 'Agregar sitio turístico';
        return view('agregarSitio', compact('titulo', 'categorias'));
    }
    public function registrar(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'direccion' => 'required|string|max:255',
            'latitud' => 'required|numeric|between:25.35,26.00',
            'longitud' => 'required|numeric|between:-100.60,-99.80',
            'categoria_id' => 'required|exists:categorias,id',
        ], [
            // Mensajes personalizados
            'latitud.between' => 'La latitud indica que el sitio no está dentro de la zona metropolitana.',
            'longitud.between' => 'La longitud indica que el sitio no está dentro de la zona metropolitana.',
            'categoria_id.exists' => 'La categoría seleccionada no es válida.',
        ]);
        // 2. Crear el registro usando Eloquent

        $usuario = Auth::user();

        // Validación: Verificamos si es admin O si tiene más de 20 monedas
        if ($usuario->tipo_cuenta === 'admin' || $usuario->monedas > 20) {


            if ($usuario->tipo_cuenta !== 'admin') {
                $usuario->decrement('monedas', 20);
            }

            SitioTuristico::create([
                'nombre' => $request->nombre,
                'descripcion' => $request->descripcion,
                'direccion' => $request->direccion,
                'latitud' => $request->latitud,
                'longitud' => $request->longitud,
                'user_id' => $usuario->id, // Ya tenemos la variable, la aprovechamos
                'aprobado' => true,
                'categoria_id' => $request->categoria_id,
            ]);

            // Redirigimos con tu alerta Toast de éxito
            return redirect()->back()->with('success', '¡Sitio registrado exitosamente!');
        } else {
            // Si no es admin y tiene 20 monedas o menos, lo regresamos con un error
            return redirect()->back()->withErrors([
                'monedas' => 'Necesitas tener más de 20 monedas para registrar un nuevo sitio turístico.'
            ])->withInput(); // withInput() conserva lo que el usuario escribió para que no tenga que llenar el formulario de nuevo
        }
        $sitio = $request->nombre;
        $titulo = 'Sitio turistico agregado';
        $mensaje = "El sitio turístico '$sitio' ha sido agregado exitosamente. Será revisado por el equipo de moderación y aparecerá en la plataforma una vez aprobado.";

        return redirect()->route('inicio')->with('success', 'Sitio agregado correctamente.');
    }
    public function misSitios()
    {
        $titulo = 'Mis sitios turísticos';
        $sitios = SitioTuristico::where('user_id', Auth::id())
            ->get();
        return view('misSitios', compact('titulo', 'sitios'));
    }
    public function opiniones($id)
    {
        $titulo = 'Opiniones del sitio turístico';
        $sitio = SitioTuristico::with('visitas')->findOrFail($id);
        return view('opiniones', compact('titulo', 'sitio'));
    }

    public function indexAdmin()
    {
        $titulo = 'Administrar sitios turísticos';
        $sitios = SitioTuristico::with('user')->get();
        return view('adminSitios', compact('titulo', 'sitios'));
    }
    public function indexAdminVer($id)
    {
        $titulo = 'Detalles del sitio turístico';
        $sitio = SitioTuristico::with('user', 'categoria')->findOrFail($id);
        return view('adminSitioDetalle', compact('titulo', 'sitio'));
    }
    public function aprobar(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:sitios_turisticos,id',
        ]);
        $sitio = SitioTuristico::findOrFail($request->id);
        $sitio->aprobado = true;
        $sitio->save();

        return redirect()->route('sitiosAdmin')->with('success', 'El sitio turístico ha sido aprobado exitosamente.');
    }
    public function eliminar(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:sitios_turisticos,id',
        ]);
        $sitio = SitioTuristico::findOrFail($request->id);
        $sitio->aprobado = false;
        $sitio->save();

        return redirect()->route('sitiosAdmin')->with('success', 'El sitio turístico fue deshabilitado exitosamente.');
    }
    public function sitiosEventos($id)
    {
        $sitio = SitioTuristico::findOrFail($id);
        $titulo = 'Eventos del sitio turístico';
        $eventos = Evento::where('sitio_id', $id)->get();
        return view('misSitiosEventos', compact('titulo', 'eventos', 'sitio'));
    }
    public function registrarEvento(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'fecha_inicio' => 'required|date|after_or_equal:today',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
        ]);
        Evento::create([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'fecha_inicio' => $request->fecha_inicio,
            'fecha_fin' => $request->fecha_fin,
            'sitio_id' => $id,
        ]);
        return redirect()->route('misSitiosEventos', ['id' => $id])->with('success', 'El evento ha sido registrado exitosamente.');
    }

    public function marcarVisita($id)
    {
        $sitio = SitioTuristico::findOrFail($id);
        $usuario = Auth::user();

        // Verificar si el usuario ya ha visitado este sitio
        if ($usuario->comentarios()->where('sitio_id', $id)->exists()) {
            return redirect()->back()->with('success', 'Ya has marcado esta visita anteriormente.');
        }

        // Registrar la visita
        $usuario->comentarios()->create([
            'sitio_id' => $id,
            'fecha_visita' => now(),
        ]);
        //Otorgar monedas y xp por la visita
        $usuario->increment('monedas', 5);
        $usuario->increment('xp', 10);
        

        return redirect()->back()->with('success', '¡Visita marcada exitosamente!');
    }
}
