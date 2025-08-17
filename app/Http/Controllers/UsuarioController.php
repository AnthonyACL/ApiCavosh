<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\RegistrarUsuarioRequest;
use App\Http\Requests\LoginUsuarioRequest;
use App\Http\Requests\ActualizarUsuarioRequest;
use Illuminate\Support\Facades\DB;


class UsuarioController extends Controller
{
    public function registrar(RegistrarUsuarioRequest $request){
        $data = $request ->validated();

        DB::statement('CALL RegistrarUsuario(?,?,?)',[
            $data['Nombres'],
            $data['Correo'],
            $data['Passwordd']
        ]);

        return response()->json(['message' => 'Usuario registrado correctamente.']);
    }

    public function login (LoginUsuarioRequest $request){
        $data = $request ->validated();

        $usuario = DB::select('CALL LoginUsuario(?,?)',[
            $data['Correo'],
            $data['Passwordd']
        ]);

        return response()->json(['message' => 'Usuario conectado correctamente.']);
    }

    public function logout($idUsuario){
        DB::statement('CALL LogoutUsuario(?)',[$idUsuario]);

        return response()->json(['message' => 'Sesión cerrada correctamente.']);
    }

    public function actualizar(ActualizarUsuarioRequest $request){
        $data = $request ->validated();

        DB::statement('CALL ActualizarUsuario(?,?,?,?)',[
            $id,
            $data['Nombres'],
            $data['Correo'],
            $data['Passwordd']
        ]);

        return response()->json(['message' => 'Datos actualizados correctamente.']);
    }
}
