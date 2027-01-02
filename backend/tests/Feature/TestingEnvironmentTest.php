<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class TestingEnvironmentTest extends TestCase
{
    public function test_environment_is_set_to_testing(): void
    {
        $environment = app()->environment();

        $this->assertSame(expected: 'testing', actual: $environment);
    }

    public function test_database_is_set_to_ai_client_simulator_test(): void
    {
        $database = DB::selectOne('SELECT DATABASE() AS database_name');
        $this->assertSame(expected: 'ai_client_simulator_test', actual: $database->database_name);
    }
}
