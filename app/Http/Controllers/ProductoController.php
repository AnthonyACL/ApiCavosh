<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductoController extends Controller
{
    public function listar(){
        $productos = DB::select('CALL ListarProductos()');

        return response()->json($productos);
    }

    public function detalle($idProducto){
        $producto = DB::select('CALL ObtenerProducto(?)',[$idProducto]);

        return response()->json($producto[0] ?? []);
    }
}
