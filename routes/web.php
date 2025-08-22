<?php

use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\TeacherAuthController;
use Illuminate\Support\Facades\Route;

//Route::get('/', function () {
//    return view('welcome');
//});

//Students
//Route::resource('students', Studentcontroller::class);


//Teachers
Route::resource("teachers",TeacherController::class);


Route::get('/', [TeacherAuthController::class,'showLoginForm'])->name('login.form');
Route::post('/login', [TeacherAuthController::class,'login'])->name('login');
Route::post('/logout', [TeacherAuthController::class,'logout'])->name('logout');


Route::middleware('auth:teacher')->group(function(){
    Route::resource("students",StudentController::class);
});

Route::get('/forgot-password',[TeacherAuthController::class,'showForgotPasswordForm'])->name('password.request');
Route::post('/forgot-password',[TeacherAuthController::class,'sendResetLink'])->name('password.email');

Route::get('/reset-password/{token}',[TeacherAuthController::class,'showResetPasswordForm'])->name('password.reset');
Route::post('/reset-password',[TeacherAuthController::class,'resetPassword'])->name('password.update');
