<?php

declare(strict_types=1);

namespace Spiral\OpenTelemetry\Tests\Support;

use OpenTelemetry\API\Trace\TraceFlags;
use OpenTelemetry\SDK\Trace\RandomIdGenerator;
use OpenTelemetry\SDK\Trace\RandomTraceIdGeneratorInterface;

/**
 * The flags of a sampled span in a trace started in this process by the SDK's default id generator.
 *
 * The SDK sets the W3C `random` flag on a root span when its id generator implements
 * `RandomTraceIdGeneratorInterface` (SDK 1.16+), and child spans inherit the bit from their parent. A span
 * continuing a remote parent takes the bit from the incoming `traceparent` instead.
 */
final class LocalTraceFlags
{
    /** The OTLP span flag that the parent's locality is known; without the `is remote` bit, it is local. */
    private const OTLP_HAS_IS_REMOTE = 0x100;

    /**
     * The W3C trace flags byte.
     */
    public static function w3c(): int
    {
        # Before SDK 1.16 the interface does not exist, and `is_a()` does not need it to.
        $random = \is_a(RandomIdGenerator::class, RandomTraceIdGeneratorInterface::class, true);

        # 0x02 is `TraceFlags::RANDOM`, missing from the older API packages.
        return TraceFlags::SAMPLED | ($random ? 0x02 : 0);
    }

    /**
     * The last field of a `traceparent` header.
     */
    public static function traceparentField(): string
    {
        return \sprintf('%02x', self::w3c());
    }

    /**
     * The OTLP span flags of such a span under a local parent or as a root.
     */
    public static function otlp(): int
    {
        return self::OTLP_HAS_IS_REMOTE | self::w3c();
    }
}
