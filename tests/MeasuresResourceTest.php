<?php

declare(strict_types=1);

namespace Atlas\Connectors\SonarQube\Tests;

use Atlas\Connectors\SonarQube\Enums\Metric;
use Atlas\Connectors\SonarQube\Resources\AbstractResource;
use Atlas\Connectors\SonarQube\Resources\MeasuresResource;
use Atlas\Connectors\SonarQube\SonarQubeClient;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\UsesClass;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;

#[CoversClass(MeasuresResource::class)]
#[CoversClass(AbstractResource::class)]
#[UsesClass(SonarQubeClient::class)]
class MeasuresResourceTest extends TestCase
{
    const array DATA = ['component' => ['measures' => [['metric' => 'ncloc', 'value' => '100']]]];

    /**
     * @throws GuzzleException
     */
    public function testGetComponentMeasures(): void
    {
        $data = MeasuresResourceTest::DATA;

        $mock = new MockHandler([
            new Response(200, ["Content-Type" => "application/json"], json_encode($data)),
        ]);

        $handlerStack = HandlerStack::create($mock);
        $client = new SonarQubeClient('https://sonar.example.com', 'token', ['handler' => $handlerStack]);

        $measures = new MeasuresResource($client);
        $response = $measures->getComponentMeasures('my-project', ['ncloc']);

        $this->assertEquals($data, $response);
    }

    /**
     * @throws GuzzleException
     */
    public function testGetComponentMeasuresWithEnum(): void
    {
        $data = MeasuresResourceTest::DATA;

        $mock = new MockHandler([
            new Response(200, ["Content-Type" => "application/json"], json_encode($data)),
        ]);

        $handlerStack = HandlerStack::create($mock);
        $client = new SonarQubeClient('https://sonar.example.com', 'token', ['handler' => $handlerStack]);

        $measures = new MeasuresResource($client);
        $response = $measures->getComponentMeasures('my-project', [Metric::NCLOC]);

        $this->assertEquals($data, $response);
    }

    /**
     * @throws GuzzleException
     */
    public function testGetComponentMeasuresWithDefaultMetrics(): void
    {
        $data = MeasuresResourceTest::DATA;

        $mock = new MockHandler([
            function (RequestInterface $request) use ($data) {
                $query = $request->getUri()->getQuery();
                $this->assertStringContainsString('metricKeys=bugs%2Ccode_smells%2Ccoverage%2Cduplicated_lines_density%2Cncloc%2Csqale_rating%2Calert_status', $query);
                return new Response(200, ['Content-Type' => 'application/json'], json_encode($data));
            },
        ]);

        $handlerStack = HandlerStack::create($mock);
        $client = new SonarQubeClient('https://sonar.example.com', 'token', ['handler' => $handlerStack]);

        $measures = new MeasuresResource($client);
        $response = $measures->getComponentMeasures('my-project');

        $this->assertEquals($data, $response);
    }
}
