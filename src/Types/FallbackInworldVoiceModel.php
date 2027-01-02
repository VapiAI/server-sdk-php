<?php

namespace Vapi\Types;

enum FallbackInworldVoiceModel: string
{
    case InworldTts1 = "inworld-tts-1";
    case InworldTts15Max = "inworld-tts-1.5-max";
    case InworldTts15Mini = "inworld-tts-1.5-mini";
    case InworldTts2 = "inworld-tts-2";
    case InworldTts2Flash = "inworld-tts-2-flash";
}
