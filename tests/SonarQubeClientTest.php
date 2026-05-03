<?php

declare(strict_types=1);

namespace Atlas\Connectors\SonarQube\Tests;

use Atlas\Connectors\SonarQube\Resources\AbstractResource;
use Atlas\Connectors\SonarQube\Resources\AnalysisResource;
use Atlas\Connectors\SonarQube\Resources\LanguagesResource;
use Atlas\Connectors\SonarQube\Resources\MeasuresResource;
use Atlas\Connectors\SonarQube\Resources\ProjectsResource;
use Atlas\Connectors\SonarQube\Resources\ServerResource;
use Atlas\Connectors\SonarQube\Resources\SystemResource;
use Atlas\Connectors\SonarQube\Resources\UsersManagementResource;
use Atlas\Connectors\SonarQube\SonarQubeClient;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(SonarQubeClient::class)]
#[UsesClass(SystemResource::class)]
#[UsesClass(AnalysisResource::class)]
#[UsesClass(UsersManagementResource::class)]
#[UsesClass(ProjectsResource::class)]
#[UsesClass(MeasuresResource::class)]
#[UsesClass(LanguagesResource::class)]
#[UsesClass(ServerResource::class)]
#[UsesClass(AbstractResource::class)]
class SonarQubeClientTest extends TestCase
{
    private SonarQubeClient $client;

    protected function setUp(): void
    {
        $this->client = new SonarQubeClient('https://sonarcloud.io', 'some-token');
    }

    public function testClientCanBeInstantiated(): void
    {
        $this->assertInstanceOf(SonarQubeClient::class, $this->client);
    }

    public function testBaseUriIsCorrectlyFormatted(): void
    {
        $this->assertEquals('https://sonarcloud.io/api/', $this->client->httpClient->getConfig('base_uri')->__toString());

        $clientWithV2 = new SonarQubeClient('https://sonarcloud.io/api/v2', 'token');
        $this->assertEquals('https://sonarcloud.io/api/', $clientWithV2->httpClient->getConfig('base_uri')->__toString());
    }

    public function testCanAccessAnalysisResource(): void
    {
        $this->assertInstanceOf(AnalysisResource::class, $this->client->analysis());
    }

    public function testCanAccessLanguagesResource(): void
    {
        $this->assertInstanceOf(LanguagesResource::class, $this->client->languages());
    }

    public function testCanAccessMeasuresResource(): void
    {
        $this->assertInstanceOf(MeasuresResource::class, $this->client->measures());
    }

    public function testCanAccessProjectsResource(): void
    {
        $this->assertInstanceOf(ProjectsResource::class, $this->client->projects());
    }

    public function testCanAccessServerResource(): void
    {
        $this->assertInstanceOf(ServerResource::class, $this->client->server());
    }

    public function testCanAccessSystemResource(): void
    {
        $this->assertInstanceOf(SystemResource::class, $this->client->system());
    }

    public function testCanAccessUsersResource(): void
    {
        $this->assertInstanceOf(UsersManagementResource::class, $this->client->users());
    }

    public function testCanGetHttpClient(): void
    {
        $this->assertInstanceOf(\GuzzleHttp\Client::class, $this->client->httpClient);
    }
}
