# AGENTS.md - Development Guidelines for siscontrolasistencia

## Project Overview

This is a Laravel 13 application with PHP 8.3+ and Vite/TailwindCSS v4 for the frontend. The project is an attendance control system.

---

## Build / Lint / Test Commands

### PHP (Backend)

```bash
# Run all tests
composer test
php artisan test

# Run single test (filter by name)
php artisan test --filter=UserTest
php artisan test --filter="UserTest::it_can_create_user"

# Run specific test suite
php artisan test --testsuite=Unit
php artisan test --testsuite=Feature

# Run tests with coverage
php artisan test --coverage

# Format code (Laravel Pint)
./vendor/bin/pint
./vendor/bin/pint --test  # Check without fixing

# Run static analysis
./vendor/bin/phpstan analyse
```

### JavaScript (Frontend)

```bash
# Install dependencies
npm install

# Build for production
npm run build

# Run development server with hot reload
npm run dev
```

### Full Development Environment

```bash
# Setup fresh project
composer setup

# Run full dev environment (PHP server + queue + logs + Vite)
composer run dev
```

---

## Code Style Guidelines

### PHP Conventions

- **PHP Version**: 8.3+ required
- **Code Formatter**: Laravel Pint (PSR-12 compliant)
- **Testing Framework**: Pest PHP
- **Static Analysis**: PHPStan

### Naming Conventions

- **Classes**: `PascalCase` (e.g., `UserController`, `AttendanceService`)
- **Methods**: `camelCase` (e.g., `getUserAttendance()`, `markAsPresent()`)
- **Variables**: `camelCase` (e.g., `$userId`, `$attendanceRecord`)
- **Constants**: `UPPER_SNAKE_CASE` (e.g., `MAX_ATTENDANCE_HOURS`)
- **Database Tables**: `snake_case` plural (e.g., `users`, `attendance_records`)
- **Database Columns**: `snake_case` (e.g., `created_at`, `user_id`)

### Imports

- Use fully qualified class names or explicit imports
- Group imports: `extend` first, then `implement`, then regular imports
- Sort alphabetically within groups

```php
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
```

### Error Handling

- Use Laravel's exception handling (`App\Exceptions\Handler`)
- Return consistent JSON responses for API endpoints
- Use `try/catch` for operations that may fail externally

```php
try {
    $result = $service->process($data);
} catch (AttendanceException $e) {
    return response()->json(['error' => $e->getMessage()], 422);
}
```

### Types

- Use PHP 8 typed properties and return types
- Use `?Type` for nullable types
- Prefer union types where appropriate

```php
public function getAttendance(int $userId): ?Attendance
{
    return Attendance::where('user_id', $userId)->first();
}
```

---

## Project Structure

```
app/
├── Http/
│   └── Controllers/    # API/Controller logic
├── Models/              # Eloquent models
├── Providers/          # Service providers
└── ...

database/
├── factories/          # Model factories
├── migrations/        # Database migrations
└── seeders/           # Seeders

tests/
├── Feature/           # Feature tests
└── Unit/              # Unit tests
```

---

## Best Practices

1. **Migrations**: Always use migrations for database changes
2. **Models**: Use Eloquent relationships for data associations
3. **Controllers**: Keep controllers thin; delegate logic to services
4. **Testing**: Write tests alongside features (TDD recommended)
5. **Environment**: Use `.env` for configuration; never commit secrets
6. **Frontend**: Use Vite for asset bundling with TailwindCSS v4
