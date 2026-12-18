<?php

namespace Vapi\Types;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Core\Json\JsonProperty;

class GptLiveReasonerStepLatency extends JsonSerializableType
{
    /**
     * @var value-of<GptLiveReasonerStepLatencyOutcome> $outcome
     */
    #[JsonProperty('outcome')]
    public string $outcome;

    /**
     * @var float $round
     */
    #[JsonProperty('round')]
    public float $round;

    /**
     * @var float $attempt
     */
    #[JsonProperty('attempt')]
    public float $attempt;

    /**
     * @var ?float $durationMs
     */
    #[JsonProperty('durationMs')]
    public ?float $durationMs;

    /**
     * @param array{
     *   outcome: value-of<GptLiveReasonerStepLatencyOutcome>,
     *   round: float,
     *   attempt: float,
     *   durationMs?: ?float,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->outcome = $values['outcome'];
        $this->round = $values['round'];
        $this->attempt = $values['attempt'];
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
