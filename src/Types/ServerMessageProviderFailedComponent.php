<?php

namespace Vapi\Types;

enum ServerMessageProviderFailedComponent: string
{
    case Voice = "voice";
    case Transcriber = "transcriber";
    case Model = "model";
}
