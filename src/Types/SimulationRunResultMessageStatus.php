<?php

namespace Vapi\Types;

enum SimulationRunResultMessageStatus: string
{
    case Passed = "passed";
    case Failed = "failed";
    case Canceled = "canceled";
}
