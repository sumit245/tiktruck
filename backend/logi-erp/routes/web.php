<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.login');
});

Route::get('/dashboard', function () {
    return view('pages.dashboard');
});

Route::get('/inventory', function () {
    return view('pages.inventory');
});

Route::get('/components-showcase', function () {
    return view('pages.components-showcase');
});

Route::get('/sample', function () {
    return view('pages.sample');
});