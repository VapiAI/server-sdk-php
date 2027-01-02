<?php

namespace Vapi\Types;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Core\Json\JsonProperty;

class SyncVoiceLibraryDto extends JsonSerializableType
{
    /**
     * @var mixed $providers
     */
    #[JsonProperty('providers')]
    public mixed $providers;

    /**
     * @param array{
     *   providers?: mixed,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->providers = $values['providers'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
