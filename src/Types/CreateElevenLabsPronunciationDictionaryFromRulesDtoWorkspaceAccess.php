<?php

namespace Vapi\Types;

enum CreateElevenLabsPronunciationDictionaryFromRulesDtoWorkspaceAccess: string
{
    case Admin = "admin";
    case Editor = "editor";
    case Viewer = "viewer";
}
