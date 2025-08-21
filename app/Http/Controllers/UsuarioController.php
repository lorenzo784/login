<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class UsuarioController extends Controller
{
    public function registrar(Request $request)
    {
        $correo = $request->input('email');
        $pass = $request->input('password');

        $result = DB::select("
        DECLARE @resultado INT;
        EXEC RegistrarUsuario @correo = ?, @pass = ?, @resultado = @resultado OUTPUT;
        SELECT @resultado AS resultado;
    ", [$correo, $pass]);

        $resultado = $result[0]->resultado ?? 0;

        $mensaje = $resultado == 1
            ? 'Usuario registrado correctamente'
            : 'El correo ya existe';

        return Inertia::render('Registrar', [
            'mensaje' => $mensaje,
            'errors' => (object)[],
        ]);
    }

    public function login(Request $request)
    {
        $correo = $request->input('email');
        $pass = $request->input('password');

        $result = DB::select("
            DECLARE @resultado INT;
            EXEC loginusuario @correo = ?, @pass = ?, @resultado = @resultado OUTPUT;
            SELECT @resultado AS resultado;
        ", [$correo, $pass]);

        $estado = $result[0]->resultado ?? 0;

        if ($estado == 1) {
            return Inertia::render('Registrar', [
                'mensaje' => 'Login correcto',
                'errors' => (object)[],
            ]);
        }


        $mensaje = match ($estado) {
            '2' => 'Contraseña incorrecta',
            default => 'Usuario no encontrado',
        };

        return Inertia::render('Home', [
            'mensaje' => $mensaje,
            'errors' => (object)[],
        ]);
    }
}
