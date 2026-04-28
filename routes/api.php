<?php

use App\Http\Controllers\Api\AppointmentApiController;
use Illuminate\Support\Facades\Route;

Route::get('/appointments', [AppointmentApiController::class, 'index'])->name('api.appointments.index');
Route::post('/appointments', [AppointmentApiController::class, 'store'])->name('api.appointments.store');
