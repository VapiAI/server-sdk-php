<?php

namespace Vapi\Types;

enum InworldVoiceDeliveryMode: string
{
    case Stable = "STABLE";
    case Balanced = "BALANCED";
    case Creative = "CREATIVE";
}
