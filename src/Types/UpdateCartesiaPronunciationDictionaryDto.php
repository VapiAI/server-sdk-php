<?php

namespace Vapi\Types;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Core\Json\JsonProperty;
use Vapi\Core\Types\ArrayType;

class UpdateCartesiaPronunciationDictionaryDto extends JsonSerializableType
{
    /**
     * @var ?string $name New name for the pronunciation dictionary
     */
    #[JsonProperty('name')]
    public ?string $name;

    /**
     * @var ?array<CartesiaPronunciationDictItem> $itemsToAdd Items to add to the dictionary
     */
    #[JsonProperty('itemsToAdd'), ArrayType([CartesiaPronunciationDictItem::class])]
    public ?array $itemsToAdd;

    /**
     * @var ?array<string> $itemsToRemove List of text values to remove from the dictionary
     */
    #[JsonProperty('itemsToRemove'), ArrayType(['string'])]
    public ?array $itemsToRemove;

    /**
     * @param array{
     *   name?: ?string,
     *   itemsToAdd?: ?array<CartesiaPronunciationDictItem>,
     *   itemsToRemove?: ?array<string>,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->name = $values['name'] ?? null;
        $this->itemsToAdd = $values['itemsToAdd'] ?? null;
        $this->itemsToRemove = $values['itemsToRemove'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
