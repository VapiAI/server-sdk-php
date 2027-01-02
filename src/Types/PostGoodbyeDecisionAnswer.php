<?php

namespace Vapi\Types;

enum PostGoodbyeDecisionAnswer: string
{
    case Goodbye = "goodbye";
    case Question = "question";
    case HoldOn = "hold_on";
    case VoicemailPrompt = "voicemail_prompt";
    case Other = "other";
}
