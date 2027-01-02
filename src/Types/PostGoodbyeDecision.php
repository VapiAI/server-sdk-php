<?php

namespace Vapi\Types;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Core\Json\JsonProperty;
use DateTime;
use Vapi\Core\Types\Date;

class PostGoodbyeDecision extends JsonSerializableType
{
    /**
     * @var value-of<PostGoodbyeDecisionAnswer> $answer
     */
    #[JsonProperty('answer')]
    public string $answer;

    /**
     * @var value-of<PostGoodbyeDecisionSource> $source
     */
    #[JsonProperty('source')]
    public string $source;

    /**
     * @var ?string $wordsJudged
     */
    #[JsonProperty('wordsJudged')]
    public ?string $wordsJudged;

    /**
     * @var DateTime $timestamp
     */
    #[JsonProperty('timestamp'), Date(Date::TYPE_DATETIME)]
    public DateTime $timestamp;

    /**
     * @param array{
     *   answer: value-of<PostGoodbyeDecisionAnswer>,
     *   source: value-of<PostGoodbyeDecisionSource>,
     *   timestamp: DateTime,
     *   wordsJudged?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->answer = $values['answer'];
        $this->source = $values['source'];
        $this->wordsJudged = $values['wordsJudged'] ?? null;
        $this->timestamp = $values['timestamp'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
