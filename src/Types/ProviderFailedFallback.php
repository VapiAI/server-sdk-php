<?php

namespace Vapi\Types;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Core\Json\JsonProperty;

class ProviderFailedFallback extends JsonSerializableType
{
    /**
     * @var string $provider The voice, transcriber, or model provider.
     */
    #[JsonProperty('provider')]
    public string $provider;

    /**
     * @var ?string $voiceId The voice ID when the voice exposes one.
     */
    #[JsonProperty('voiceId')]
    public ?string $voiceId;

    /**
     * @var ?string $model The transcriber or language model, when available.
     */
    #[JsonProperty('model')]
    public ?string $model;

    /**
     * @var value-of<ProviderFailedFallbackSource> $source Whether the customer configured the replacement or Vapi selected it.
     */
    #[JsonProperty('source')]
    public string $source;

    /**
     * @param array{
     *   provider: string,
     *   source: value-of<ProviderFailedFallbackSource>,
     *   voiceId?: ?string,
     *   model?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->provider = $values['provider'];
        $this->voiceId = $values['voiceId'] ?? null;
        $this->model = $values['model'] ?? null;
        $this->source = $values['source'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
