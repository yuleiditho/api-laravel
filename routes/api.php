<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\studentController;
use App\Http\Controllers\Api\songController;


Route::get('/songs',[SongController::class,'index']);
Route::get('/songs/{id}',[SongController::class,'show']);
Route::post('/songs',[SongController::class,'store']);
Route::put('/songs/{id}',[SongController::class,'update']);
Route::patch('/songs/{id}',[SongController::class,'updatePart']);
Route::delete('/songs/{id}',[SongController::class,'destroy']);




Route::get('/students',[StudentController::class,'index']);

Route::get('/students/{id}', [StudentController::class,'show']);

Route::post('/students', [StudentController::class,'store']);

Route::put('/students/{id}',[StudentController::class,'update']);

Route::patch('/students/{id}',[StudentController::class,'updatePart']);

Route::delete('/students/{id}',[StudentController::class,'destroy']);