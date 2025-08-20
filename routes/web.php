<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuarioController;

Route::get('/', function () {
    return inertia('Home');
})->name('home');

Route::post('/login', [UsuarioController::class, 'login']);
Route::post('/registrar-user', [UsuarioController::class, 'registrar']);

Route::get('/registrar', function () {
    return inertia('Registrar');
})->name('registrar');

foreach (glob(__DIR__ . '/Web/*.php') as $file) {
    require $file;
}
