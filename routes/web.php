<?php

use App\Http\Controllers\EskulController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::get('/home', function () {
    return view('index');
});

Route::get('/profil', function () {
    return view('profil');
});
Route::get('/galeri', function () {
    return view('galeri');
});

Route::get('/eskul', [EskulController::class , 'eskul'] 
);
