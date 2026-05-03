<?php

declare(strict_types=1);

namespace Atlas\Connectors\SonarQube\Tests;

use Atlas\Connectors\SonarQube\Resources\AbstractResource;
use Atlas\Connectors\SonarQube\Resources\LanguagesResource;
use Atlas\Connectors\SonarQube\SonarQubeClient;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(LanguagesResource::class)]
#[CoversClass(AbstractResource::class)]
#[UsesClass(SonarQubeClient::class)]
class LanguagesResourceTest extends TestCase
{
    /**
     * @throws GuzzleException
     */
    public function testList(): void
    {
        $data = [
            'languages' => [
                ['key' => 'php', 'name' => 'PHP'],
                ['key' => 'js', 'name' => 'JavaScript'],
            ]
        ];
        $mock = new MockHandler([
            new Response(200, ["Content-Type" => "application/json"], json_encode($data)),
        ]);

        $handlerStack = HandlerStack::create($mock);
        $client = new SonarQubeClient('https://sonar.example.com', 'token', ['handler' => $handlerStack]);

        $languages = new LanguagesResource($client);
        $response = $languages->list();

        $this->assertEquals($data, $response);
    }
}
