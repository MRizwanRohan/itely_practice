<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FormServiceSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $services = [
            [
                'name' => 'Contact Service',
                'slug' => 'contact',
                'content' => 'Contact form service for general enquiries.',
                'image' => null,
            ],
            [
                'name' => 'Booking Service',
                'slug' => 'booking',
                'content' => 'Booking form service for appointments and reservations.',
                'image' => null,
            ],
            [
                'name' => 'Courier Service',
                'slug' => 'courier',
                'content' => 'Courier booking and pickup service.',
                'image' => null,
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(['slug' => $service['slug']], $service);
        }
    }
}
