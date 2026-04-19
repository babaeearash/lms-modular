<?php

use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\Route;
use Modules\Auth\app\Livewire\ForegtPassword;
use Modules\Auth\app\Livewire\Login;
use Modules\Auth\app\Livewire\Register;
use Modules\Auth\Http\Controllers\AuthController;



Route::group(['middleware' => 'guest'], function () {
    Route::get('login', Login::class)->name('login');
    Route::get('register', Register::class)->name('register');
    Route::get('forget_password', ForegtPassword::class)->name('forget-password');
});


Route::group(['middleware' => 'auth'], function () {
    Route::get('logout', function (){
        auth()->logout();
        return redirect()->route('login');
    })->name('logout');
});
