<?php

declare(strict_types=1);

namespace Atlas\Connectors\SonarQube\Tests;

use Atlas\Connectors\SonarQube\Resources\AbstractResource;
use Atlas\Connectors\SonarQube\Resources\AnalysisResource;
use Atlas\Connectors\SonarQube\SonarQubeClient;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(AnalysisResource::class)]
#[CoversClass(AbstractResource::class)]
#[UsesClass(SonarQubeClient::class)]
class AnalysisResourceTest extends TestCase
{
    /**
     * @throws GuzzleException
     */
    public function testGetVersion(): void
    {
        $mock = new MockHandler([
            new Response(200, [], '10.5.0.12345'),
        ]);

        $handlerStack = HandlerStack::create($mock);
        $client = new SonarQubeClient('https://sonar.example.com', 'token', ['handler' => $handlerStack]);

        $analysis = new AnalysisResource($client);
        $response = $analysis->getVersion();

        $this->assertEquals('10.5.0.12345', $response);
    }
}
