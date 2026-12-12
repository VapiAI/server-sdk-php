<?php

namespace Vapi\Types;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Core\Json\JsonProperty;

class FallbackAssemblyAiVoice extends JsonSerializableType
{
    /**
     * @var ?bool $cachingEnabled This is the flag to toggle voice caching for the assistant.
     */
    #[JsonProperty('cachingEnabled')]
    public ?bool $cachingEnabled;

    /**
     * @var ?string $voiceId
     */
    #[JsonProperty('voiceId')]
    public ?string $voiceId;

    /**
     * @var ?value-of<FallbackAssemblyAiVoiceModel> $model
     */
    #[JsonProperty('model')]
    public ?string $model;

    /**
     * @var ?value-of<FallbackAssemblyAiVoiceLanguage> $language
     */
    #[JsonProperty('language')]
    public ?string $language;

    /**
     * @var ?ChunkPlan $chunkPlan This is the plan for chunking the model output before it is sent to the voice provider.
     */
    #[JsonProperty('chunkPlan')]
    public ?ChunkPlan $chunkPlan;

    /**
     * @param array{
     *   cachingEnabled?: ?bool,
     *   voiceId?: ?string,
     *   model?: ?value-of<FallbackAssemblyAiVoiceModel>,
     *   language?: ?value-of<FallbackAssemblyAiVoiceLanguage>,
     *   chunkPlan?: ?ChunkPlan,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->cachingEnabled = $values['cachingEnabled'] ?? null;
        $this->voiceId = $values['voiceId'] ?? null;
        $this->model = $values['model'] ?? null;
        $this->language = $values['language'] ?? null;
        $this->chunkPlan = $values['chunkPlan'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
