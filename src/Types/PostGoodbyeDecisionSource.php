<?php

namespace Vapi\Types;

enum PostGoodbyeDecisionSource: string
{
    case Transcript = "transcript";
    case SilenceTimer = "silenceTimer";
}
