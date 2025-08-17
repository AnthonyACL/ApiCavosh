<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductoController extends Controller
{
    public function listar(){
        $productos = DB::select('CALL ListarProductos()');

        return response()->json(['message' => 'Productos obtenidos correctamente.']);
    }

    public function obtener($iProducto){
        $producto = DB::select('CALL ObtenerProducto(?)',[$iProducto]);

        return response()->json($producto[0] ?? []);
    }
}
