<?php

declare(strict_types=1);

namespace Spiral\OpenTelemetry;

use OpenTelemetry\Context\Propagation\TextMapPropagatorInterface;
use Spiral\Core\Attribute\Proxy;
use Spiral\Core\ScopeInterface;
use Spiral\Telemetry\TracerFactoryInterface;
use Spiral\Telemetry\TracerInterface;

final class TracerFactory implements TracerFactoryInterface
{
    public function __construct(
        #[Proxy] private readonly ScopeInterface $scope,
        private readonly \OpenTelemetry\API\Trace\TracerInterface $tracer,
        private readonly TextMapPropagatorInterface $propagator,
    ) {}

    #[\Override]
    public function make(array $context = []): TracerInterface
    {
        return new Tracer($this->scope, $this->tracer, $this->propagator, $this->pickFields($context));
    }

    /**
     * Keeps one key per propagator field, matched case-insensitively. Of keys differing only in case, the
     * exact field name wins, then the first in byte order: carriers like RoadRunner job headers come from
     * a Go map, so key order differs between deliveries of the same headers and must not pick the parent.
     */
    private function pickFields(array $context): array
    {
        $fields = [];
        foreach ($this->propagator->fields() as $field) {
            $fields[\strtolower($field)] = $field;
        }

        $picked = [];
        foreach ($context as $key => $_) {
            $key = (string) $key;
            $lower = \strtolower($key);
            if (!isset($fields[$lower])) {
                continue;
            }

            $current = $picked[$lower] ?? null;
            if ($current === null || $current !== $fields[$lower] && ($key === $fields[$lower] || \strcmp($key, $current) < 0)) {
                $picked[$lower] = $key;
            }
        }

        return \array_intersect_key($context, \array_flip($picked));
    }
}
