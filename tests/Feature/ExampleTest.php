<?php

namespace Tests\Feature;

use App\Mail\AppointmentConfirmed;
use App\Models\Appointment;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_is_available(): void
    {
        $this->get('/')->assertOk();
    }

    public function test_login_page_is_available(): void
    {
        $this->get(route('login'))->assertOk();
    }

    public function test_selected_locale_is_kept_before_and_after_authentication(): void
    {
        $user = User::factory()->patient()->create();

        $this->from(route('home'))
            ->get(route('locale.switch', 'fr'))
            ->assertRedirect(route('home'));

        $this->assertSame('fr', session('locale'));

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Tableau de bord');

        $this->post(route('logout'))
            ->assertRedirect(route('home'));

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Se connecter');
    }

    public function test_dashboard_redirects_guests_to_login(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_view_dashboard(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk();
    }

    public function test_authenticated_user_can_view_appointments_page(): void
    {
        $user = User::factory()->patient()->create();

        $this->actingAs($user)
            ->get(route('appointments.index'))
            ->assertOk();
    }

    public function test_patient_only_sees_their_own_appointments(): void
    {
        $patient = User::factory()->patient()->create(['name' => 'Patient One']);
        $otherPatient = User::factory()->patient()->create(['name' => 'Patient Two']);
        $doctor = User::factory()->doctor()->create();
        $service = Service::factory()->create();

        Appointment::factory()->create([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'service_id' => $service->id,
        ]);

        Appointment::factory()->create([
            'patient_id' => $otherPatient->id,
            'doctor_id' => $doctor->id,
            'service_id' => $service->id,
        ]);

        $this->actingAs($patient)
            ->get(route('appointments.index'))
            ->assertOk()
            ->assertSee('Patient One')
            ->assertDontSee('Patient Two');
    }

    public function test_admin_can_access_user_management(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('users.index'))
            ->assertOk();
    }

    public function test_admin_cannot_access_appointments_area(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('appointments.index'))
            ->assertForbidden();
    }

    public function test_doctor_only_sees_their_own_patients(): void
    {
        $doctor = User::factory()->doctor()->create();
        $otherDoctor = User::factory()->doctor()->create();
        $patientOne = User::factory()->patient()->create(['name' => 'Patient One']);
        $patientTwo = User::factory()->patient()->create(['name' => 'Patient Two']);
        $service = Service::factory()->create();

        Appointment::factory()->create([
            'patient_id' => $patientOne->id,
            'doctor_id' => $doctor->id,
            'service_id' => $service->id,
        ]);

        Appointment::factory()->create([
            'patient_id' => $patientTwo->id,
            'doctor_id' => $otherDoctor->id,
            'service_id' => $service->id,
        ]);

        $this->actingAs($doctor)
            ->get(route('appointments.index'))
            ->assertOk()
            ->assertSee('Patient One')
            ->assertDontSee('Patient Two');
    }

    public function test_doctor_cannot_access_user_management(): void
    {
        $doctor = User::factory()->doctor()->create();

        $this->actingAs($doctor)
            ->get(route('users.index'))
            ->assertForbidden();
    }

    public function test_patient_cannot_access_user_management(): void
    {
        $patient = User::factory()->patient()->create();

        $this->actingAs($patient)
            ->get(route('users.index'))
            ->assertForbidden();
    }

    public function test_patient_cannot_open_someone_elses_appointment(): void
    {
        $patient = User::factory()->patient()->create();
        $otherPatient = User::factory()->patient()->create();
        $doctor = User::factory()->doctor()->create();
        $service = Service::factory()->create();

        $foreignAppointment = Appointment::factory()->create([
            'patient_id' => $otherPatient->id,
            'doctor_id' => $doctor->id,
            'service_id' => $service->id,
        ]);

        $this->actingAs($patient)
            ->get(route('appointments.show', $foreignAppointment))
            ->assertNotFound();
    }

    public function test_patient_can_create_appointment_with_simplified_workflow(): void
    {
        Mail::fake();

        $patient = User::factory()->patient()->create();
        $doctor = User::factory()->doctor()->create();
        $service = Service::factory()->create();

        $this->actingAs($patient)
            ->post(route('appointments.store'), [
                'doctor_id' => $doctor->id,
                'service_id' => $service->id,
                'scheduled_at' => now()->addDay()->format('Y-m-d H:i:s'),
            ])
            ->assertRedirect(route('appointments.index'));

        $this->assertDatabaseHas('appointments', [
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'service_id' => $service->id,
            'status' => Appointment::STATUS_SCHEDULED,
        ]);

        Mail::assertNothingSent();
    }

    public function test_patient_cannot_create_appointment_for_today(): void
    {
        Mail::fake();

        $patient = User::factory()->patient()->create();
        $doctor = User::factory()->doctor()->create();
        $service = Service::factory()->create();

        $this->actingAs($patient)
            ->from(route('appointments.index'))
            ->post(route('appointments.store'), [
                'doctor_id' => $doctor->id,
                'service_id' => $service->id,
                'scheduled_at' => now()->format('Y-m-d H:i:s'),
            ])
            ->assertRedirect(route('appointments.index'))
            ->assertSessionHasErrors('scheduled_at');
    }

    public function test_doctor_can_update_status_from_dashboard(): void
    {
        Mail::fake();

        $doctor = User::factory()->doctor()->create();
        $patient = User::factory()->patient()->create();
        $service = Service::factory()->create();
        $appointment = Appointment::factory()->create([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'service_id' => $service->id,
            'status' => Appointment::STATUS_SCHEDULED,
        ]);

        $this->actingAs($doctor)
            ->patch(route('appointments.status', $appointment), [
                'status' => Appointment::STATUS_CONFIRMED,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('appointments', [
            'id' => $appointment->id,
            'status' => Appointment::STATUS_CONFIRMED,
        ]);

        Mail::assertSent(AppointmentConfirmed::class, function (AppointmentConfirmed $mail) use ($patient, $appointment) {
            return $mail->hasTo($patient->email) && $mail->appointment->is($appointment);
        });
    }

    public function test_doctor_does_not_resend_confirmation_for_already_confirmed_appointment(): void
    {
        Mail::fake();

        $doctor = User::factory()->doctor()->create();
        $patient = User::factory()->patient()->create();
        $service = Service::factory()->create();
        $appointment = Appointment::factory()->create([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'service_id' => $service->id,
            'status' => Appointment::STATUS_CONFIRMED,
        ]);

        $this->actingAs($doctor)
            ->patch(route('appointments.status', $appointment), [
                'status' => Appointment::STATUS_CONFIRMED,
            ])
            ->assertRedirect();

        Mail::assertNothingSent();
    }

    public function test_patient_cannot_update_status(): void
    {
        $doctor = User::factory()->doctor()->create();
        $patient = User::factory()->patient()->create();
        $service = Service::factory()->create();
        $appointment = Appointment::factory()->create([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'service_id' => $service->id,
            'status' => Appointment::STATUS_SCHEDULED,
        ]);

        $this->actingAs($patient)
            ->patch(route('appointments.status', $appointment), [
                'status' => Appointment::STATUS_CONFIRMED,
            ])
            ->assertForbidden();
    }

    public function test_patient_cannot_edit_appointment(): void
    {
        $doctor = User::factory()->doctor()->create();
        $patient = User::factory()->patient()->create();
        $service = Service::factory()->create();
        $appointment = Appointment::factory()->create([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'service_id' => $service->id,
        ]);

        $this->actingAs($patient)
            ->get(route('appointments.edit', $appointment))
            ->assertForbidden();
    }

    public function test_doctor_cannot_create_appointment(): void
    {
        Mail::fake();

        $doctor = User::factory()->doctor()->create();
        $service = Service::factory()->create();

        $this->actingAs($doctor)
            ->post(route('appointments.store'), [
                'service_id' => $service->id,
                'scheduled_at' => now()->addDay()->format('Y-m-d H:i:s'),
            ])
            ->assertForbidden();
    }
}
