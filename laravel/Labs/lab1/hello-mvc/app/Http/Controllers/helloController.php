<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class helloController extends Controller
{
    public function passtHello(){
        return view('hello' , ['message' => 'Hello world']);
    }
}
