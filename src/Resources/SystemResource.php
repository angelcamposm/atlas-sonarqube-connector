<?php

declare(strict_types=1);

namespace Atlas\Connectors\SonarQube\Resources;

use GuzzleHttp\Exception\GuzzleException;

class SystemResource extends AbstractResource
{
    /**
     * Get the health status of SonarQube.
     *
     * @throws GuzzleException
     */
    public function getHealth(): array
    {
        return (array) $this->request('GET', 'v2/system/health');
    }

    /**
     * Get the liveness status of SonarQube.
     *
     * @throws GuzzleException
     */
    public function getLiveness(): array
    {
        return (array) $this->request('GET', 'v2/system/liveness');
    }
}
