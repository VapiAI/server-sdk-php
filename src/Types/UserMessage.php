<?php

namespace Vapi\Types;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Core\Json\JsonProperty;
use Vapi\Core\Types\ArrayType;

/**
 * A user-authored entry in the call message history, including content, timing, security-filter results, and optional speaker metadata.
 */
class UserMessage extends JsonSerializableType
{
    /**
     * @var ?float $durationMs Elapsed FullDuplex span in milliseconds, including pauses. May differ from speech duration.
     */
    #[JsonProperty('durationMs')]
    public ?float $durationMs;

    /**
     * @var string $role The role of the user in the conversation.
     */
    #[JsonProperty('role')]
    public string $role;

    /**
     * @var string $message The message content from the user.
     */
    #[JsonProperty('message')]
    public string $message;

    /**
     * @var float $time The timestamp when the message was sent.
     */
    #[JsonProperty('time')]
    public float $time;

    /**
     * @var float $endTime The timestamp when the message ended.
     */
    #[JsonProperty('endTime')]
    public float $endTime;

    /**
     * @var float $secondsFromStart The number of seconds from the start of the conversation.
     */
    #[JsonProperty('secondsFromStart')]
    public float $secondsFromStart;

    /**
     * @var ?float $duration The duration of the message in seconds.
     */
    #[JsonProperty('duration')]
    public ?float $duration;

    /**
     * @var ?bool $isFiltered Indicates if the message was filtered for security reasons.
     */
    #[JsonProperty('isFiltered')]
    public ?bool $isFiltered;

    /**
     * @var ?array<string> $detectedThreats List of detected security threats if the message was filtered.
     */
    #[JsonProperty('detectedThreats'), ArrayType(['string'])]
    public ?array $detectedThreats;

    /**
     * @var ?string $originalMessage The original message before filtering (only included if content was filtered).
     */
    #[JsonProperty('originalMessage')]
    public ?string $originalMessage;

    /**
     * The transcriber's confidence score for this message, in [0, 1]. Only
     * ever set alongside `confidenceSource` — see there for why an unmarked
     * or out-of-range score is never stored.
     *
     * @var ?float $confidence
     */
    #[JsonProperty('confidence')]
    public ?float $confidence;

    /**
     * Whether `confidence` came directly from the transcriber ('provider') or
     * was computed by Vapi ('derived').
     *
     * 'derived' means Vapi computed the score from the transcriber's per-word
     * scores; the exact aggregation is provider-specific (an average, a median
     * or a minimum, depending on the transcriber). It is also 'derived' when
     * consecutive transcript fragments were merged into one message, where the
     * score is the minimum across the fragments.
     *
     * Absent means no trustworthy score was available for this message: either
     * the transcriber does not report one, or the value it reported was invalid
     * and was dropped. A merged message is unmarked whenever any fragment it
     * contains was unmarked.
     *
     * @var ?value-of<UserMessageConfidenceSource> $confidenceSource
     */
    #[JsonProperty('confidenceSource')]
    public ?string $confidenceSource;

    /**
     * @var ?UserMessageMetadata $metadata The metadata associated with the message. Currently used to store the transcriber's word level confidence.
     */
    #[JsonProperty('metadata')]
    public ?UserMessageMetadata $metadata;

    /**
     * @var ?string $speakerLabel Stable speaker label for diarized user speakers (e.g., "Speaker 1").
     */
    #[JsonProperty('speakerLabel')]
    public ?string $speakerLabel;

    /**
     * @param array{
     *   role: string,
     *   message: string,
     *   time: float,
     *   endTime: float,
     *   secondsFromStart: float,
     *   durationMs?: ?float,
     *   duration?: ?float,
     *   isFiltered?: ?bool,
     *   detectedThreats?: ?array<string>,
     *   originalMessage?: ?string,
     *   confidence?: ?float,
     *   confidenceSource?: ?value-of<UserMessageConfidenceSource>,
     *   metadata?: ?UserMessageMetadata,
     *   speakerLabel?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->durationMs = $values['durationMs'] ?? null;
        $this->role = $values['role'];
        $this->message = $values['message'];
        $this->time = $values['time'];
        $this->endTime = $values['endTime'];
        $this->secondsFromStart = $values['secondsFromStart'];
        $this->duration = $values['duration'] ?? null;
        $this->isFiltered = $values['isFiltered'] ?? null;
        $this->detectedThreats = $values['detectedThreats'] ?? null;
        $this->originalMessage = $values['originalMessage'] ?? null;
        $this->confidence = $values['confidence'] ?? null;
        $this->confidenceSource = $values['confidenceSource'] ?? null;
        $this->metadata = $values['metadata'] ?? null;
        $this->speakerLabel = $values['speakerLabel'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
