<?php

namespace Vapi\Types;

enum FallbackMinimaxVoiceModel: string
{
    case Speech02Hd = "speech-02-hd";
    case Speech02Turbo = "speech-02-turbo";
    case Speech25TurboPreview = "speech-2.5-turbo-preview";
    case Speech26Hd = "speech-2.6-hd";
    case Speech26Turbo = "speech-2.6-turbo";
    case Speech28Hd = "speech-2.8-hd";
    case Speech28Turbo = "speech-2.8-turbo";
}
