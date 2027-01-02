<?php

namespace Vapi\Types;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Core\Json\JsonProperty;

class SkillRef extends JsonSerializableType
{
    /**
     * @var string $skillId This is the unique identifier of the skill whose version is being pinned.
     */
    #[JsonProperty('skillId')]
    public string $skillId;

    /**
     * @var string $version Public version label of the skill, e.g. "v3"
     */
    #[JsonProperty('version')]
    public string $version;

    /**
     * @param array{
     *   skillId: string,
     *   version: string,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->skillId = $values['skillId'];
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
