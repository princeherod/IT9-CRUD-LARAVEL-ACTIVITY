<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WorkoutController;

Route::get('/', function () {
    return redirect()->route('workouts.index');
});

Route::resource('workouts', WorkoutController::class);