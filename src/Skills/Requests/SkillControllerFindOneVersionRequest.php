<?php

namespace Vapi\Skills\Requests;

use Vapi\Core\Json\JsonSerializableType;

class SkillControllerFindOneVersionRequest extends JsonSerializableType
{
    /**
     * @var ?bool $includeDeleted When true, returns the version even if soft-deleted. Defaults to false.
     */
    public ?bool $includeDeleted;

    /**
     * @param array{
     *   includeDeleted?: ?bool,
     * } $values
     */
    public function __construct(
        array $values = [],
    ) {
        $this->includeDeleted = $values['includeDeleted'] ?? null;
    }
}
