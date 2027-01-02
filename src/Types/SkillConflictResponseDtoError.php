<?php

namespace Vapi\Types;

enum SkillConflictResponseDtoError: string
{
    case SkillNameConflict = "skill_name_conflict";
    case SkillWriteConflict = "skill_write_conflict";
    case VersionPinned = "version_pinned";
    case SkillInUse = "skill_in_use";
}
