<?php

use App\Http\Controllers\TimetableController;
use illuminate\Support\Facades\Route;

Route::get('/timetable', [TimetableController::class, 'index']);