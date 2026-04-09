<?php

use App\Http\Controllers\ImcController;

Route::get('/imc', [ImcController::class, 'index']);
Route::post('/imc/calcular', [ImcController::class, 'calcular']);