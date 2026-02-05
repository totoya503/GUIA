<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SumaController;
use App\Http\Controllers\ProductoController;

Route::get('/', function () {
    return view('welcome');
});

route::get('/inicio', function (){
    return view('inicio');
});

/*
route::get('/suma', function (){
    return view('suma');
});
*/

route::get('/suma', [SumaController::class, 'index']);
route::post('/suma', [SumaController::class, 'suma']);
route::get('/productos',[ProductoController::class, 'index']);
