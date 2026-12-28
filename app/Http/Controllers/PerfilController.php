<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\Categoria;
use App\Models\Comentario;
use Illuminate\Http\Request;
use App\Models\Visita;

class PerfilController extends Controller
{
    public function index()
    {
        $titulo = 'Mi perfil';
        $usuario = User::find(Auth::id());
        return view('perfil', compact('titulo', 'usuario'));
    }
    public function preferencias()
{
    $titulo = 'Preferencias';
    // Cargamos el usuario con sus categorías ya relacionadas
    $usuario = Auth::user()->load('categorias');
    $categoria = Categoria::all();
    
    // Obtenemos solo los IDs de las categorías del usuario para marcarlas en la vista
    $misCategoriasIds = $usuario->categorias->pluck('id')->toArray();

    return view('preferencias', compact('titulo', 'usuario', 'categoria', 'misCategoriasIds'));
}

public function guardarPreferencias(Request $request)
{
    // Validación: Máximo 3 categorías
    $request->validate([
        'categorias' => 'required|array|min:1|max:3',
    ]);

    $usuario = Auth::user();
    // sync() elimina lo que no esté en el array y agrega lo nuevo
    $usuario->categorias()->sync($request->categorias);

    return redirect()->back()->with('success', 'Tus preferencias se han actualizado correctamente.');
}

public function misComentarios()
{
    $titulo = 'Mis comentarios';
    $comentarios = Visita::where('user_id', Auth::id())->whereNotNull('comentario')->get();
    return view('misComentarios', compact('titulo', 'comentarios'));
}
public function eliminarComentario(Request $request)
{
    $request->validate([
        'comentario_id' => 'required|exists:visitas,id',
    ]);

    //Eliminado por completo
    $comentario = Visita::find($request->comentario_id);
    $comentario->delete();
    

    return redirect()->back()->with('success', 'Comentario eliminado correctamente.');
}

public function sitiosVisitados()
{
    $titulo = 'Sitios visitados';
    $visitas = Comentario::where('user_id', Auth::id())->with('sitio')->get();
    return view('sitiosVisitados', compact('titulo', 'visitas'));
}

public function usuariosGlobales()
{
    $titulo = 'Usuarios globales';
    //ordenamos de mayor a menor xp y excluimos al usuario actual
    $usuarios = User::where('id', '!=', Auth::id())->orderBy('xp', 'desc')->get();
    return view('usuariosGlobales', compact('titulo', 'usuarios'));
}


}
