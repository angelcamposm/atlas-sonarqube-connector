<?php

declare(strict_types=1);

namespace Atlas\Connectors\SonarQube\Resources;

use GuzzleHttp\Exception\GuzzleException;

class LanguagesResource extends AbstractResource
{
    /**
     * Get the list of supported programming languages.
     *
     * @throws GuzzleException
     */
    public function list(): array
    {
        return (array) $this->request('GET', 'languages/list');
    }
}
