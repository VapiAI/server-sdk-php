<?php

namespace Vapi\Types;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Core\Json\JsonProperty;
use Vapi\Core\Types\ArrayType;

class SkillVersionPaginatedResponse extends JsonSerializableType
{
    /**
     * @var array<SkillVersion> $results
     */
    #[JsonProperty('results'), ArrayType([SkillVersion::class])]
    public array $results;

    /**
     * @var SkillVersionPaginatedMetadata $metadata
     */
    #[JsonProperty('metadata')]
    public SkillVersionPaginatedMetadata $metadata;

    /**
     * @param array{
     *   results: array<SkillVersion>,
     *   metadata: SkillVersionPaginatedMetadata,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->results = $values['results'];
        $this->metadata = $values['metadata'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
