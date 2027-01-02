<?php

namespace Vapi\Types;

enum VoiceLibraryCloneBackend: string
{
    case Xai = "xai";
    case OpenaiPrompt = "openai-prompt";
}
