<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\CommentController;

Route::resource('video',VideoController::class);

Route::resource('post',PostController::class);





Route::resource('comment',CommentController::class);

Route::get('/', function () {
    return view('welcome');
});
