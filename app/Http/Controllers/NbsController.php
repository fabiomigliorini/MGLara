<?php

namespace MGLara\Http\Controllers;

use Illuminate\Http\Request;

use MGLara\Http\Controllers\Controller;
use MGLara\Models\Nbs;

class NbsController extends Controller
{
    public function listagemJson(Request $request)
    {
        if ($request->get('id')) {
            return response()->json(Nbs::findOrFail($request->get('id'))->itemSelect2());
        }
        return Nbs::select2($request->get('q'));
    }
}
