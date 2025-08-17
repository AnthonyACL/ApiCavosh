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
            $data['iProducto'],
            $data['iUsuario'],
        ]);

        return response()->json(['message' => 'Favorito agregado correctamente.']);
    }

    public function listar(){
        $favoritos = DB::select('CALL ListarFavoritos()');

        return response()->json($favoritos);
    }

    public function eliminar(EliminarFavoritoRequest $request){
        $data = $request ->validated();

        DB::statement('CALL EliminarFavorito(?,?)',[
            $data['iProducto'],
            $data['iUsuario'],
        ]);

        return response()->json(['message' => 'Favorito eliminado correctamente.']);
    }
}
