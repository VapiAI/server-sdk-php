<?php

namespace Vapi\Types;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Core\Json\JsonProperty;

class SkillFollowerReference extends JsonSerializableType
{
    /**
     * @var value-of<SkillFollowerReferenceSourceType> $sourceType This is the kind of row that follows the skill. Always `assistant_version`.
     */
    #[JsonProperty('sourceType')]
    public string $sourceType;

    /**
     * @var string $sourceId This is the unique identifier of the saved assistant version.
     */
    #[JsonProperty('sourceId')]
    public string $sourceId;

    /**
     * @var string $assistantId This is the unique identifier of the assistant the version belongs to.
     */
    #[JsonProperty('assistantId')]
    public string $assistantId;

    /**
     * @var string $version This is the public version label of the assistant version, e.g. "v3".
     */
    #[JsonProperty('version')]
    public string $version;

    /**
     * @param array{
     *   sourceType: value-of<SkillFollowerReferenceSourceType>,
     *   sourceId: string,
     *   assistantId: string,
     *   version: string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->sourceType = $values['sourceType'];
        $this->sourceId = $values['sourceId'];
        $this->assistantId = $values['assistantId'];
        $this->version = $values['version'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
