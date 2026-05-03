<?php

declare(strict_types=1);

namespace Atlas\Connectors\SonarQube\Resources;

use GuzzleHttp\Exception\GuzzleException;

class ServerResource extends AbstractResource
{
    /**
     * Get the version of the SonarQube server.
     *
     * @throws GuzzleException
     */
    public function getVersion(): string
    {
        return (string) $this->request('GET', 'server/version');
    }
}
