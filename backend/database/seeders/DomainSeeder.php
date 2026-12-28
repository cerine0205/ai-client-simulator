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
        $domains = require __DIR__ . '/data/domains.php';

        foreach ($domains as $domainName) {
            Domain::firstOrCreate(
                ['name' => $domainName]
            );
        }
    }
}