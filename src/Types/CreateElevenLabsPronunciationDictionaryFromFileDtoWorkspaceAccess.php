<?php

namespace Vapi\Types;

enum CreateElevenLabsPronunciationDictionaryFromFileDtoWorkspaceAccess: string
{
    case Admin = "admin";
    case Editor = "editor";
    case Viewer = "viewer";
}
