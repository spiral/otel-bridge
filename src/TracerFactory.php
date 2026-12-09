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
    /**
     * Propagator fields by their lowercase name, built on the first {@see self::make()} with a context.
     *
     * @var array<string, string>|null
     */
    private ?array $fields = null;

    public function __construct(
        #[Proxy] private readonly ScopeInterface $scope,
        private readonly \OpenTelemetry\API\Trace\TracerInterface $tracer,
        private readonly TextMapPropagatorInterface $propagator,
    ) {}

    #[\Override]
    public function make(array $context = []): TracerInterface
    {
        return new Tracer(
            $this->scope,
            $this->tracer,
            $this->propagator,
            $context === [] ? [] : $this->pickFields($context),
        );
    }

    /**
     * Keeps one key per propagator field, matched case-insensitively. Of keys differing only in case, the
     * exact field name wins, then the first in byte order: carriers like RoadRunner job headers come from
     * a Go map, so key order differs between deliveries of the same headers and must not decide the parent.
     */
    private function pickFields(array $context): array
    {
        if ($this->fields === null) {
            $this->fields = [];
            foreach ($this->propagator->fields() as $field) {
                $this->fields[\strtolower($field)] = $field;
            }
        }

        $fields = $this->fields;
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

        $result = [];
        foreach ($picked as $key) {
            /** @psalm-suppress MixedAssignment The values go on to the propagator as they came */
            $result[$key] = $context[$key];
        }

        return $result;
    }
}
