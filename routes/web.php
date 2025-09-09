<?php

use App\Http\Controllers\formController;
use Illuminate\Support\Facades\Route;
use App\Models\Form; 

Route::get('/', function () {
    return view('welcome');
});

Route::view('/form' , 'form');
Route::post('/adddata' , [formController::class , 'insert']);

Route::get('/displaydata' , [formController::class, "display"]);
Route::get('/delete/{id}', [formController::class, 'delete']);

Route::get('/edit/{id}' , [formController::class , 'edit']);
Route::put('/update/{id}' , [formController::class , 'update']);

Route::get('/search' , [formController::class , 'search']);

Route::post('/delete-multi' , [formController::class , 'deleteMultiple']);