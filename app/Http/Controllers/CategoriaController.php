<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function indexAdmin(Request $request)
    {
        $titulo = "Administrar Categorias";
         // 1. Iniciamos la consulta sin ejecutarla todavía
        $query = Categoria::query();

        // 2. Revisamos si el usuario escribió algo en el buscador
        if ($request->has('q') && $request->q != '') {
            $busqueda = $request->q;

            // 3. Filtramos: que el nombre o la descripción contengan la palabra
            $query->where('nombre', 'LIKE', '%' . $busqueda . '%')
                ->orWhere('descripcion', 'LIKE', '%' . $busqueda . '%');
        }

        // 4. Ahora sí, ejecutamos la consulta y traemos los resultados
        $categorias = $query->get();
        return view('adminCategorias', compact('titulo', 'categorias'));
    }
    public function nueva()
    {
        $titulo = "Nueva Categoria";
        return view('adminCategoriaNueva', compact('titulo'));
    }
    public function registrar(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'icono' => 'required|string|max:255',
        ]);

        Categoria::create([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'icono' => $request->icono,
        ]);

        return redirect()->route('categoriasAdmin')->with('success', 'Categoria registrada exitosamente.');
    }
    public function editar($id)
    {
        $categoria = Categoria::findOrFail($id);
        $titulo = "Editar Categoria";
        return view('adminCategoriaEditar', compact('titulo', 'categoria'));
    }
    public function actualizar(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'icono' => 'required|string|max:255',
        ]);

        $categoria = Categoria::findOrFail($id);
        $categoria->update([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'icono' => $request->icono,
        ]);

        return redirect()->route('categoriasAdmin')->with('success', 'Categoria actualizada exitosamente.');
    }
    public function eliminar($id)
    {
        $categoria = Categoria::findOrFail($id);
        $categoria->delete();

        return redirect()->route('categoriasAdmin')->with('success', 'Categoria eliminada exitosamente.');
    }
}
