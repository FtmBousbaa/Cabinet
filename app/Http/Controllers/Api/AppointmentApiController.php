<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAppointmentRequest;
use App\Mail\AppointmentConfirmed;
use App\Models\Appointment;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Mail;

class AppointmentApiController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'data' => Appointment::query()
                ->with(['patient', 'doctor', 'service'])
                ->orderBy('scheduled_at')
                ->get(),
        ]);
    }

    public function store(StoreAppointmentRequest $request): JsonResponse
    {
        $appointment = Appointment::query()->create([
            'patient_id' => $request->integer('patient_id'),
            'doctor_id' => $request->integer('doctor_id'),
            'service_id' => $request->integer('service_id'),
            'scheduled_at' => $request->string('scheduled_at')->toString(),
            'status' => $request->string('status')->toString() ?: Appointment::STATUS_CONFIRMED,
        ]);

        $appointment->load(['patient', 'doctor', 'service']);

        Mail::to($appointment->patient->email)->send(new AppointmentConfirmed($appointment));

        return response()->json([
            'message' => __('messages.api.created'),
            'data' => $appointment,
        ], 201);
    }
}
