<?php

namespace Vapi\Types;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Core\Json\JsonProperty;
use Vapi\Core\Types\ArrayType;

/**
 * Fallback configuration for transcribing speech with Google, including model and language.
 */
class FallbackGoogleTranscriber extends JsonSerializableType
{
    /**
     * @var ?value-of<FallbackGoogleTranscriberModel> $model This is the model that will be used for the transcription.
     */
    #[JsonProperty('model')]
    public ?string $model;

    /**
     * @var ?value-of<FallbackGoogleTranscriberLanguage> $language This is the language that will be set for the transcription.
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
     * @param array{
     *   model?: ?value-of<FallbackGoogleTranscriberModel>,
     *   language?: ?value-of<FallbackGoogleTranscriberLanguage>,
     *   customVocabulary?: ?array<string>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->model = $values['model'] ?? null;
        $this->language = $values['language'] ?? null;
        $this->customVocabulary = $values['customVocabulary'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
