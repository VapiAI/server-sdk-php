<?php

namespace Vapi\Types;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Core\Json\JsonProperty;
use Vapi\Core\Types\ArrayType;

class PostGoodbyeEndCallPlan extends JsonSerializableType
{
    /**
     * @var array<string> $closingPhrases Phrases the assistant actually says to close the conversation.
     */
    #[JsonProperty('closingPhrases'), ArrayType(['string'])]
    public array $closingPhrases;

    /**
     * @var ?int $silenceTimeoutSeconds Time the caller has to reply after the assistant has finished saying goodbye.
     */
    #[JsonProperty('silenceTimeoutSeconds')]
    public ?int $silenceTimeoutSeconds;

    /**
     * @param array{
     *   closingPhrases: array<string>,
     *   silenceTimeoutSeconds?: ?int,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->closingPhrases = $values['closingPhrases'];
        $this->silenceTimeoutSeconds = $values['silenceTimeoutSeconds'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
