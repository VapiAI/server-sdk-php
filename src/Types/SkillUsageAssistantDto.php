<?php

namespace Vapi\Types;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Core\Json\JsonProperty;

class SkillUsageAssistantDto extends JsonSerializableType
{
    /**
     * @var string $assistantId This is the unique identifier of the assistant that uses the skill.
     */
    #[JsonProperty('assistantId')]
    public string $assistantId;

    /**
     * @var ?string $assistantName This is the name of the assistant, or null when it has none.
     */
    #[JsonProperty('assistantName')]
    public ?string $assistantName;

    /**
     * This is the saved assistant version that uses the skill, e.g. "v4". Null
     * for the assistant's live configuration when it follows the skill through
     * `model.skillIds`.
     *
     * @var ?string $assistantVersion
     */
    #[JsonProperty('assistantVersion')]
    public ?string $assistantVersion;

    /**
     * This is true for the assistant's live configuration or current version,
     * and false for an older saved version that a squad or the traffic
     * allocation in effect still routes calls to.
     *
     * @var bool $isCurrentVersion
     */
    #[JsonProperty('isCurrentVersion')]
    public bool $isCurrentVersion;

    /**
     * This is the skill version the assistant version uses: the pinned label,
     * e.g. "v2", or "latest" when it follows the skill through `model.skillIds`.
     *
     * @var string $skillVersion
     */
    #[JsonProperty('skillVersion')]
    public string $skillVersion;

    /**
     * @param array{
     *   assistantId: string,
     *   isCurrentVersion: bool,
     *   skillVersion: string,
     *   assistantName?: ?string,
     *   assistantVersion?: ?string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->assistantId = $values['assistantId'];
        $this->assistantName = $values['assistantName'] ?? null;
        $this->assistantVersion = $values['assistantVersion'] ?? null;
        $this->isCurrentVersion = $values['isCurrentVersion'];
        $this->skillVersion = $values['skillVersion'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
