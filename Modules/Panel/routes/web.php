<?php

use Illuminate\Support\Facades\Route;
use Modules\Panel\app\Livewire\Index;
use Modules\Panel\app\Livewire\Panel;
use Modules\Panel\Http\Controllers\PanelController;



Route::group(['middleware' => 'auth'], function () {
    Route::get('dashboard', Panel::class)->name('panel');

});
