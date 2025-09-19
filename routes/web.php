<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/telecaller', function () {
    return view('telecaller.layout.app');
}) ->name('telecaller');

Route::get('/telecaller/home', function () {
    return view('telecaller.home');
}) ->name('telecaller.home');

Route::get('/telecaller/followup', function () {
    return view('telecaller.followup');
}) ->name('telecaller.followup');

Route::get('/telecaller/manual', function () {
    return view('telecaller.manual');
}) ->name('telecaller.manual');