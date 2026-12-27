<?php

namespace Database\Seeders;

use App\Models\Client;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Client::firstOrCreate(
            [
                'name' => 'Sarah Ahmed'
            ]
        );

        Client::firstOrCreate(
            [
                'name' => 'Omar Khalid'
            ]
        );

        Client::firstOrCreate(
            [
                'name' => 'Nora Ali'
            ]
        );

        Client::firstOrCreate(
            [
                'name' => 'Faisal Hassan'
            ]
        );

        Client::firstOrCreate(
            [
                'name' => 'Reem Abdullah'
            ]
        );

        Client::firstOrCreate(
            [
                'name' => 'Mohammed Saleh'
            ]
        );

        Client::firstOrCreate(
            [
                'name' => 'Layla Ibrahim'
            ]
        );

        Client::firstOrCreate(
            [
                'name' => 'Youssef Hamad'
            ]
        );
    }
}
