<?php

namespace Vapi\Types;

enum FallbackInworldVoiceDeliveryMode: string
{
    case Stable = "STABLE";
    case Balanced = "BALANCED";
    case Creative = "CREATIVE";
}
