<?php

namespace Vapi\Types;

enum FallbackElevenLabsTranscriberCommitStrategy: string
{
    case Vad = "vad";
    case TurnPrediction = "turn_prediction";
}
