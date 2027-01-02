<?php

namespace Tests\Support;

use RuntimeException;

class DatabaseSafetyGuard
{
    public function ensureTestingEnvironment(string $environment): void
    {
        if ($environment !== 'testing') {
            throw new RuntimeException('Unsafe environment: expected testing');
        }
    }

    public function ensureTestDatabase(?string $database): void
    {
        if ($database !== 'ai_client_simulator_test') {
            throw new RuntimeException('Incorrect database: expected ai_client_simulator_test');
        }
    }
}
