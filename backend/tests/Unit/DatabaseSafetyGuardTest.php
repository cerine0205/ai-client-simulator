<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use RuntimeException;
use Tests\Support\DatabaseSafetyGuard;

class DatabaseSafetyGuardTest extends TestCase
{
    public function test_reject_local_environment(): void
    {
        $databaseSafetyGuard = new DatabaseSafetyGuard();
        $this->expectException(RuntimeException::class);
        $databaseSafetyGuard->ensureTestingEnvironment('local');
    }

    public function test_accept_testing_environment(): void
    {
        $databaseSafetyGuard = new DatabaseSafetyGuard();
        $this->expectNotToPerformAssertions();
        $databaseSafetyGuard->ensureTestingEnvironment('testing');
    }
}
