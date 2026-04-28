<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password');

        collect([
            [
                'name' => 'Cabinet Admin',
                'email' => 'admin@cabinet.test',
                'role' => User::ROLE_ADMIN,
            ],
            [
                'name' => 'Dr. Sofia Bennett',
                'email' => 'doctor1@cabinet.test',
                'role' => User::ROLE_DOCTOR,
            ],
            [
                'name' => 'Dr. Lucas Moreau',
                'email' => 'doctor2@cabinet.test',
                'role' => User::ROLE_DOCTOR,
            ],
            [
                'name' => 'Dr. Emma Carter',
                'email' => 'doctor3@cabinet.test',
                'role' => User::ROLE_DOCTOR,
            ],
            [
                'name' => 'Alice Martin',
                'email' => 'patient1@cabinet.test',
                'role' => User::ROLE_PATIENT,
            ],
            [
                'name' => 'Noah Dupont',
                'email' => 'patient2@cabinet.test',
                'role' => User::ROLE_PATIENT,
            ],
        ])->each(function (array $user) use ($password): void {
            User::query()->updateOrCreate(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'role' => $user['role'],
                    'email_verified_at' => now(),
                    'password' => $password,
                ],
            );
        });

        User::factory(5)->doctor()->create();
        User::factory(15)->patient()->create();
    }
}
