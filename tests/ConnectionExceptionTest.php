<?php

declare(strict_types=1);

namespace Atlas\Connectors\SonarQube\Tests;

use Atlas\Connectors\SonarQube\Resources\AbstractResource;
use Atlas\Connectors\SonarQube\Resources\SystemResource;
use Atlas\Connectors\SonarQube\SonarQubeClient;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Request;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(SystemResource::class)]
#[CoversClass(AbstractResource::class)]
#[UsesClass(SonarQubeClient::class)]
class ConnectionExceptionTest extends TestCase
{
    /**
     * @throws GuzzleException
     */
    public function testConnectExceptionIsReThrown(): void
    {
        $mock = new MockHandler([
            new ConnectException('Connection Error', new Request('GET', 'test')),
        ]);

        $handlerStack = HandlerStack::create($mock);
        $client = new SonarQubeClient('https://sonar.example.com', 'token', ['handler' => $handlerStack]);

        $this->expectException(ConnectException::class);
        $this->expectExceptionMessage('Connection Error');

        $client->system()->getHealth();
    }
}
