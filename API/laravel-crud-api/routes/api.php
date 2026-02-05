<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\studentController;

route::get('/students', [studentController::class, 'index']);

route::get('/students/{id}', [studentController::class, 'show']);

Route::post('/students', [StudentController::class, 'store']);

route::put('/students/{id}', [studentController::class, 'update']);

route::put('/students/{id}', [studentController::class, 'updatePartial']);

route::delete('/students/{id}', [studentController::class, 'destroy']);