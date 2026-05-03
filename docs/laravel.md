# Using the Atlas SonarQube Connector in Laravel

This tutorial will guide you through integrating the `atlas-sonarqube-connector` into a Laravel application.

## 1. Installation

First, install the package via Composer:

```bash
composer require acamposm/atlas-sonarqube-connector
```

## 2. Configuration

Add your SonarQube credentials to your `.env` file:

```env
SONARQUBE_URL=https://sonarqube.example.com
SONARQUBE_TOKEN=your_api_token_here
```

Next, create a configuration file. You can add this to `config/services.php`:

```php
'sonarqube' => [
    'url' => env('SONARQUBE_URL'),
    'token' => env('SONARQUBE_TOKEN'),
],
```

## 3. Registration in Service Container

To use the client easily throughout your application, register it in a Service Provider. You can use `app/Providers/AppServiceProvider.php` or create a new one.

```php
namespace App\Providers;

use Atlas\Connectors\SonarQube\SonarQubeClient;
use Illuminate\Support:ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(SonarQubeClient::class, function ($app) {
            return new SonarQubeClient(
                config('services.sonarqube.url'),
                config('services.sonarqube.token')
            );
        });
    }
}
```

## 4. Usage

Now you can inject the `SonarQubeClient` into your controllers, jobs, or services.

### Example: Controller Usage

```php
namespace App\Http\Controllers;

use Atlas\Connectors\SonarQube\SonarQubeClient;
use Atlas\Connectors\SonarQube\Enums\Metric;
use Illuminate\Http\JsonResponse;

class SonarQubeController extends Controller
{
    public function __construct(
        protected SonarQubeClient $sonarQube
    ) {}

    public function showProjectMetrics(string $projectKey): JsonResponse
    {
        try {
            $metrics = $this->sonarQube->measures()->getComponentMeasures($projectKey, [
                Metric::NCLOC,
                Metric::COVERAGE,
                Metric::BUGS,
                Metric::CODE_SMELLS,
                Metric::ALERT_STATUS,
            ]);

            return response()->json($metrics);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
```

### Example: Fetching Supported Languages

```php
public function listLanguages(): JsonResponse
{
    $languages = $this->sonarQube->languages()->list();
    
    return response()->json($languages);
}
```

## 5. Error Handling

The package provides custom exceptions. You can handle them specifically in Laravel's `app/Exceptions/Handler.php` or within your try-catch blocks:

```php
use Atlas\Connectors\SonarQube\Exceptions\AuthenticationException;
use Atlas\Connectors\SonarQube\Exceptions\ApiException;

try {
    // ... code
} catch (AuthenticationException $e) {
    // Handle 401 Unauthorized
} catch (ApiException $e) {
    // Handle other API errors
}
```
