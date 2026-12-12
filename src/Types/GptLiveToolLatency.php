<?php

namespace Vapi\Types;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Core\Json\JsonProperty;

class GptLiveToolLatency extends JsonSerializableType
{
    /**
     * @var value-of<GptLiveToolLatencyOutcome> $outcome
     */
    #[JsonProperty('outcome')]
    public string $outcome;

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
     *   outcome: value-of<GptLiveToolLatencyOutcome>,
     *   id: string,
     *   durationMs?: ?float,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->outcome = $values['outcome'];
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
