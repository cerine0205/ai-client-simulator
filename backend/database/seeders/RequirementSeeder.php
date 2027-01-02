<?php

namespace Database\Seeders;

use App\Models\ProjectIdea;
use App\Models\Requirement;
use Illuminate\Database\Seeder;

class RequirementSeeder extends Seeder
{

    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $requirementsByIdea = require __DIR__ . '/data/requirements.php';

        foreach ($requirementsByIdea as $projectIdeaName => $ideaRequirements) {

            $projectIdeaId = ProjectIdea::where('name', $projectIdeaName)->firstOrFail()->id;

            foreach ($ideaRequirements as $requirement) {

                Requirement::updateOrCreate(
                    [
                        'title' => $requirement['title'],
                        'project_idea_id' => $projectIdeaId
                    ],
                    ['description' => $requirement['description']]
                );
            }
        }
    }
}