<?php

namespace Vapi\Types;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Core\Json\JsonProperty;

class ElevenLabsAliasRule extends JsonSerializableType
{
    /**
     * @var string $stringToReplace The string to be replaced in pronunciation
     */
    #[JsonProperty('stringToReplace')]
    public string $stringToReplace;

    /**
     * @var ?bool $caseSensitive Whether `stringToReplace` matches only with the same letter case.
     */
    #[JsonProperty('caseSensitive')]
    public ?bool $caseSensitive;

    /**
     * @var ?bool $wordBoundaries Whether `stringToReplace` matches only as a whole word, not inside a longer word.
     */
    #[JsonProperty('wordBoundaries')]
    public ?bool $wordBoundaries;

    /**
     * @var string $alias The replacement string for alias pronunciation
     */
    #[JsonProperty('alias')]
    public string $alias;

    /**
     * @param array{
     *   stringToReplace: string,
     *   alias: string,
     *   caseSensitive?: ?bool,
     *   wordBoundaries?: ?bool,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->stringToReplace = $values['stringToReplace'];
        $this->caseSensitive = $values['caseSensitive'] ?? null;
        $this->wordBoundaries = $values['wordBoundaries'] ?? null;
        $this->alias = $values['alias'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
