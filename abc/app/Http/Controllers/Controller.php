<?php

namespace App\Http\Controllers;

abstract class Controller
{
    function home(){
        dd("ola");
        return view("jogos.index",);
    }
}
