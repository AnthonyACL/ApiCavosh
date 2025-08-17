<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\AgregarFavoritoRequest;
use App\Http\Requests\EliminarFavoritoRequest;
use Illuminate\Support\Facades\DB;

class FavoritoController extends Controller
{
    public function agregar(AgregarFavoritoRequest $request){
        $data = $request ->validated();

        DB::statement('CALL AgregarFavorito(?,?)',[
            $data['idUsuario'],
            $data['idProducto'],
]);

        return response()->json(['message' => 'Favorito agregado correctamente.']);
    }

    public function listar($idUsuario){
        $favoritos = DB::select('CALL ListarFavoritos(?)', [$idUsuario]);

        return response()->json($favoritos);
    }


    public function eliminar(EliminarFavoritoRequest $request){
        $data = $request ->validated();

        DB::statement('CALL EliminarFavorito(?,?)',[
            $data['idProducto'],
            $data['idUsuario'],
        ]);

        return response()->json(['message' => 'Favorito eliminado correctamente.']);
    }
}
