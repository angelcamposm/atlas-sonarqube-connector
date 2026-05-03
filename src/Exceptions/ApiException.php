<?php

declare(strict_types=1);

namespace Atlas\Connectors\SonarQube\Exceptions;

use RuntimeException;
use Psr\Http\Message\ResponseInterface;

/**
 * Exception thrown when the SonarQube API returns an error.
 */
class ApiException extends RuntimeException implements SonarQubeException
{
    public function __construct(
        string $message,
        int $code,
        private readonly ?ResponseInterface $response = null
    ) {
        parent::__construct($message, $code);
    }

    public function getResponse(): ?ResponseInterface
    {
        return $this->response;
    }
}
