<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Evento;
use App\Models\SitioTuristico;
use App\Models\Visita;
use App\Models\Categoria;
use App\Models\LogroUsuario;
use Illuminate\Support\Facades\Auth;

class InicioController extends Controller
{
    public function index()
    {
        $sitios = SitioTuristico::where('aprobado', true)
            ->withAvg('visitas', 'calificacion')
            // Cargamos la categoría
            ->with(['categoria', 'visitas' => function ($query) {
                $query->whereNotNull('foto')->latest();
            }])
            ->get()
            ->map(function ($sitio) {
                $sitio->promedio = $sitio->visitas_avg_calificacion ? round($sitio->visitas_avg_calificacion, 1) : null;

                $sitio->fotos_recientes = $sitio->visitas->take(3)->pluck('foto')->map(function ($foto) {
                    return asset($foto);
                });

                // Agregamos el icono de la categoría al objeto que va a JS
                // Asumiendo que tu tabla categorias tiene un campo 'icono' (ej: 'fa-utensils')
                $sitio->icono_cat = $sitio->categoria->icono ?? 'fa-map-marker-alt';

                unset($sitio->visitas);
                unset($sitio->categoria); // Limpiamos para aligerar el JSON

                return $sitio;
            });

        $titulo = 'Explorar';
        return view('inicio', compact('titulo', 'sitios'));
    }

    public function rutas(Request $request)
    {
        $titulo = 'Rutas';
        $categorias = Categoria::all();

        // 1. Iniciamos la consulta base (sin el ->get() todavía)
        $query = SitioTuristico::where('aprobado', true)
            ->with('ultimaVisitaConFoto');

        // 2. Si el usuario escribió algo en el campo "buscar"
        if ($request->filled('buscar')) {
            $query->where('nombre', 'LIKE', '%' . $request->buscar . '%');
        }

        // 3. Si el usuario seleccionó una "categoria"
        if ($request->filled('categoria')) {
            // Asegúrate de que el nombre de la columna coincida con tu base de datos (ej. categoria_id)
            $query->where('categoria_id', $request->categoria);
        }

        // 4. Ahora sí, traemos los resultados filtrados
        $sitios = $query->get();

        return view('rutas', compact('titulo', 'sitios', 'categorias'));
    }
    public function eventos()
    {
        $titulo = 'Eventos';

        // Traemos eventos a partir de hoy, ordenados por los más próximos a ocurrir
        $eventos = Evento::with('sitio')
            ->where('fecha_inicio', '>=', now()->toDateString())
            ->orderBy('fecha_inicio', 'asc')
            ->get();

        return view('eventos', compact('titulo', 'eventos'));
    }

    public function sitioDetalle($id)
    {
        $sitio = SitioTuristico::with('visitas', 'categoria', 'eventos', 'user')->findOrFail($id);
        return view('sitioDetalle', compact('sitio'));
    }
    public function guardarOpinion(Request $request)
    {
        // 1. Validar los datos
        $request->validate([
            'id_sitio' => 'required|exists:sitios_turisticos,id',
            'comentario' => 'required|string',
            'foto' => 'nullable|image|max:2048',
            'calificacion' => 'nullable|integer|min:1|max:5'
        ]);

        // 2. Preparar el nuevo registro
        $visita = new Visita();
        $visita->user_id = Auth::id();
        $visita->sitio_id = $request->id_sitio;
        $visita->fecha_visita = now();
        $visita->comentario = $request->comentario;
        $visita->calificacion = $request->calificacion;

        // 3. Lógica para guardar la imagen (Solo si el usuario subió una)
        if ($request->hasFile('foto')) {
            $archivo = $request->file('foto');

            // Generamos un nombre único: Ej. "1698765432_mifoto.jpg"
            $nombreArchivo = time() . '_' . $archivo->getClientOriginalName();

            // Movemos el archivo físicamente a la carpeta public/img
            $archivo->move(public_path('img'), $nombreArchivo);

            // Guardamos la ruta de texto en la base de datos
            $visita->foto = 'img/' . $nombreArchivo;
        }


        $logroUsuario = LogroUsuario::firstOrCreate(
            [
                'user_id' => Auth::id(),
                'logro_id' => 1, // ID del logro "Primera opinión"
            ],
            [
                'fecha_obtencion' => now(),
            ]
        );

        // ¡Aquí está la magia de la validación!
        if ($logroUsuario->wasRecentlyCreated) {
            // Si entra aquí, es 100% seguro que es la primera vez.

            $usuario = Auth::user();

            // Sumamos las recompensas
            $usuario->increment('xp', 100);      // Ajusta la cantidad según tu lógica
            $usuario->increment('monedas', 10); // Ajusta la cantidad de monedas

            // Opcional, pero muy recomendado:
            // Puedes mandar un mensaje a la sesión para mostrar tu alerta "Toast" de éxito
            session()->flash('success', '¡Logro desbloqueado: Primera opinión! +100 XP y +10 Monedas');
        }

        $visita->save();

        //Damos el logro al usuario

        Auth::user()->increment('xp', 20);
        // 5. Redireccionar de vuelta con un mensaje de éxito
        return back()->with('success', '¡Tu opinión y foto se han guardado con éxito!');
    }
    public function monedas()
    {
        $titulo = 'Monedas';
        return view('monedas', compact('titulo'));
    }
    public function eventosCanje()
    {
        return redirect()->route('inicio')->with('success', 'Para agregar un evento selecciona un sitio.');
    }
}
