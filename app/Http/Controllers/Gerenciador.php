<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Gerenciador extends Controller
{
    public function produtos(){
        return '<ul>'
                . '<li>Produto um</li>'
                . '<li>Produto dois</li>'
                . '<li>Produto Tresentos</li>'
            . '</ul>';
    }
}
