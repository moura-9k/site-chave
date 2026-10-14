<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Usuariocontroller extends Controller
{
    public function cadastro_html(request $request)
    {
        return view('cadastro_usuario');
    }
}