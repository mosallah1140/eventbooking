<?php
use illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\eventcontroller;

Route::post('/event', [eventcontroller::class, 'store']);
Route::get('/event', [eventcontroller::class, 'index']);
Route::get('/event/{id}', [eventcontroller::class, 'show']);
Route::post('/availability', [eventcontroller::class, 'checkAvailability']);


