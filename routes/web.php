<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/tshirts', function () {
    return response()->json([
        'message' => 'Catalogue des T-shirts minimalistes',
        'status' => 'success'
    ]);
});