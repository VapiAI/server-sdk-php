<?php

namespace Vapi\Types;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Core\Json\JsonProperty;
use Vapi\Core\Types\ArrayType;

class SkillUsageResponseDto extends JsonSerializableType
{
    /**
     * These are the assistants that use the skill: followers of the latest
     * version first, then each saved assistant version that uses it and still
     * serves calls (its current version, or an older one a squad or the
     * traffic allocation in effect routes to).
     *
     * @var array<SkillUsageAssistantDto> $results
     */
    #[JsonProperty('results'), ArrayType([SkillUsageAssistantDto::class])]
    public array $results;

    /**
     * @param array{
     *   results: array<SkillUsageAssistantDto>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->results = $values['results'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
