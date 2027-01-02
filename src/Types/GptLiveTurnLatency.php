<?php

namespace Vapi\Types;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Core\Json\JsonProperty;
use Vapi\Core\Types\ArrayType;

class GptLiveTurnLatency extends JsonSerializableType
{
    /**
     * @var array<GptLiveHandoffLatency> $handoffs
     */
    #[JsonProperty('handoffs'), ArrayType([GptLiveHandoffLatency::class])]
    public array $handoffs;

    /**
     * @param array{
     *   handoffs: array<GptLiveHandoffLatency>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->handoffs = $values['handoffs'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
