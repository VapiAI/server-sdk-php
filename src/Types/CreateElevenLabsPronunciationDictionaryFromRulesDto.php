<?php

namespace Vapi\Types;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Core\Json\JsonProperty;
use Vapi\Core\Types\ArrayType;

class CreateElevenLabsPronunciationDictionaryFromRulesDto extends JsonSerializableType
{
    /**
     * @var string $name The name of the pronunciation dictionary, used for identification only
     */
    #[JsonProperty('name')]
    public string $name;

    /**
     * @var ?string $description A description of the pronunciation dictionary, used for identification only
     */
    #[JsonProperty('description')]
    public ?string $description;

    /**
     * @var ?value-of<CreateElevenLabsPronunciationDictionaryFromRulesDtoWorkspaceAccess> $workspaceAccess Workspace access level for the dictionary
     */
    #[JsonProperty('workspaceAccess')]
    public ?string $workspaceAccess;

    /**
     * @var array<CreateElevenLabsPronunciationDictionaryFromRulesDtoRulesItem> $rules List of pronunciation rules
     */
    #[JsonProperty('rules'), ArrayType([CreateElevenLabsPronunciationDictionaryFromRulesDtoRulesItem::class])]
    public array $rules;

    /**
     * @param array{
     *   name: string,
     *   rules: array<CreateElevenLabsPronunciationDictionaryFromRulesDtoRulesItem>,
     *   description?: ?string,
     *   workspaceAccess?: ?value-of<CreateElevenLabsPronunciationDictionaryFromRulesDtoWorkspaceAccess>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->name = $values['name'];
        $this->description = $values['description'] ?? null;
        $this->workspaceAccess = $values['workspaceAccess'] ?? null;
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
