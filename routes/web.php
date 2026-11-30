<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
}) -> name('home');

Route::get('/about', function () {
    return view('about');
}) -> name('about');

Route::get('/blog', function () {
    return view('blog');
}) -> name('blog');

Route::get('/welcome', function () {
    return view('welcome');
}) -> name('welcome');