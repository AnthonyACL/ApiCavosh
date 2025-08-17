<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DistritoController extends Controller
{
    public function listar(){
        $distritos = DB::select('CALL ListarDistritos()');

        return response()->json($distritos);
    }
}
