<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        collect([
            [
                'name' => 'General Consultation',
                'description' => 'Primary medical consultation for routine visits and new symptoms.',
            ],
            [
                'name' => 'Follow-up Visit',
                'description' => 'Review appointment after a previous consultation or treatment.',
            ],
            [
                'name' => 'Pediatrics Consultation',
                'description' => 'Medical appointment focused on children and adolescent care.',
            ],
            [
                'name' => 'Cardiology Review',
                'description' => 'Specialized heart health consultation and monitoring session.',
            ],
        ])->each(function (array $service): void {
            Service::query()->updateOrCreate(
                ['name' => $service['name']],
                ['description' => $service['description']],
            );
        });

        Service::factory(8)->create();
    }
}
