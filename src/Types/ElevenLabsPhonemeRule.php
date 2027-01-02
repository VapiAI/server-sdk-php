<?php

namespace Vapi\Types;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Core\Json\JsonProperty;

class ElevenLabsPhonemeRule extends JsonSerializableType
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
     * @var string $phoneme The pronunciation in the chosen alphabet. An `ipa` phoneme must be wrapped in forward slashes, e.g. `/həˈloʊ/`; create rejects one without them.
     */
    #[JsonProperty('phoneme')]
    public string $phoneme;

    /**
     * @var value-of<ElevenLabsPhonemeRuleAlphabet> $alphabet The phonetic alphabet used
     */
    #[JsonProperty('alphabet')]
    public string $alphabet;

    /**
     * @param array{
     *   stringToReplace: string,
     *   phoneme: string,
     *   alphabet: value-of<ElevenLabsPhonemeRuleAlphabet>,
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
        $this->phoneme = $values['phoneme'];
        $this->alphabet = $values['alphabet'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
