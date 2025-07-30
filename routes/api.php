<?php

use App\Http\Controllers\PostcardController;
use Illuminate\Support\Facades\Route;


Route::post('postcard', [PostcardController::class, 'store']); //create
Route::post('postcard/{postcard}', [PostcardController::class, 'store']); //update
Route::get('postcard/{postcard}', [PostcardController::class, 'show']); //find by id
Route::get('shared/postcard/{postcard:shared_link}', [PostcardController::class, 'show']); //find by shared_link
