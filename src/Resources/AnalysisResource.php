<?php

declare(strict_types=1);

namespace Atlas\Connectors\SonarQube\Resources;

use GuzzleHttp\Exception\GuzzleException;

class AnalysisResource extends AbstractResource
{
    /**
     * Get the version of the Scanner Engine.
     *
     * @throws GuzzleException
     */
    public function getVersion(): string
    {
        return (string) $this->request('GET', 'v2/analysis/version');
    }
}
