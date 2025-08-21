<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('/schedule', function () {
    return view('schedule');
})->name('schedule');

Route::get('/reports', function () {
    return view('reports');
})->name('reports');

Route::get('/sms', function () {
    return view('sms');
})->name('sms');

Route::get('/education', function () {
    return view('education');
})->name('education');

Route::get('/analytics', function () {
    return view('analytics');
})->name('analytics');
