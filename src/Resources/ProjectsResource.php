<?php

declare(strict_types=1);

namespace Atlas\Connectors\SonarQube\Resources;

use GuzzleHttp\Exception\GuzzleException;

class ProjectsResource extends AbstractResource
{
    /**
     * Search for projects.
     *
     * @param  array  $parameters  (projects, q, p, ps, etc.)
     *
     * @throws GuzzleException
     */
    public function search(array $parameters = []): array
    {
        return (array) $this->request('GET', 'projects/search', [
            'query' => $parameters,
        ]);
    }
}
