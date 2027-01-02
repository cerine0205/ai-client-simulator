<?php

namespace Tests\Unit;

use Override;
use PHPUnit\Framework\TestCase;
use RuntimeException;
use Tests\Support\DatabaseSafetyGuard;

class DatabaseSafetyGuardTest extends TestCase
{
    private DatabaseSafetyGuard $databaseSafetyGuard;

    #[Override]
    protected function setUp(): void
    {
        parent::setUp();
        $this->databaseSafetyGuard = new DatabaseSafetyGuard();
    }

    public function test_reject_local_environment(): void
    {
        $this->expectException(RuntimeException::class);
        $this->databaseSafetyGuard->ensureTestingEnvironment('local');
    }

    public function test_accept_testing_environment(): void
    {
        $this->expectNotToPerformAssertions();
        $this->databaseSafetyGuard->ensureTestingEnvironment('testing');
    }

    public function test_accept_test_database(): void
    {
        $this->expectNotToPerformAssertions();

        $this->databaseSafetyGuard->ensureTestDatabase('ai_client_simulator_test');
    }

    public function test_reject_local_database(): void
    {
        $this->expectException(RuntimeException::class);
        $this->databaseSafetyGuard->ensureTestDatabase('ai_client_simulator');
    }

    public function test_reject_null_database(): void
    {
        $this->expectException(RuntimeException::class);
        $this->databaseSafetyGuard->ensureTestDatabase(null);
    }
}
