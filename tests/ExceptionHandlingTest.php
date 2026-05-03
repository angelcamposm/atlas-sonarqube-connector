<?php

declare(strict_types=1);

namespace Atlas\Connectors\SonarQube\Tests;

use Atlas\Connectors\SonarQube\Exceptions\AuthenticationException;
use Atlas\Connectors\SonarQube\Resources\AbstractResource;
use Atlas\Connectors\SonarQube\Resources\SystemResource;
use Atlas\Connectors\SonarQube\SonarQubeClient;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(SystemResource::class)]
#[CoversClass(AbstractResource::class)]
#[CoversClass(AuthenticationException::class)]
#[UsesClass(SonarQubeClient::class)]
class ExceptionHandlingTest extends TestCase
{
    /**
     * @throws GuzzleException
     */
    public function testAuthenticationExceptionIsThrownOn401(): void
    {
        $mock = new MockHandler([
            new Response(401, [], '{"errors":[{"msg":"Authentication is required"}]}'),
        ]);

        $handlerStack = HandlerStack::create($mock);
        $client = new SonarQubeClient('https://sonar.example.com', 'invalid-token', ['handler' => $handlerStack]);

        $this->expectException(AuthenticationException::class);
        $this->expectExceptionMessage('The provided SonarQube API token is invalid or has expired.');

        $client->system()->getHealth();
    }
}
