<?php

namespace Vapi\Types;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Core\Json\JsonProperty;
use Vapi\Core\Types\ArrayType;

class GptLiveLatencyMetrics extends JsonSerializableType
{
    /**
     * @var array<GptLiveHandoffLatency> $unmatchedHandoffs
     */
    #[JsonProperty('unmatchedHandoffs'), ArrayType([GptLiveHandoffLatency::class])]
    public array $unmatchedHandoffs;

    /**
     * @var ?float $handoffLatencyAverage
     */
    #[JsonProperty('handoffLatencyAverage')]
    public ?float $handoffLatencyAverage;

    /**
     * @var ?float $reasonerStepLatencyAverage
     */
    #[JsonProperty('reasonerStepLatencyAverage')]
    public ?float $reasonerStepLatencyAverage;

    /**
     * @var ?float $toolLatencyAverage
     */
    #[JsonProperty('toolLatencyAverage')]
    public ?float $toolLatencyAverage;

    /**
     * @param array{
     *   unmatchedHandoffs: array<GptLiveHandoffLatency>,
     *   handoffLatencyAverage?: ?float,
     *   reasonerStepLatencyAverage?: ?float,
     *   toolLatencyAverage?: ?float,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->unmatchedHandoffs = $values['unmatchedHandoffs'];
        $this->handoffLatencyAverage = $values['handoffLatencyAverage'] ?? null;
        $this->reasonerStepLatencyAverage = $values['reasonerStepLatencyAverage'] ?? null;
        $this->toolLatencyAverage = $values['toolLatencyAverage'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
