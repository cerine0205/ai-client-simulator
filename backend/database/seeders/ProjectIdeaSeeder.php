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
        $projectIdeas = require __DIR__ . '/data/project_ideas.php';

        foreach ($projectIdeas as $projectIdeaName => $projectIdeaInfo) {

            $domainId = Domain::where('name', $projectIdeaInfo['domain'])->firstOrFail()->id;
            $clientId = Client::where('name', $projectIdeaInfo['client'])->firstOrFail()->id;
            ProjectIdea::updateOrCreate(
                [
                    'name' => $projectIdeaName
                ],
                [
                    'description' => $projectIdeaInfo['description'],
                    'domain_id' => $domainId,
                    'client_id' => $clientId
                ]
            );
        }
    }
}