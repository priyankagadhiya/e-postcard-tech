<?php

use Illuminate\Support\Facades\Route;

require __DIR__.'/api.php';

Route::get('{url?}', function () {
    return view('main');
})->where('url', '.*');
