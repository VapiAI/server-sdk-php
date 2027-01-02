<?php

namespace Vapi\Types;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Core\Json\JsonProperty;
use Vapi\Core\Types\ArrayType;

class ElevenLabsPronunciationDictionary extends JsonSerializableType
{
    /**
     * @var string $pronunciationDictionaryId The ID of the pronunciation dictionary
     */
    #[JsonProperty('pronunciationDictionaryId')]
    public string $pronunciationDictionaryId;

    /**
     * @var string $dictionaryName The name of the pronunciation dictionary
     */
    #[JsonProperty('dictionaryName')]
    public string $dictionaryName;

    /**
     * @var float $creationTimeUnix The creation time in Unix timestamp
     */
    #[JsonProperty('creationTimeUnix')]
    public float $creationTimeUnix;

    /**
     * @var string $versionId The version ID of the pronunciation dictionary
     */
    #[JsonProperty('versionId')]
    public string $versionId;

    /**
     * @var float $versionRulesNum The number of rules in this version
     */
    #[JsonProperty('versionRulesNum')]
    public float $versionRulesNum;

    /**
     * @var ?value-of<ElevenLabsPronunciationDictionaryPermissionOnResource> $permissionOnResource The permission level on this resource
     */
    #[JsonProperty('permissionOnResource')]
    public ?string $permissionOnResource;

    /**
     * @var ?string $description The description of the pronunciation dictionary
     */
    #[JsonProperty('description')]
    public ?string $description;

    /**
     * @var ?string $versionName The name ElevenLabs gives this version of the dictionary.
     */
    #[JsonProperty('versionName')]
    public ?string $versionName;

    /**
     * @var ?array<ElevenLabsPronunciationDictionaryRulesItem> $rules The rules in this version of the dictionary, in the shape create and update accept.
     */
    #[JsonProperty('rules'), ArrayType([ElevenLabsPronunciationDictionaryRulesItem::class])]
    public ?array $rules;

    /**
     * @param array{
     *   pronunciationDictionaryId: string,
     *   dictionaryName: string,
     *   creationTimeUnix: float,
     *   versionId: string,
     *   versionRulesNum: float,
     *   permissionOnResource?: ?value-of<ElevenLabsPronunciationDictionaryPermissionOnResource>,
     *   description?: ?string,
     *   versionName?: ?string,
     *   rules?: ?array<ElevenLabsPronunciationDictionaryRulesItem>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->pronunciationDictionaryId = $values['pronunciationDictionaryId'];
        $this->dictionaryName = $values['dictionaryName'];
        $this->creationTimeUnix = $values['creationTimeUnix'];
        $this->versionId = $values['versionId'];
        $this->versionRulesNum = $values['versionRulesNum'];
        $this->permissionOnResource = $values['permissionOnResource'] ?? null;
        $this->description = $values['description'] ?? null;
        $this->versionName = $values['versionName'] ?? null;
        $this->rules = $values['rules'] ?? null;
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
