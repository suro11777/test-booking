<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\GuideListController;
use App\Http\Controllers\Api\HuntingBookingController;

Route::get('/guides', GuideListController::class);
Route::post('/bookings', HuntingBookingController::class);
