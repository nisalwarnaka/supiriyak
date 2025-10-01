<?php

use App\Http\Controllers\AddNewPost\AddNewPostController;
use App\Http\Controllers\AddNewUser\AddNewUserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/add-new-post',[AddNewPostController::class,'AddNewPost']);
Route::post('/add-new-user',[AddNewUserController::class,'AddNewUser']);
