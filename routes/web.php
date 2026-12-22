<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/home', function () {
    return view('user.home');
})->name('user.home');

Route::get('/about', function () {
    return view('user.about');
})->name('user.about');

Route::get('/contact', function () {
    return view('user.contact');
})->name('user.contact');