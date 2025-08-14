<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\frontend\HomeController;
use App\Http\Controllers\backend\DashboardController;

Route::name('frontend.')->group(function(){

    Route::get('/',[HomeController::class,'Homepage'])->name('homepage');
    Route::get('/about',[HomeController::class,'about'])->name('about');

});


Auth::routes();
