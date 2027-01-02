<?php

namespace Vapi\Types;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Core\Json\JsonProperty;
use Vapi\Core\Types\ArrayType;

class UpdateElevenLabsPronunciationDictionaryDto extends JsonSerializableType
{
    /**
     * @var array<UpdateElevenLabsPronunciationDictionaryDtoRulesItem> $rules The dictionary's complete rule list, which replaces the current one. An empty list clears it.
     */
    #[JsonProperty('rules'), ArrayType([UpdateElevenLabsPronunciationDictionaryDtoRulesItem::class])]
    public array $rules;

    /**
     * @param array{
     *   rules: array<UpdateElevenLabsPronunciationDictionaryDtoRulesItem>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->rules = $values['rules'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
