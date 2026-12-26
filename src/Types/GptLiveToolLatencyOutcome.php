<?php

namespace Vapi\Types;

enum GptLiveToolLatencyOutcome: string
{
    case Completed = "completed";
    case Error = "error";
    case Cancelled = "cancelled";
    case Unknown = "unknown";
    case Incomplete = "incomplete";
}
