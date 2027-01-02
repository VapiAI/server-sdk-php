<?php

namespace Vapi\Types;

enum SimulationRunResultFailureReason: string
{
    case Evaluation = "evaluation";
    case Timeout = "timeout";
    case Infrastructure = "infrastructure";
    case Execution = "execution";
}
