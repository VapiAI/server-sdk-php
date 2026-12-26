<?php

namespace Vapi\Types;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Core\Json\JsonProperty;
use Vapi\Core\Types\ArrayType;

class UserMessageMetadata extends JsonSerializableType
{
    /**
     * Distinct language codes reported by the transcriber for this message's
     * final transcript fragments, in first-reported order. Absent when the
     * transcriber did not report a language. Does not include configured defaults.
     *
     * @var ?array<string> $detectedLanguages
     */
    #[JsonProperty('detectedLanguages'), ArrayType(['string'])]
    public ?array $detectedLanguages;

    /**
     * Per-word confidence scores from the transcriber. After consecutive
     * transcript fragments are merged into one message the list covers the whole
     * merged message, or is absent when any fragment lacked word scores.
     *
     * @var ?array<TranscriptWordConfidence> $wordLevelConfidence
     */
    #[JsonProperty('wordLevelConfidence'), ArrayType([TranscriptWordConfidence::class])]
    public ?array $wordLevelConfidence;

    /**
     * Marks a message injected out-of-band rather than produced by the
     * transcriber (e.g. an inbound SMS relayed into the conversation).
     *
     * @var ?string $type
     */
    #[JsonProperty('type')]
    public ?string $type;

    /**
     * The channel or address the out-of-band message arrived from (e.g. the
     * sender's phone number for an SMS).
     *
     * @var ?string $source
     */
    #[JsonProperty('source')]
    public ?string $source;

    /**
     * Marks a completed keypad entry (`User's Keypad Entry: <digits>`) when
     * `keypadInputPlan.triggerResponseEnabled` is `false`. Tagged entries stay
     * separate in transcripts and in OpenAI-format message history. Anthropic,
     * Google, Mistral, and Perplexity use a newline between the entry and adjacent
     * speech when they share a turn. Workflow conversation nodes and smart
     * endpointing use the latest speech without the tagged entry.
     *
     * @var ?bool $keypadEntry
     */
    #[JsonProperty('keypadEntry')]
    public ?bool $keypadEntry;

    /**
     * @param array{
     *   detectedLanguages?: ?array<string>,
     *   wordLevelConfidence?: ?array<TranscriptWordConfidence>,
     *   type?: ?string,
     *   source?: ?string,
     *   keypadEntry?: ?bool,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->detectedLanguages = $values['detectedLanguages'] ?? null;
        $this->wordLevelConfidence = $values['wordLevelConfidence'] ?? null;
        $this->type = $values['type'] ?? null;
        $this->source = $values['source'] ?? null;
        $this->keypadEntry = $values['keypadEntry'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
