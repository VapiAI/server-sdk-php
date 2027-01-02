<?php

namespace Vapi\Types;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Core\Json\JsonProperty;
use Vapi\Core\Types\ArrayType;

class CreateCartesiaPronunciationDictionaryDto extends JsonSerializableType
{
    /**
     * @var string $name Name for the new pronunciation dictionary
     */
    #[JsonProperty('name')]
    public string $name;

    /**
     * @var ?array<CartesiaPronunciationDictItem> $items Optional initial list of pronunciation mappings
     */
    #[JsonProperty('items'), ArrayType([CartesiaPronunciationDictItem::class])]
    public ?array $items;

    /**
     * @param array{
     *   name: string,
     *   items?: ?array<CartesiaPronunciationDictItem>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->name = $values['name'];
        $this->items = $values['items'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
