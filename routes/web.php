<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\ClientController;

Route::get('/enviar-pedido', [ClientController::class, 'sendOrder']);
