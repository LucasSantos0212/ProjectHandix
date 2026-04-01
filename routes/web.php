<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;

Route::get('/', [ContactController::class, 'index']);
Route::get('/contact/create', [ContactController::class, 'create']);
Route::get('/contact/edit/{id}', [ContactController::class, 'edit']);

//Rotas da API
Route::get('/api/contacts', [ContactController::class, 'list']);
Route::delete('/api/contacts/{id}', [ContactController::class, 'destroy']);
Route::post('/api/contacts', [ContactController::class, 'store']);
Route::put('/api/contacts/{id}', [ContactController::class, 'update']);