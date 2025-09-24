<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
class PrincipalController extends Controller
{
    public static function principal(){
        return view('principal');
    }
    
    public static function produtos(){
        return view('produtos');
    }

    public static function sobrenos(){
        return view('sobrenos');
    }

    public static function contato(){
        var_dump($_GET);
        return view('contato', ['titulo' => 'Contato (teste)']);
    }

    public static function ajuda(){
        return view('ajuda');
    }
}