<?php

declare(strict_types=1);

namespace Atlas\Connectors\SonarQube\Resources;

use Atlas\Connectors\SonarQube\Enums\Metric;
use GuzzleHttp\Exception\GuzzleException;

class MeasuresResource extends AbstractResource
{
    /**
     * Get measures for a component (project, file, etc.).
     *
     * @param  string                $component             Project key or component ID
     * @param  array<Metric|string>  $metricKeys            List of metric keys to retrieve
     * @param  array                 $additionalParameters  (additionalFields, etc.)
     *
     * @throws GuzzleException
     */
    public function getComponentMeasures(string $component, array $metricKeys = [], array $additionalParameters = []): array
    {
        if (empty($metricKeys)) {
            $metricKeys = [
                Metric::BUGS,
                Metric::CODE_SMELLS,
                Metric::COVERAGE,
                Metric::DUPLICATED_LINES_DENSITY,
                Metric::NCLOC,
                Metric::SQALE_RATING,
                Metric::ALERT_STATUS,
            ];
        }

        $keys = array_map(fn ($key) => $key instanceof Metric ? $key->value : $key, $metricKeys);

        return (array) $this->request('GET', 'measures/component', [
            'query' => array_merge([
                'component' => $component,
                'metricKeys' => implode(',', $keys),
            ], $additionalParameters),
        ]);
    }
}
