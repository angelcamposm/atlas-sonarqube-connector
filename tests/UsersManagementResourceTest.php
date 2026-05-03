<?php

declare(strict_types=1);

namespace Atlas\Connectors\SonarQube\Tests;

use Atlas\Connectors\SonarQube\Resources\AbstractResource;
use Atlas\Connectors\SonarQube\Resources\UsersManagementResource;
use Atlas\Connectors\SonarQube\SonarQubeClient;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(UsersManagementResource::class)]
#[CoversClass(AbstractResource::class)]
#[UsesClass(SonarQubeClient::class)]
class UsersManagementResourceTest extends TestCase
{
    /**
     * @throws GuzzleException
     */
    public function testSearch(): void
    {
        $userData = ['users' => [['login' => 'admin']]];
        $mock = new MockHandler([
            new Response(200, ["Content-Type" => "application/json"], json_encode($userData)),
        ]);

        $handlerStack = HandlerStack::create($mock);
        $client = new SonarQubeClient('https://sonar.example.com', 'token', ['handler' => $handlerStack]);

        $users = new UsersManagementResource($client);
        $response = $users->search(['active' => true]);

        $this->assertEquals($userData, $response);
    }

    /**
     * @throws GuzzleException
     */
    public function testFetch(): void
    {
        $userData = ['login' => 'admin', 'name' => 'Administrator'];
        $mock = new MockHandler([
            new Response(200, ["Content-Type" => "application/json"], json_encode($userData)),
        ]);

        $handlerStack = HandlerStack::create($mock);
        $client = new SonarQubeClient('https://sonar.example.com', 'token', ['handler' => $handlerStack]);

        $users = new UsersManagementResource($client);
        $response = $users->fetch('admin-uuid');

        $this->assertEquals($userData, $response);
    }
}
