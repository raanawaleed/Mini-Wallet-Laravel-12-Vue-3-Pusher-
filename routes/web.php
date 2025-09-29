<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    // Serve simple SPA entry point that mounts Vue
    return view('spa'); // create resources/views/spa.blade.php with app mount div + vite tag
});
