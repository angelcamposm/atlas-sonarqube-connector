<?php

declare(strict_types=1);

namespace Atlas\Connectors\SonarQube\Tests;

use Atlas\Connectors\SonarQube\Resources\AbstractResource;
use Atlas\Connectors\SonarQube\Resources\SystemResource;
use Atlas\Connectors\SonarQube\SonarQubeClient;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(SystemResource::class)]
#[CoversClass(AbstractResource::class)]
#[UsesClass(SonarQubeClient::class)]
class SystemResourceTest extends TestCase
{
    public function testGetHealth(): void
    {
        $mock = new MockHandler([
            new Response(200, ["Content-Type" => "application/json"], json_encode(['status' => 'GREEN'])),
        ]);

        $handlerStack = HandlerStack::create($mock);
        $client = new SonarQubeClient('https://sonar.example.com', 'token', ['handler' => $handlerStack]);

        $system = new SystemResource($client);
        $response = $system->getHealth();

        $this->assertEquals(['status' => 'GREEN'], $response);
    }

    public function testGetLiveness(): void
    {
        $mock = new MockHandler([
            new Response(200, ["Content-Type" => "application/json"], json_encode(['status' => 'UP'])),
        ]);

        $handlerStack = HandlerStack::create($mock);
        $client = new SonarQubeClient('https://sonar.example.com', 'token', ['handler' => $handlerStack]);

        $system = new SystemResource($client);
        $response = $system->getLiveness();

        $this->assertEquals(['status' => 'UP'], $response);
    }
}
