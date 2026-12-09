<?php

declare(strict_types=1);

namespace Spiral\OpenTelemetry\Tests\Unit;

use JMac\Testing\Double;
use JMac\Testing\DoubleInterface;
use JMac\Testing\Matching\Argument;
use OpenTelemetry\API\Trace\TracerInterface;
use OpenTelemetry\Context\Propagation\TextMapPropagatorInterface;
use Spiral\Core\ScopeInterface;
use Spiral\OpenTelemetry\TracerFactory;
use Spiral\Telemetry\TracerInterface as TelemetryTracerInterface;
use Testo\Assert;
use Testo\Codecov\Covers;
use Testo\Data\DataSet;
use Testo\Lifecycle\BeforeTest;
use Testo\Test;

#[Test]
#[Covers(TracerFactory::class)]
final class TracerFactoryTest
{
    private DoubleInterface&TextMapPropagatorInterface $propagator;
    private TracerFactory $factory;

    #[BeforeTest]
    public function createFactory(): void
    {
        $this->propagator = Double::for(TextMapPropagatorInterface::class)->strict();
        $this->factory = new TracerFactory(
            Double::for(ScopeInterface::class)->strict(),
            Double::for(TracerInterface::class)->strict(),
            $this->propagator,
        );
    }

    public function makesTelemetryTracer(): void
    {
        $this->propagator->allows('fields')->with(Argument::none())->returns([]);

        $tracer = $this->factory->make(['foo' => 'bar']);

        Assert::instanceOf($tracer, TelemetryTracerInterface::class);
    }

    public function propagatorFieldsAreReadOnce(): void
    {
        $this->propagator->expects('fields')->with(Argument::none())->times(1)->returns(['traceparent']);

        $this->factory->make([]);
        $this->factory->make(['traceparent' => 'first']);
        $tracer = $this->factory->make(['Traceparent' => 'second']);

        Assert::same($tracer->getContext(), ['Traceparent' => 'second']);
    }

    #[DataSet([
        ['foo3', 'foo4', 'foo5'],
        ['foo1' => 'bar1', 'foo2' => 'bar2', 'foo3' => 'bar3', 'foo4' => 'bar4', 'foo5' => 'bar5', 'foo6' => 'bar6'],
        ['foo3' => 'bar3', 'foo4' => 'bar4', 'foo5' => 'bar5'],
    ], 'same case')]
    #[DataSet([
        ['traceparent', 'TraceState', 'Baggage'],
        ['X-Request-Id' => 'id', 'TRACEPARENT' => 'parent', 'Accept' => 'json', 'tracestate' => 'state', 'baggage' => 'bag', 'Zipkin' => 'zip'],
        ['TRACEPARENT' => 'parent', 'tracestate' => 'state', 'baggage' => 'bag'],
    ], 'case-insensitive')]
    #[DataSet([
        ['traceparent'],
        ['traceparent' => 'lower', 'Traceparent' => 'upper'],
        ['traceparent' => 'lower'],
    ], 'exact case first')]
    #[DataSet([
        ['traceparent'],
        ['Traceparent' => 'upper', 'traceparent' => 'lower'],
        ['traceparent' => 'lower'],
    ], 'exact case last')]
    #[DataSet([
        ['traceparent'],
        ['traceparent' => 'lower', 'TRACEPARENT' => 'caps', 'Traceparent' => 'upper'],
        ['traceparent' => 'lower'],
    ], 'exact case among several')]
    #[DataSet([
        ['traceparent'],
        ['Traceparent' => 'upper', 'TRACEPARENT' => 'caps'],
        ['TRACEPARENT' => 'caps'],
    ], 'no exact case, first in byte order last')]
    #[DataSet([
        ['traceparent'],
        ['TRACEPARENT' => 'caps', 'Traceparent' => 'upper'],
        ['TRACEPARENT' => 'caps'],
    ], 'no exact case, first in byte order first')]
    #[DataSet([
        ['traceparent', 'baggage'],
        ['Traceparent' => 'upper'],
        ['Traceparent' => 'upper'],
    ], 'lone different case')]
    #[DataSet([
        ['TraceParent'],
        ['traceparent' => 'lower', 'TRACEPARENT' => 'caps', 'TraceParent' => 'field'],
        ['TraceParent' => 'field'],
    ], 'exact case of a mixed-case field')]
    public function contextKeepsOnlyPropagatorFields(array $fields, array $headers, array $expected): void
    {
        $this->propagator->allows('fields')->with(Argument::none())->returns($fields);

        $tracer = $this->factory->make($headers);

        Assert::same($tracer->getContext(), $expected);
    }
}
