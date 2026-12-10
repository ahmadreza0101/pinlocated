<?php

use App\Http\Controllers\PlaceController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('places.index'));

Route::resource('places', PlaceController::class)->except(['show']);
