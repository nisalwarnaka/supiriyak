<?php

use App\Http\Controllers\AddNewPost\AddNewPostController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/add-new-post',[AddNewPostController::class,'addNewPost']);
