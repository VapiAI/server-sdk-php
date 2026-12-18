<?php

namespace Vapi\Types;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Core\Json\JsonProperty;

class GptLiveHostedVoiceCreateDto extends JsonSerializableType
{
    /**
     * @var string $name Display name for the hosted voice.
     */
    #[JsonProperty('name')]
    public string $name;

    /**
     * @var string $prompt Description used to generate a synthetic voice.
     */
    #[JsonProperty('prompt')]
    public string $prompt;

    /**
     * @param array{
     *   name: string,
     *   prompt: string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->name = $values['name'];
        $this->prompt = $values['prompt'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
