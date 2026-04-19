<?php

use Illuminate\Support\Facades\Route;
use Modules\Category\Models\Category;

Route::get('/', function (){
    return view('welcome');
})->name('home');
Route::get('/test', function (){
    phpinfo();
})->name('home');

