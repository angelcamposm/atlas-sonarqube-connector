<?php

declare(strict_types=1);

namespace Atlas\Connectors\SonarQube\Tests;

use Atlas\Connectors\SonarQube\Resources\AbstractResource;
use Atlas\Connectors\SonarQube\Resources\ProjectsResource;
use Atlas\Connectors\SonarQube\SonarQubeClient;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(ProjectsResource::class)]
#[CoversClass(AbstractResource::class)]
#[UsesClass(SonarQubeClient::class)]
class ProjectsResourceTest extends TestCase
{
    public function testSearch(): void
    {
        $data = ['components' => [['key' => 'my-project']]];
        $mock = new MockHandler([
            new Response(200, ["Content-Type" => "application/json"], json_encode($data)),
        ]);

        $handlerStack = HandlerStack::create($mock);
        $client = new SonarQubeClient('https://sonar.example.com', 'token', ['handler' => $handlerStack]);

        $projects = new ProjectsResource($client);
        $response = $projects->search(['q' => 'my-project']);

        $this->assertEquals($data, $response);
    }
}
