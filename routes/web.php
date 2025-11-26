<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/admin/login');
});

// Optional: Catch everything else and still redirect
Route::any('{any}', function () {
    return redirect('/admin/login');
})->where('any', '.*');
