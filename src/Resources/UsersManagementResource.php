<?php

declare(strict_types=1);

namespace Atlas\Connectors\SonarQube\Resources;

use GuzzleHttp\Exception\GuzzleException;

class UsersManagementResource extends AbstractResource
{
    /**
     * Get a list of users.
     *
     * @param  array  $parameters  Query parameters (active, login, q, etc.)
     *
     * @throws GuzzleException
     */
    public function search(array $parameters = []): array
    {
        return (array) $this->request('GET', 'v2/users-management/users', [
            'query' => $parameters,
        ]);
    }

    /**
     * Fetch a single user by ID.
     *
     * @throws GuzzleException
     */
    public function fetch(string $id): array
    {
        return (array) $this->request('GET', "v2/users-management/users/$id");
    }
}
