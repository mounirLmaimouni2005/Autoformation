<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\helloController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('hello' , [helloController::class , 'passtHello']);