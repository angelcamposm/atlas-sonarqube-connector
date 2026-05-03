<?php

declare(strict_types=1);

namespace Atlas\Connectors\SonarQube\Tests;

use Atlas\Connectors\SonarQube\Resources\AbstractResource;
use Atlas\Connectors\SonarQube\Resources\ServerResource;
use Atlas\Connectors\SonarQube\SonarQubeClient;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(ServerResource::class)]
#[CoversClass(AbstractResource::class)]
#[UsesClass(SonarQubeClient::class)]
class ServerResourceTest extends TestCase
{
    public function testGetVersion(): void
    {
        $mock = new MockHandler([
            new Response(200, [], '10.5.1.90531'),
        ]);

        $handlerStack = HandlerStack::create($mock);
        $client = new SonarQubeClient('https://sonar.example.com', 'token', ['handler' => $handlerStack]);

        $server = new ServerResource($client);
        $response = $server->getVersion();

        $this->assertEquals('10.5.1.90531', $response);
    }
}
