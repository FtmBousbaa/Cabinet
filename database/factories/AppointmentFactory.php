<?php

namespace Database\Factories;

use App\Models\Appointment;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Appointment>
 */
class AppointmentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'patient_id' => User::query()->patients()->inRandomOrder()->value('id') ?? User::factory()->patient(),
            'doctor_id' => User::query()->doctors()->inRandomOrder()->value('id') ?? User::factory()->doctor(),
            'service_id' => Service::query()->inRandomOrder()->value('id') ?? Service::factory(),
            'scheduled_at' => fake()->dateTimeBetween('-3 days', '+30 days'),
            'status' => fake()->randomElement(Appointment::statuses()),
        ];
    }
}
