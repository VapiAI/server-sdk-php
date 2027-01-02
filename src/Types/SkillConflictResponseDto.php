<?php

namespace Vapi\Types;

use Vapi\Core\Json\JsonSerializableType;
use Vapi\Core\Json\JsonProperty;
use Vapi\Core\Types\ArrayType;

class SkillConflictResponseDto extends JsonSerializableType
{
    /**
     * This is the kind of conflict:
     * - `skill_name_conflict`: another skill in the organization has this name.
     * - `skill_write_conflict`: another write to this skill is in progress. Retry with backoff.
     * - `version_pinned`: saved versions pin a version of this skill, listed in `pinnedBy`.
     * - `skill_in_use`: assistants (`assistantIds`), saved assistant versions (`followedBy`) or active sessions (`sessionIds`) use this skill.
     *
     * @var value-of<SkillConflictResponseDtoError> $error
     */
    #[JsonProperty('error')]
    public string $error;

    /**
     * These are the saved versions that pin a version of this skill. Present
     * with `version_pinned`.
     *
     * @var ?array<VersionPinReference> $pinnedBy
     */
    #[JsonProperty('pinnedBy'), ArrayType([VersionPinReference::class])]
    public ?array $pinnedBy;

    /**
     * These are the assistants whose model uses this skill through `skillIds` or
     * `skillRefs`. Present with `skill_in_use`.
     *
     * @var ?array<string> $assistantIds
     */
    #[JsonProperty('assistantIds'), ArrayType(['string'])]
    public ?array $assistantIds;

    /**
     * These are the saved assistant versions that use this skill. Present with
     * `skill_in_use`.
     *
     * @var ?array<SkillFollowerReference> $followedBy
     */
    #[JsonProperty('followedBy'), ArrayType([SkillFollowerReference::class])]
    public ?array $followedBy;

    /**
     * These are the active sessions whose assistant uses this skill. Present
     * with `skill_in_use`.
     *
     * @var ?array<string> $sessionIds
     */
    #[JsonProperty('sessionIds'), ArrayType(['string'])]
    public ?array $sessionIds;

    /**
     * @var string $message This is the reason the write was refused.
     */
    #[JsonProperty('message')]
    public string $message;

    /**
     * @param array{
     *   error: value-of<SkillConflictResponseDtoError>,
     *   message: string,
     *   pinnedBy?: ?array<VersionPinReference>,
     *   assistantIds?: ?array<string>,
     *   followedBy?: ?array<SkillFollowerReference>,
     *   sessionIds?: ?array<string>,
     * } $values
     */
    public function __construct(
        array $values,
    ) {
        $this->error = $values['error'];
        $this->pinnedBy = $values['pinnedBy'] ?? null;
        $this->assistantIds = $values['assistantIds'] ?? null;
        $this->followedBy = $values['followedBy'] ?? null;
        $this->sessionIds = $values['sessionIds'] ?? null;
        $this->message = $values['message'];
    }

    /**
     * @return string
     */
    public function __toString(): string
    {
        return $this->toJson();
    }
}
