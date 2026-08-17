<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\EstudanteController;
use App\Http\Controllers\TriboController;
use App\Http\Controllers\BlocoDeNotasController;
use App\Http\Controllers\SessaoFocoController;
use App\Http\Controllers\AgendaController;
use App\Http\Controllers\EstudoController;
use App\Http\Controllers\ResumoSemanalController;
use App\Http\Controllers\PetController;


Route::apiResource('estudantes', EstudanteController::class);
Route::apiResource('tribos', TriboController::class);
Route::apiResource('blocos-de-notas', BlocoDeNotasController::class);
Route::apiResource('sessoes-foco', SessaoFocoController::class);
Route::apiResource('agendas', AgendaController::class);
Route::apiResource('estudos', EstudoController::class);
Route::apiResource('resumos-semanais', ResumoSemanalController::class);
Route::apiResource('pets', PetController::class);