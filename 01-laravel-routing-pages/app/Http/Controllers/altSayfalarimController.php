<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class altSayfalarimController extends Controller
{
    public function hakkimizda(){
        return view('sayfalar.hakkimizda');
    }
    public function iletisim(){
        return view('sayfalar.iletisim');
    }
}
