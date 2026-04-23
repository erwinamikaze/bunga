<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\FormController;

Route::get('/', [HomeController::class, 'dashboard']);
Route::get('/register', [FormController::class, 'register']);
Route::post('/greeting', [HomeController::class, 'welcome']);


Route::get('/',function (){

return 'Selamat Datang';
})

// Nama ERWINSYAH
?>