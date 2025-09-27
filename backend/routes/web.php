<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PopupController;


Route::get('/', function () {
    return view('welcome');
});
Route::get('/popup/{site_id}', [PopupController::class, 'getPopup']);
Route::post('/subscribe', [PopupController::class, 'subscribe']);
