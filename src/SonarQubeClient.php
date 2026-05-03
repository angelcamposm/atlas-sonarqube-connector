<?php

declare(strict_types=1);

namespace Atlas\Connectors\SonarQube;

use Atlas\Connectors\SonarQube\Resources\AnalysisResource;
use Atlas\Connectors\SonarQube\Resources\LanguagesResource;
use Atlas\Connectors\SonarQube\Resources\MeasuresResource;
use Atlas\Connectors\SonarQube\Resources\ProjectsResource;
use Atlas\Connectors\SonarQube\Resources\ServerResource;
use Atlas\Connectors\SonarQube\Resources\SystemResource;
use Atlas\Connectors\SonarQube\Resources\UsersManagementResource;
use GuzzleHttp\Client;

/**
 * SonarQube API Client
 */
class SonarQubeClient
{
    /**
     * The Guzzle HTTP client instance.
     *
     * @var Client
     */
    public Client $httpClient {
        get {
            return $this->httpClient;
        }
    }

    /**
     * SonarQubeClient constructor.
     *
     * @param string $baseUrl The base URL of the SonarQube instance.
     * @param string $apiToken The API token for authentication.
     * @param array $config Additional Guzzle client configuration.
     */
    public function __construct(
        private string $baseUrl,
        private readonly string $apiToken,
        array $config = []
    ) {
        $this->baseUrl = rtrim($this->baseUrl, '/');

        // Remove /v2 if present to normalize to /api/
        if (str_ends_with($this->baseUrl, '/v2')) {
            $this->baseUrl = substr($this->baseUrl, 0, -3);
        }

        // Add /api if missing
        if (!str_ends_with($this->baseUrl, '/api')) {
            $this->baseUrl .= '/api';
        }

        $this->baseUrl .= '/';

        $this->httpClient = new Client(array_merge([
            'base_uri' => $this->baseUrl,
            'auth' => [$this->apiToken, ''],
            'headers' => [
                'Accept' => 'application/json',
            ],
        ], $config));
    }

    /**
     * Access analysis-related endpoints.
     *
     * @return AnalysisResource
     */
    public function analysis(): AnalysisResource
    {
        return new AnalysisResource($this);
    }

    /**
     * Access language-related endpoints.
     *
     * @return LanguagesResource
     */
    public function languages(): LanguagesResource
    {
        return new LanguagesResource($this);
    }

    /**
     * Access measures and metrics endpoints.
     *
     * @return MeasuresResource
     */
    public function measures(): MeasuresResource
    {
        return new MeasuresResource($this);
    }

    /**
     * Access project management endpoints.
     *
     * @return ProjectsResource
     */
    public function projects(): ProjectsResource
    {
        return new ProjectsResource($this);
    }

    /**
     * Access server-related endpoints.
     *
     * @return ServerResource
     */
    public function server(): ServerResource
    {
        return new ServerResource($this);
    }

    /**
     * Access system-related endpoints.
     *
     * @return SystemResource
     */
    public function system(): SystemResource
    {
        return new SystemResource($this);
    }

    /**
     * Access user management endpoints.
     *
     * @return UsersManagementResource
     */
    public function users(): UsersManagementResource
    {
        return new UsersManagementResource($this);
    }
}
