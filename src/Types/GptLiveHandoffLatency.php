<?php

namespace Vapi\Types;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Core\Json\JsonProperty;
use Vapi\Core\Types\ArrayType;

class GptLiveHandoffLatency extends JsonSerializableType
{
    /**
     * @var value-of<GptLiveHandoffLatencyOutcome> $outcome
     */
    #[JsonProperty('outcome')]
    public string $outcome;

    /**
     * @var array<GptLiveReasonerStepLatency> $reasonerSteps
     */
    #[JsonProperty('reasonerSteps'), ArrayType([GptLiveReasonerStepLatency::class])]
    public array $reasonerSteps;

    /**
     * @var array<GptLiveToolLatency> $toolCalls
     */
    #[JsonProperty('toolCalls'), ArrayType([GptLiveToolLatency::class])]
    public array $toolCalls;

    /**
     * @var string $id
     */
    #[JsonProperty('id')]
    public string $id;

    /**
     * @var ?float $durationMs
     */
    #[JsonProperty('durationMs')]
    public ?float $durationMs;

    /**
     * @param array{
     *   outcome: value-of<GptLiveHandoffLatencyOutcome>,
     *   reasonerSteps: array<GptLiveReasonerStepLatency>,
     *   toolCalls: array<GptLiveToolLatency>,
     *   id: string,
     *   durationMs?: ?float,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->outcome = $values['outcome'];
        $this->reasonerSteps = $values['reasonerSteps'];
        $this->toolCalls = $values['toolCalls'];
        $this->id = $values['id'];
        $this->durationMs = $values['durationMs'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
