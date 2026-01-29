<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GestionEtudiants;
Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', \App\Http\Controllers\homecontroller::class . '@about');
Route::get('/formulaire', GestionEtudiants::class . '@formulaire');
Route::post('/saveStudent', GestionEtudiants::class . '@saveStudent');

