<?php

namespace Vapi\Types;

enum ElevenLabsTranscriberCommitStrategy: string
{
    case Vad = "vad";
    case TurnPrediction = "turn_prediction";
}
