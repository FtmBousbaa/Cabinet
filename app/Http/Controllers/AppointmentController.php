<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAppointmentRequest;
use App\Http\Requests\UpdateAppointmentRequest;
use App\Mail\AppointmentConfirmed;
use App\Models\Appointment;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class AppointmentController extends Controller
{
    public function index(Request $request): View
    {
        $this->ensureAppointmentAreaAccess();

        return view('appointments.index', [
            'appointments' => $this->appointmentQuery($request)->get(),
            'patients' => $this->availablePatients($request->user()),
            'doctors' => $this->availableDoctors($request->user()),
            'services' => Service::query()->orderBy('name')->get(),
            'statuses' => Appointment::statuses(),
            'viewerRole' => $request->user()->role,
            'filters' => [
                'search' => $request->string('search')->toString(),
                'date' => $request->string('date')->toString(),
                'status' => $request->string('status')->toString(),
            ],
        ]);
    }

    public function search(Request $request): JsonResponse
    {
        $this->ensureAppointmentAreaAccess();

        $appointments = $this->appointmentQuery($request)->get();

        return response()->json([
            'count' => $appointments->count(),
            'countLabel' => trans_choice('messages.appointments.count', $appointments->count(), [
                'count' => $appointments->count(),
            ]),
            'html' => view('appointments.partials.table', [
                'appointments' => $appointments,
                'viewerRole' => $request->user()->role,
            ])->render(),
        ]);
    }

    public function store(StoreAppointmentRequest $request): RedirectResponse
    {
        $this->ensurePatientCanCreate();

        Appointment::query()->create($this->appointmentPayload($request->validated()));

        return redirect()->route('appointments.index')->with('success', __('messages.appointments.created'));
    }

    public function show(Appointment $appointment): View
    {
        $this->ensureAppointmentAreaAccess();
        $this->ensureUserCanAccess($appointment);

        return view('appointments.show', [
            'appointment' => $appointment->load(['patient', 'doctor', 'service']),
        ]);
    }

    public function edit(Appointment $appointment): View
    {
        $this->ensureDoctorCanManage();
        $this->ensureUserCanAccess($appointment);

        return view('appointments.edit', [
            'appointment' => $appointment->load(['patient', 'doctor', 'service']),
            'patients' => $this->availablePatients(auth()->user()),
            'doctors' => $this->availableDoctors(auth()->user()),
            'services' => Service::query()->orderBy('name')->get(),
            'statuses' => Appointment::statuses(),
        ]);
    }

    public function update(UpdateAppointmentRequest $request, Appointment $appointment): RedirectResponse
    {
        $this->ensureDoctorCanManage();
        $this->ensureUserCanAccess($appointment);

        $previousStatus = $appointment->status;
        $appointment->update($this->appointmentPayload($request->validated(), $appointment));
        $this->sendConfirmationMailIfNeeded($appointment, $previousStatus);

        return redirect()->route('appointments.show', $appointment)->with('success', __('messages.appointments.updated'));
    }

    public function cancel(Appointment $appointment): RedirectResponse
    {
        $this->ensureDoctorCanManage();
        $this->ensureUserCanAccess($appointment);

        $appointment->update([
            'status' => Appointment::STATUS_CANCELLED,
        ]);

        return redirect()->route('appointments.index')->with('success', __('messages.appointments.cancelled'));
    }

    public function updateStatus(Request $request, Appointment $appointment): RedirectResponse
    {
        $this->ensureDoctorCanManage();
        $this->ensureUserCanAccess($appointment);

        $validated = $request->validate([
            'status' => ['required', \Illuminate\Validation\Rule::in(Appointment::statuses())],
        ]);

        $previousStatus = $appointment->status;
        $appointment->update([
            'status' => $validated['status'],
        ]);
        $this->sendConfirmationMailIfNeeded($appointment, $previousStatus);

        return back()->with('success', __('messages.appointments.status_updated'));
    }

    public function destroy(Appointment $appointment): RedirectResponse
    {
        $this->ensureDoctorCanManage();
        $this->ensureUserCanAccess($appointment);

        $appointment->delete();

        return redirect()->route('appointments.index')->with('success', __('messages.appointments.deleted'));
    }

    private function appointmentQuery(Request $request): Builder
    {
        $query = $this->visibleAppointmentsQuery($request->user())
            ->with(['patient', 'doctor', 'service'])
            ->orderBy('scheduled_at');

        $search = trim($request->string('search')->toString());
        $date = $request->string('date')->toString();
        $status = $request->string('status')->toString();

        if ($search !== '') {
            $query->where(function (Builder $innerQuery) use ($search): void {
                $innerQuery
                    ->whereHas('patient', fn (Builder $patientQuery) => $patientQuery->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('doctor', fn (Builder $doctorQuery) => $doctorQuery->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('service', fn (Builder $serviceQuery) => $serviceQuery->where('name', 'like', "%{$search}%"))
                    ->orWhere('status', 'like', "%{$search}%");

                try {
                    $innerQuery->orWhereDate('scheduled_at', Carbon::parse($search)->toDateString());
                } catch (\Throwable) {
                    //
                }
            });
        }

        if ($date !== '') {
            $query->whereDate('scheduled_at', $date);
        }

        if ($status !== '') {
            $query->where('status', $status);
        }

        return $query;
    }

    private function appointmentPayload(array $validated, ?Appointment $appointment = null): array
    {
        $user = auth()->user();
        $defaultStatus = $user->role === User::ROLE_PATIENT
            ? Appointment::STATUS_SCHEDULED
            : Appointment::STATUS_CONFIRMED;

        return [
            'patient_id' => $user->role === User::ROLE_PATIENT ? $user->id : $validated['patient_id'],
            'doctor_id' => $user->role === User::ROLE_DOCTOR ? $user->id : $validated['doctor_id'],
            'service_id' => $validated['service_id'],
            'scheduled_at' => $validated['scheduled_at'],
            'status' => $validated['status'] ?? $appointment?->status ?? $defaultStatus,
        ];
    }

    private function visibleAppointmentsQuery(User $user): Builder
    {
        return match ($user->role) {
            User::ROLE_DOCTOR => Appointment::query()->where('doctor_id', $user->id),
            default => Appointment::query()->where('patient_id', $user->id),
        };
    }

    private function ensureUserCanAccess(Appointment $appointment): void
    {
        $user = auth()->user();

        $canAccess = match ($user->role) {
            User::ROLE_DOCTOR => $appointment->doctor_id === $user->id,
            default => $appointment->patient_id === $user->id,
        };

        if (! $canAccess) {
            throw new ModelNotFoundException();
        }
    }

    private function availablePatients(User $user)
    {
        return match ($user->role) {
            User::ROLE_DOCTOR => User::query()
                ->patients()
                ->whereHas('patientAppointments', fn (Builder $query) => $query->where('doctor_id', $user->id))
                ->orderBy('name')
                ->get(),
            default => User::query()->patients()->whereKey($user->id)->get(),
        };
    }

    private function availableDoctors(User $user)
    {
        return match ($user->role) {
            User::ROLE_PATIENT => User::query()->doctors()->orderBy('name')->get(),
            default => User::query()->doctors()->whereKey($user->id)->get(),
        };
    }

    private function ensureAppointmentAreaAccess(): void
    {
        abort_if(auth()->user()->isAdmin(), 403);
    }

    private function ensurePatientCanCreate(): void
    {
        abort_unless(auth()->user()->isPatient(), 403);
    }

    private function ensureDoctorCanManage(): void
    {
        abort_unless(auth()->user()->isDoctor(), 403);
    }

    private function sendConfirmationMailIfNeeded(Appointment $appointment, string $previousStatus): void
    {
        if ($previousStatus === Appointment::STATUS_CONFIRMED || $appointment->status !== Appointment::STATUS_CONFIRMED) {
            return;
        }

        $appointment->loadMissing(['patient', 'doctor', 'service']);

        Mail::to($appointment->patient->email)->send(new AppointmentConfirmed($appointment));
    }
}
