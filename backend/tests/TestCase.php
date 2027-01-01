<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\DB;
use Tests\Support\DatabaseSafetyGuard;

abstract class TestCase extends BaseTestCase
{

    #[\Override]
    protected function setUpTraits(): array
    {
        $databaseSafetyGuard = new DatabaseSafetyGuard();

        $environment = app()->environment();
        $databaseSafetyGuard->ensureTestingEnvironment($environment);

        $database = DB::selectOne('SELECT DATABASE() AS database_name');
        $databaseSafetyGuard->ensureTestDatabase($database->database_name);

        return parent::setUpTraits();
    }
}
