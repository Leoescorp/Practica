<?php

use App\Http\Controllers\Login_Control;
use Illuminate\Support\Facades\Route;

Route::get('/', [Login_Control::class, 'MostrarLogin'])
    ->name('login')
    ->middleware('Prevenir');
Route::get('/Registro', [Login_Control::class, 'MostrarRegistro'])
    ->name('registro')
    ->middleware('Prevenir');
Route::get('/Mensaje', [Login_Control::class, 'MostrarMensaje'])->name('mensaje');

Route::post('/Login/Loguear', [Login_Control::class, 'Login'])->name('loguear');
Route::post('/Registro/Registrado', [Login_Control::class, 'Registro'])->name('registrado');
Route::post('/Logout', [Login_Control::class, 'Logout'])
    ->name('logout')
    ->middleware('Prevenir');

Route::middleware(['auth', 'Prevenir'])->group(function() {
    Route::middleware('rol:1')->get('Admin/Index', [Login_Control::class, 'LoginIndex'])->name('Admin_Index');
    Route::middleware('rol:1,2,3,4')->get('Perfil/Index', [Login_Control::class, 'Perfil'])->name('Perfil_Index');
});
