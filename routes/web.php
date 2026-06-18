<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoController;

Route::resource('producto', ProductoController::class);