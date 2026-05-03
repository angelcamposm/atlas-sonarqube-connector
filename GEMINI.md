# SonarQube Connector for Atlas

This project is a PHP connector for the SonarQube API, supporting both stable v1 endpoints and emerging v2 endpoints.

## Technical Stack
- **PHP:** ^8.5 (using Property Hooks and other modern features)
- **HTTP Client:** Guzzle ^7.8
- **Testing:** PHPUnit ^11.0
- **Static Analysis:** PHPStan ^2.0 (Level 5+)

## Architecture
The connector follows a **Resource-based architecture**. The `SonarQubeClient` acts as the main entry point, providing access to specialized resource classes:

- `SystemResource`: Health, liveness, and system-wide configurations.
- `AnalysisResource`: Scanner engine and version metadata.
- `UsersManagementResource`: User search and management (v2).
- `ProjectsResource`: Project searching and management (v1).
- `MeasuresResource`: Retrieval of component metrics and measures (v1).
- `LanguagesResource`: Retrieval of supported programming languages (v1).
- `ServerResource`: Retrieval of server version (v1).

### Exceptions
- `SonarQubeException`: Base interface for all package exceptions.
- `AuthenticationException`: Thrown when API token is invalid (401).
- `ApiException`: Thrown for other API errors (400, 403, 404, 500), includes the response.

### Enums
- `Metric`: Backed enum for standard SonarQube metrics (e.g., `Metric::BUGS`, `Metric::COVERAGE`).

### Adding New Resources
1. Create a new class in `src/Resources/` extending `AbstractResource`.
2. Add a corresponding accessor method in `SonarQubeClient`.
3. Ensure all new methods are covered by tests using Guzzle's `MockHandler`.

## Conventions & Standards
- **Strict Typing:** All files must declare `strict_types=1`.
- **Namespacing:** PSR-4 under `Atlas\Connectors\SonarQube`.
- **Documentation:** All public methods and properties must have comprehensive PHPDoc blocks.
- **Property Hooks:** Prefer PHP 8.5 property hooks for public read-only properties (like `httpClient`).

## API Versioning Strategy
The client normalizes the base URL to the root `/api/` path.
- **v1 Endpoints:** Called directly (e.g., `projects/search`).
- **v2 Endpoints:** Must be prefixed with `v2/` in the resource class (e.g., `v2/system/health`).

## Development Workflow
### Testing
100% code coverage is a project requirement.
- Use `PHPUnit\Framework\Attributes\CoversClass` and `UsesClass` in all test files.
- Run tests: `./vendor/bin/phpunit`

### Static Analysis
Always verify changes with PHPStan before committing.
- Run analysis: `./vendor/bin/phpstan analyse`

## SonarQube Integration
For full SonarQube reporting, use the following properties in your `sonar-project.properties`:
- `sonar.php.coverage.reportPaths=build/logs/clover.xml`
- `sonar.php.tests.reportPath=build/logs/junit.xml`
