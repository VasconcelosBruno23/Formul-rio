<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PrincipalController;

Route::get('/', function(){return PrincipalController::principal();})->name('principal');
Route::get('/produtos', function(){return PrincipalController::produtos();})->name('produtos');
Route::get('/sobrenos', function(){return PrincipalController::sobrenos();})->name('sobrenos');
Route::get('/contato', function(){return PrincipalController::contato();})->name('contato');
Route::get('/ajuda', function(){return PrincipalController::ajuda();})->name('ajuda');

Route::fallback(function() {
    echo 'Pagina não encontrada! <a href="'.route('principal').'">Clique Aqui!</a> para retornar à página principal!';
});