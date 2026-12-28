<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Logro;
use Illuminate\Support\Facades\Auth;

class LogrosController extends Controller
{
    public function index()
    {
        $titulo = "Mis logros";
        $logros = Logro::all();
        $logrosObtenidos = Auth::user()->logros;
        return view('logros', compact('titulo', 'logros', 'logrosObtenidos'));
    }
    public function indexAdmin(Request $request)
    {
        $titulo = "Administrar logros";

        // 1. Iniciamos la consulta sin ejecutarla todavía
        $query = Logro::query();

        // 2. Revisamos si el usuario escribió algo en el buscador
        if ($request->has('q') && $request->q != '') {
            $busqueda = $request->q;

            // 3. Filtramos: que el nombre o la descripción contengan la palabra
            $query->where('nombre', 'LIKE', '%' . $busqueda . '%')
                ->orWhere('descripcion', 'LIKE', '%' . $busqueda . '%');
        }

        // 4. Ahora sí, ejecutamos la consulta y traemos los resultados
        $logros = $query->get();

        return view('logrosAdmin', compact('titulo', 'logros'));
    }
    public function nuevo()
    {
        $titulo = "Agregar Nuevo logro";
        return view('logrosAdminNuevo', compact('titulo'));
    }
    public function registrar(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'xp' => 'required|integer|min:0',
            'monedas' => 'required|integer|min:0'
        ]);

        Logro::create([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'objetivo_visitas' => 10,
            'xp' => $request->xp,
            'monedas' => $request->monedas
        ]);

        return redirect()->route('logrosAdmin')->with('success', 'Logro registrado exitosamente.');
    }
    public function editar($id)
    {
        $titulo = "Editar logro";
        $logro = Logro::findOrFail($id);
        return view('logrosAdminEditar', compact('titulo', 'logro'));
    }
    public function actualizar(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'xp' => 'required|integer|min:0',
            'monedas' => 'required|integer|min:0'
        ]);

        $logro = Logro::findOrFail($id);
        $logro->update([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'xp' => $request->xp,
            'monedas' => $request->monedas
        ]);

        return redirect()->route('logrosAdmin')->with('success', 'Logro actualizado exitosamente.');
    }
    public function eliminar($id)
    {
        $logro = Logro::findOrFail($id);
        $logro->delete();

        return redirect()->route('logrosAdmin')->with('success', 'Logro eliminado exitosamente.');
    }
}
