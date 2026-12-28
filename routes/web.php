<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\LogrosController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\SesionController;
use App\Http\Controllers\SitiosController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoriaController;
//Login
Route::get('/sesion', [SesionController::class, 'indexSesion'])->name('iniciarSesion');
Route::post('/sesion', [SesionController::class, 'iniciarSesion'])->name('sesion');

Route::get('/registro', [SesionController::class, 'indexRegistro'])->name('registro');
Route::post('/registro', [SesionController::class, 'registro'])->name('registarUsuario');
Route::get('/cerrar-sesion', [SesionController::class, 'cerrarSesion'])->name('cerrarSesion');



Route::get('/', [InicioController::class, 'index'])->name('inicio');
Route::get('/sitios/{id}', [InicioController::class, 'sitioDetalle'])->name('sitioDetalle');
Route::post('/sitios/opinion', [InicioController::class, 'guardarOpinion'])->name('guardarOpinion');
//Agregar sitio turistico
Route::get('/agregar-sitio', [SitiosController::class, 'index'])->name('agregarSitio');
Route::post('/agregar-sitio', [SitiosController::class, 'registrar'])->name('registrarSitio');

Route::get('/mis-sitios', [SitiosController::class, 'misSitios'])->name('misSitios');
Route::get('/mis-sitios/eventos/{id}', [SitiosController::class, 'sitiosEventos'])->name('misSitiosEventos');
Route::post('/mis-sitios/eventos/{id}', [SitiosController::class, 'registrarEvento'])->name('registrarEvento');
Route::get('/opiniones/{id}', [SitiosController::class, 'opiniones'])->name('opiniones');

//Perfil
Route::get('/perfil', [PerfilController::class, 'index'])->name('perfil');



//Usuario turista
Route::get('/logros', [LogrosController::class, 'index'])->name('logros');
Route::get('/rutas', [InicioController::class, 'rutas'])->name('rutas');
Route::get('/eventos', [InicioController::class, 'eventos'])->name('eventos');

Route::get('/preferencias', [PerfilController::class, 'preferencias'])->name('preferencias');
Route::post('/preferencias', [PerfilController::class, 'guardarPreferencias'])->name('guardarPreferencias');
Route::get('/mis-comentarios', [PerfilController::class, 'misComentarios'])->name('misComentarios');
Route::delete('/mis-comentarios', [PerfilController::class, 'eliminarComentario'])->name('eliminarComentario');

Route::get('/sitios-visitados', [PerfilController::class, 'sitiosVisitados'])->name('sitiosVisitados');
Route::get('/usuarios-globales', [PerfilController::class, 'usuariosGlobales'])->name('usuariosGlobales');

Route::get('/monedas', [InicioController::class, 'monedas'])->name('monedas');
Route::get('/evento', [InicioController::class, 'eventosCanje'])->name('eventosCanje');

//Ruta para marcar visita a un sitio
Route::get('/sitios/{id}/visitar', [SitiosController::class, 'marcarVisita'])->name('marcarVisita');

//ADMIN
//Logros
Route::get('/logros-admin', [LogrosController::class, 'indexAdmin'])->name('logrosAdmin');
Route::get('/logros-admin/nuevo', [LogrosController::class, 'nuevo'])->name('logrosAdminNuevo');
Route::post('/logros-admin/nuevo', [LogrosController::class, 'registrar'])->name('registrarLogro');
Route::get('/logros-admin/editar/{id}', [LogrosController::class, 'editar'])->name('logrosAdminEditar');
Route::put('/logros-admin/editar/{id}', [LogrosController::class, 'actualizar'])->name('logrosAdminActualizar');
Route::post('/logros-admin/eliminar/{id}', [LogrosController::class, 'eliminar'])->name('logrosAdminEliminar');
//Sitios
Route::get('/sitios-admin', [SitiosController::class, 'indexAdmin'])->name('sitiosAdmin');
Route::get('/sitios-admin/{id}', [SitiosController::class, 'indexAdminVer'])->name('sitiosAdminVer');
Route::post('/aprobar-sitio', [SitiosController::class, 'aprobar'])->name('aprobarSitio');
Route::post('/eliminar-sitio', [SitiosController::class, 'eliminar'])->name('eliminarSitio');
//Usuarios
Route::get('/usuarios-admin', [UserController::class, 'index'])->name('usuariosAdmin');
//Categorias
Route::get('/categorias-admin', [CategoriaController::class, 'indexAdmin'])->name('categoriasAdmin');
Route::get('/categorias-admin/nueva', [CategoriaController::class, 'nueva'])->name('categoriaNueva');
Route::post('/categorias-admin/nueva', [CategoriaController::class, 'registrar'])->name('registrarCategoria');
Route::get('/categorias-admin/editar/{id}', [CategoriaController::class, 'editar'])->name('categoriasAdminEditar');
Route::put('/categorias-admin/editar/{id}', [CategoriaController::class, 'actualizar'])->name('categoriasAdminActualizar');
Route::post('/categorias-admin/eliminar/{id}', [CategoriaController::class, 'eliminar'])->name('categoriasAdminEliminar');