<?php

namespace App\Http\Controllers;

use App\Cidade;
use Illuminate\Http\Request;

class CidadeController extends Controller
{
    public function listar(Request $request)
    {
        $json = $request->all();

        $estado = $json['estado'];

        $cidades = Cidade::where('state_id', $estado)->get();
        
        return response()->json(['cidades' => $cidades]);
    }
}
