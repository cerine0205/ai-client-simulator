<?php

namespace Database\Seeders;

use App\Models\Domain;
use Illuminate\Database\Seeder;

class DomainSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Domain::firstOrCreate(
            ['name' => 'Education']
        );
        Domain::firstOrCreate(
            ['name' => 'Healthcare']
        );
        Domain::firstOrCreate(
            ['name' => 'E-Commerce']
        );
        Domain::firstOrCreate(
            ['name' => 'Tourism']
        );
    }
}
