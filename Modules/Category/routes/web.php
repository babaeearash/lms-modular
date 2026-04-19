<?php

use Illuminate\Support\Facades\Route;
use Modules\Category\app\Livewire\Categories;
use Modules\Category\Http\Controllers\CategoryController;



Route::group(['prefix' => 'dashboard','middleware' => 'auth'], function () {
    Route::get('categories', Categories::class)->name('panel.categories');
});
