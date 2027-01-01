<?php

namespace MGLara\Http\Controllers;

use Illuminate\Http\Request;

use MGLara\Http\Controllers\Controller;
use MGLara\Models\TributacaoNacional;

class TributacaoNacionalController extends Controller
{
    public function listagemJson(Request $request)
    {
        if ($request->get('id')) {
            return response()->json(TributacaoNacional::findOrFail($request->get('id'))->itemSelect2());
        }
        return TributacaoNacional::select2($request->get('q'), $request->get('codnbs'));
    }
}
