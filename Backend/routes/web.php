<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/super-admin', function () {
    return view('super-admin/super-admin');
});


Route::get('/student', function () {
    return view('student/student');
});