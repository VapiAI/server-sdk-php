<?php

namespace Vapi\Types;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Core\Json\JsonProperty;

class BotSpeechPause extends JsonSerializableType
{
    /**
     * @var float $longestMs Longest observed gap between consecutive fragments in milliseconds.
     */
    #[JsonProperty('longestMs')]
    public float $longestMs;

    /**
     * @var float $endTime End timestamp when this measurement was made.
     */
    #[JsonProperty('endTime')]
    public float $endTime;

    /**
     * @var ?float $playbackEndTime Estimated playback end in milliseconds when queued audio outlasts the alignment timestamps.
     */
    #[JsonProperty('playbackEndTime')]
    public ?float $playbackEndTime;

    /**
     * @var ?float $leadingSilenceMs Aligned silence before the first spoken word, in milliseconds.
     */
    #[JsonProperty('leadingSilenceMs')]
    public ?float $leadingSilenceMs;

    /**
     * @var ?float $queuedSilenceMs Aligned silence queued after the last spoken word, in milliseconds.
     */
    #[JsonProperty('queuedSilenceMs')]
    public ?float $queuedSilenceMs;

    /**
     * @var ?float $duration Combined duration at the time of the measurement, in the containing message's units.
     */
    #[JsonProperty('duration')]
    public ?float $duration;

    /**
     * @param array{
     *   longestMs: float,
     *   endTime: float,
     *   playbackEndTime?: ?float,
     *   leadingSilenceMs?: ?float,
     *   queuedSilenceMs?: ?float,
     *   duration?: ?float,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->longestMs = $values['longestMs'];
        $this->endTime = $values['endTime'];
        $this->playbackEndTime = $values['playbackEndTime'] ?? null;
        $this->leadingSilenceMs = $values['leadingSilenceMs'] ?? null;
        $this->queuedSilenceMs = $values['queuedSilenceMs'] ?? null;
        $this->duration = $values['duration'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
