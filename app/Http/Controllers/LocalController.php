<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LocalController extends Controller
{
    public function listar(){
        $locales = DB::select('CALL ListarLocalidades()');

        return response()->json($locales);
    }
}
