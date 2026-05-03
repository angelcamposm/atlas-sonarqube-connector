<?php

declare(strict_types=1);

namespace Atlas\Connectors\SonarQube\Tests;

use Atlas\Connectors\SonarQube\Exceptions\ApiException;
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
#[CoversClass(ApiException::class)]
#[UsesClass(SonarQubeClient::class)]
class ApiExceptionTest extends TestCase
{
    /**
     * @throws GuzzleException
     */
    public function testApiExceptionIsThrownOn500(): void
    {
        $mock = new MockHandler([
            new Response(500, [], 'Internal Server Error'),
        ]);

        $handlerStack = HandlerStack::create($mock);
        $client = new SonarQubeClient('https://sonar.example.com', 'token', ['handler' => $handlerStack]);

        try {
            $client->system()->getHealth();
            $this->fail('ApiException was not thrown');
        } catch (ApiException $e) {
            $this->assertEquals(500, $e->getCode());
            $this->assertStringContainsString('Internal Server Error', $e->getMessage());
            $this->assertInstanceOf(Response::class, $e->getResponse());
        }
    }
}
