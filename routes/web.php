<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::view('/','home');
Route::view('/second','second'); // Using the simpler view method for static pages

