# AI Client Simulator — Backend

## Testing Environment Setup

The backend uses PHPUnit and a dedicated MySQL testing database to ensure that automated tests remain isolated from development data.

### 1. Install Dependencies

From the repository root:

```bash
cd backend
composer install
```

### 2. Create the Testing Database

Ensure that MySQL is running and create a separate database named:

```text
ai_client_simulator_test
```

Never use the development or production database for automated testing.

A development database is not required to run the current environment and safety guard tests. The testing database can be empty, as these tests do not require migrations or seeded data.

Create a dedicated MySQL user with privileges restricted to the testing database. Do not use the root account for automated testing.

### 3. Configure the Testing Environment

Create a `.env.testing` file by copying `.env.example`.

For Windows PowerShell:

```powershell
Copy-Item .env.example .env.testing
```

Update the following settings according to your local MySQL configuration:

```dotenv
APP_ENV=testing

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ai_client_simulator_test
DB_USERNAME=ai_simulator_tester
DB_PASSWORD=your_password
```

Do not overwrite an existing `.env.testing` file or commit database credentials to the repository.

### 4. Generate an Application Key

Generate a separate application key for the testing environment:

```bash
php artisan key:generate --env=testing
```

### 5. Clear the Configuration Cache

```bash
php artisan config:clear
```

### 6. Verify Git Exclusion

Ensure that `.env.testing` is excluded from Git tracking:

```bash
git check-ignore .env.testing
```

The testing environment file contains local configuration and must not be committed.

### 7. Verify the Testing Environment

Run the environment verification tests:

```bash
php artisan test --filter TestingEnvironmentTest
```

Expected result:

- 2 tests passed
- 2 assertions

## Database Safety Guard

The project implements a fail-closed database safety mechanism to prevent automated database tests from accidentally modifying development data.

The `DatabaseSafetyGuard` validates:

- The application environment must be `testing`.
- The active database must be `ai_client_simulator_test`.

The guard verifies the actual database connection rather than relying only on configuration values.

These checks are performed in the base `TestCase` before Laravel initializes its testing traits, including `RefreshDatabase`.

If either condition fails, a `RuntimeException` is thrown and test execution is stopped.

### Guard Unit Tests

```bash
php artisan test --filter DatabaseSafetyGuardTest
```

The unit tests cover:

- Rejection of the local environment.
- Acceptance of the testing environment.
- Acceptance of the designated testing database.
- Rejection of the development database name.
- Rejection of a null database name.

Expected result:

- 5 tests passed
- 3 assertions

### Safety Guard Integration Verification

To verify database rejection safely:

1. Create an empty temporary MySQL database named `ai_client_simulator_guard_probe`.
2. Use a separate temporary MySQL account with access only to the probe database for this verification.
3. Temporarily update `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` in `.env.testing` to use the probe database and its dedicated account.
4. Keep `APP_ENV` set to `testing`.
5. Run `TestingEnvironmentTest` without using database-resetting traits.

Expected result:

```text
Incorrect database: expected ai_client_simulator_test
Tests: 2 failed (0 assertions)
```

This failure is intentional and confirms that the guard rejects an unauthorized database before the test methods execute.

After verification, restore the original testing database name and credentials, then rerun the environment verification tests.

Clear the configuration cache whenever the testing database configuration is changed or restored.

### Safety Notes

- Never use the development or production database to verify rejection.
- Never commit `.env.testing`, application keys, or database credentials.
- Use a dedicated MySQL user with permissions limited to the testing database.
- The safety guard protects the Laravel test lifecycle. It does not protect standalone Artisan database commands or arbitrary database connections.