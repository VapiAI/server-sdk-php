<?php

namespace Vapi\Types;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Core\Json\JsonProperty;
use Vapi\Core\Types\ArrayType;

/**
 * Configuration for transcribing speech during assistant conversations with Google, including model, language, and fallback settings.
 */
class GoogleTranscriber extends JsonSerializableType
{
    /**
     * @var ?value-of<GoogleTranscriberModel> $model This is the model that will be used for the transcription.
     */
    #[JsonProperty('model')]
    public ?string $model;

    /**
     * @var ?value-of<GoogleTranscriberLanguage> $language This is the language that will be set for the transcription.
     */
    #[JsonProperty('language')]
    public ?string $language;

    /**
     * Domain-specific terms and proper nouns to boost during transcription.
     * Supported by `gemini-transcribe-live-1` (up to 1,000 terms).
     *
     * @var ?array<string> $customVocabulary
     */
    #[JsonProperty('customVocabulary'), ArrayType(['string'])]
    public ?array $customVocabulary;

    /**
     * @var ?FallbackTranscriberPlan $fallbackPlan This is the plan for transcriber provider fallbacks in the event that the primary transcriber provider fails.
     */
    #[JsonProperty('fallbackPlan')]
    public ?FallbackTranscriberPlan $fallbackPlan;

    /**
     * @param array{
     *   model?: ?value-of<GoogleTranscriberModel>,
     *   language?: ?value-of<GoogleTranscriberLanguage>,
     *   customVocabulary?: ?array<string>,
     *   fallbackPlan?: ?FallbackTranscriberPlan,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->model = $values['model'] ?? null;
        $this->language = $values['language'] ?? null;
        $this->customVocabulary = $values['customVocabulary'] ?? null;
        $this->fallbackPlan = $values['fallbackPlan'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
