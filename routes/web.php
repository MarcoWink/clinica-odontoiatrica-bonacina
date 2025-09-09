<?php

use Illuminate\Support\Facades\Route;

// Route per servire l'applicazione Vue.js
Route::get('/{any}', function () {
    return view('app');
})->where('any', '.*');
