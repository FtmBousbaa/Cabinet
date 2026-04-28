<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        $isAdmin = $user->isAdmin();
        $appointmentsQuery = $isAdmin
            ? Appointment::query()->whereRaw('1 = 0')
            : $this->appointmentsQueryFor($user);
        $doctorCount = User::query()->doctors()->count();
        $patientCount = User::query()->patients()->count();

        $stats = $isAdmin
            ? [
                [
                    'label' => __('messages.dashboard.stats.total_users'),
                    'value' => User::query()->count(),
                    'icon' => 'users',
                ],
                [
                    'label' => __('messages.dashboard.stats.admins'),
                    'value' => User::query()->where('role', User::ROLE_ADMIN)->count(),
                    'icon' => 'shield',
                ],
                [
                    'label' => __('messages.dashboard.stats.doctors'),
                    'value' => $doctorCount,
                    'icon' => 'stethoscope',
                ],
                [
                    'label' => __('messages.dashboard.stats.patients'),
                    'value' => $patientCount,
                    'icon' => 'users',
                ],
            ]
            : match ($user->role) {
                User::ROLE_DOCTOR => [
                    [
                        'label' => __('messages.dashboard.stats.total_appointments'),
                        'value' => (clone $appointmentsQuery)->count(),
                        'icon' => 'calendar',
                    ],
                    [
                        'label' => __('messages.dashboard.stats.upcoming'),
                        'value' => (clone $appointmentsQuery)->where('scheduled_at', '>=', now())->count(),
                        'icon' => 'clock',
                    ],
                    [
                        'label' => __('messages.dashboard.stats.unique_patients'),
                        'value' => (clone $appointmentsQuery)->distinct()->count('patient_id'),
                        'icon' => 'users',
                    ],
                    [
                        'label' => __('messages.dashboard.stats.cancelled'),
                        'value' => (clone $appointmentsQuery)->where('status', Appointment::STATUS_CANCELLED)->count(),
                        'icon' => 'cancel',
                    ],
                ],
                default => [
                    [
                        'label' => __('messages.dashboard.stats.total_appointments'),
                        'value' => (clone $appointmentsQuery)->count(),
                        'icon' => 'calendar',
                    ],
                    [
                        'label' => __('messages.dashboard.stats.upcoming'),
                        'value' => (clone $appointmentsQuery)->where('scheduled_at', '>=', now())->count(),
                        'icon' => 'clock',
                    ],
                    [
                        'label' => __('messages.dashboard.stats.your_doctors'),
                        'value' => (clone $appointmentsQuery)->distinct()->count('doctor_id'),
                        'icon' => 'stethoscope',
                    ],
                    [
                        'label' => __('messages.dashboard.stats.cancelled'),
                        'value' => (clone $appointmentsQuery)->where('status', Appointment::STATUS_CANCELLED)->count(),
                        'icon' => 'cancel',
                    ],
                ],
            };

        return view('dashboard', [
            'stats' => $stats,
            'doctorCount' => $doctorCount,
            'patientCount' => $patientCount,
            'viewerRole' => $user->role,
            'pageTitle' => __('messages.dashboard.title'),
            'pageSubtitle' => match ($user->role) {
                User::ROLE_ADMIN => __('messages.dashboard.subtitles.admin'),
                User::ROLE_DOCTOR => __('messages.dashboard.subtitles.doctor'),
                default => __('messages.dashboard.subtitles.patient'),
            },
        ]);
    }

    private function appointmentsQueryFor(User $user): Builder
    {
        return match ($user->role) {
            User::ROLE_DOCTOR => Appointment::query()->where('doctor_id', $user->id),
            default => Appointment::query()->where('patient_id', $user->id),
        };
    }
}
