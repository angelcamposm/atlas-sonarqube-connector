<?php

declare(strict_types=1);

namespace Atlas\Connectors\SonarQube\Resources;

use Atlas\Connectors\SonarQube\Exceptions\ApiException;
use Atlas\Connectors\SonarQube\Exceptions\AuthenticationException;
use Atlas\Connectors\SonarQube\SonarQubeClient;
use GuzzleHttp\Exception\ClientException;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Exception\ServerException;

abstract class AbstractResource
{
    public function __construct(
        protected SonarQubeClient $client
    ) {
    }

    /**
     * Perform an HTTP request and handle exceptions.
     *
     * @param string $method
     * @param string $uri
     * @param array $options
     *
     * @return array|string
     *
     * @throws GuzzleException|ApiException|AuthenticationException
     */
    protected function request(string $method, string $uri, array $options = []): array|string
    {
        try {
            $response = $this->client->httpClient->request($method, $uri, $options);
            $contents = $response->getBody()->getContents();

            if (str_contains($response->getHeaderLine('Content-Type'), 'application/json')) {
                return json_decode($contents, true);
            }

            return $contents;
        } catch (GuzzleException $e) {
            throw $this->handleException($e);
        }
    }

    /**
     * Handle API exceptions.
     *
     * @param GuzzleException $exception
     *
     * @return ApiException|AuthenticationException|GuzzleException
     */
    protected function handleException(GuzzleException $exception): GuzzleException|ApiException|AuthenticationException
    {
        if ($exception instanceof ClientException && $exception->getResponse()->getStatusCode() === 401) {
            return AuthenticationException::invalidToken();
        }

        if ($exception instanceof ClientException || $exception instanceof ServerException) {
            /**
             * @var ClientException|ServerException $exception
             */
            return new ApiException(
                $exception->getMessage(),
                $exception->getResponse()->getStatusCode(),
                $exception->getResponse()
            );
        }

        return $exception;
    }
}
