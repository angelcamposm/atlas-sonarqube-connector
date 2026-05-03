<?php

declare(strict_types=1);

namespace Atlas\Connectors\SonarQube\Exceptions;

use RuntimeException;

/**
 * Exception thrown when authentication fails.
 */
class AuthenticationException extends RuntimeException implements SonarQubeException
{
    public static function invalidToken(): self
    {
        return new self('The provided SonarQube API token is invalid or has expired.');
    }
}
