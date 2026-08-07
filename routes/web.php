<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\TestController;

Route::get('/', [TestController::class,'index']);
Route::post('/on',[TestController::class,'on']);
Route::post('/off',[TestController::class,'off']);
