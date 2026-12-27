<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Domain;
use App\Models\ProjectIdea;
use Illuminate\Database\Seeder;

class ProjectIdeaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ProjectIdea::updateOrCreate(
            [
                'name' => 'Online Learning Platform'
            ],
            [
                'description' => 'A web platform that provides students with an organized and accessible online learning experience.',
                'domain_id' => Domain::where('name', 'Education')->value('id'),
                'client_id' => Client::where('name', 'Sarah Ahmed')->value('id')
            ]
        );

        ProjectIdea::updateOrCreate(
            [
                'name' => 'Student Attendance System'
            ],
            [
                'description' => 'A system that helps educational institutions manage and monitor student attendance efficiently.',
                'domain_id' => Domain::where('name', 'Education')->value('id'),
                'client_id' => Client::where('name', 'Sarah Ahmed')->value('id')
            ]
        );

        ProjectIdea::updateOrCreate(
            [
                'name' => 'Library Management System'
            ],
            [
                'description' => 'A system that simplifies library operations and improves access to educational resources.',
                'domain_id' => Domain::where('name', 'Education')->value('id'),
                'client_id' => Client::where('name', 'Omar Khalid')->value('id')
            ]
        );

        ProjectIdea::updateOrCreate(
            [
                'name' => 'Clinic Appointment System'
            ],
            [
                'description' => 'A system that improves the appointment management process for patients and healthcare providers.',
                'domain_id' => Domain::where('name', 'Healthcare')->value('id'),
                'client_id' => Client::where('name', 'Nora Ali')->value('id')
            ]
        );

        ProjectIdea::updateOrCreate(
            [
                'name' => 'Patient Records System'
            ],
            [
                'description' => 'A system that helps healthcare providers organize and manage patient information efficiently.',

                'domain_id' => Domain::where('name', 'Healthcare')->value('id'),
                'client_id' => Client::where('name', 'Nora Ali')->value('id')
            ]
        );

        ProjectIdea::updateOrCreate(
            [
                'name' => 'Medication Management System'
            ],
            [
                'description' => 'A system that helps patients organize their medications and manage their treatment schedules.',
                'domain_id' => Domain::where('name', 'Healthcare')->value('id'),
                'client_id' => Client::where('name', 'Faisal Hassan')->value('id')
            ]

        );

        ProjectIdea::updateOrCreate(

            ['name' => 'Online Store'],
            [
                'description' => 'An e-commerce platform that provides customers with a convenient online shopping experience.',
                'domain_id' => Domain::where('name', 'E-Commerce')->value('id'),
                'client_id' => Client::where('name', 'Reem Abdullah')->value('id')
            ]
        );

        ProjectIdea::updateOrCreate(
            [
                'name' => 'Inventory Management System'
            ],
            [
                'description' => 'A system that helps businesses organize their inventory and manage product availability.',
                'domain_id' => Domain::where('name', 'E-Commerce')->value('id'),
                'client_id' => Client::where('name', 'Reem Abdullah')->value('id')
            ]
        );

        ProjectIdea::updateOrCreate(
            [
                'name' => 'Order Tracking System'
            ],
            [
                'description' => 'A system that improves order visibility and helps businesses and customers monitor order progress.',
                'domain_id' => Domain::where('name', 'E-Commerce')->value('id'),
                'client_id' => Client::where('name', 'Mohammed Saleh')->value('id')
            ]
        );

        ProjectIdea::updateOrCreate(
            [
                'name' => 'Trip Booking System'
            ],
            [
                'description' => 'A platform that helps travelers discover and book organized tourism trips.',
                'domain_id' => Domain::where('name', 'Tourism')->value('id'),
                'client_id' => Client::where('name', 'Layla Ibrahim')->value('id')
            ]
        );

        ProjectIdea::updateOrCreate(
            [
                'name' => 'Tour Guide Booking Platform'
            ],
            [
                'description' => 'A platform that connects tourists with local tour guides to enhance their travel experiences.',
                'domain_id' => Domain::where('name', 'Tourism')->value('id'),
                'client_id' => Client::where('name', 'Layla Ibrahim')->value('id')
            ]
        );

        ProjectIdea::updateOrCreate(
            [
                'name' => 'Travel Itinerary Planner'
            ],
            [
                'description' => 'A system that helps travelers organize their destinations and plan personalized travel itineraries.',
                'domain_id' => Domain::where('name', 'Tourism')->value('id'),
                'client_id' => Client::where('name', 'Youssef Hamad')->value('id')
            ]
        );
    }
}
