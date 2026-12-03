<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('dashboard');

Route::get('/super-admin', function () {
    return view('super-admin/super-admin');
})->name('super-admin');

Route::get('/student', function () {
    return view('student/student');
})->name('students');

Route::get('/teachers', function () {
    return view('teachers/teachers');
})->name('teachers');

Route::get('/attendance', function () {
    return view('attendance/attendance');
})->name('attendance');

Route::get('/courses', function () {
    return view('courses/courses');
})->name('courses');

Route::get('/exam', function () {
    return view('exam/exam');
})->name('exam');

Route::get('/payment', function () {
    return view('payment/payment');
})->name('payment');

Route::get('/settings', function () {
    return view('settings/settings');
})->name('settings');

Route::get('/logout', function () {
    return redirect()->route('dashboard');
})->name('logout');
