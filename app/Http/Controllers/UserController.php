<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        $titulo = 'Administrar usuarios';
        $usuarios = User::all();
        return view('adminUsuarios', compact('titulo', 'usuarios'));
    }
}
