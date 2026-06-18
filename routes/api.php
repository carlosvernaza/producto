<?php

use App\Models\Producto;
use Illuminate\Support\Facades\Route;

Route::get('/producto', function () {
    return response()->json(Producto::all(), 200);
});